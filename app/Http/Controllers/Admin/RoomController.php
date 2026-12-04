<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $rooms = Room::query()
            ->with('facilities')
            ->when($request->string('q')->trim()->value(), function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('building', 'like', "%{$search}%");
                });
            })
            ->orderBy('building')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create(): View
    {
        $room = new Room(['is_active' => true]);
        $facilityEntries = Facility::query()->orderBy('name')->get()
            ->map(fn (Facility $facility): array => [
                'facility' => $facility,
                'selected' => false,
                'jumlah' => 1,
                'kondisi' => 'Baik',
            ]);

        return view('admin.rooms.create', compact('room', 'facilityEntries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $photo = $request->file('photo');
        $facilityData = $validated['facilities'] ?? [];
        $roomData = Arr::except($validated, ['facilities', 'photo']);

        if ($photo !== null) {
            $roomData['photo_path'] = $this->storePhoto($photo);
        }

        $room = DB::transaction(function () use ($roomData, $facilityData): Room {
            $room = Room::create($roomData);
            $room->facilities()->sync($this->pivotData($facilityData));

            return $room;
        });

        return redirect()->route('admin.rooms.show', $room)
            ->with('status', 'Data ruangan berhasil ditambahkan.');
    }

    public function show(Room $room): View
    {
        $room->load([
            'facilities' => fn ($query) => $query->orderBy('name'),
            'schedules' => fn ($query) => $query->orderBy('hari')->orderBy('jam_mulai'),
        ]);

        return view('admin.rooms.show', compact('room'));
    }

    public function edit(Room $room): View
    {
        $room->load('facilities');
        $assignedFacilities = $room->facilities->keyBy('id');
        $facilityEntries = Facility::query()->orderBy('name')->get()
            ->map(fn (Facility $facility): array => [
                'facility' => $facility,
                'selected' => $assignedFacilities->has($facility->id),
                'jumlah' => $assignedFacilities->get($facility->id)?->pivot->jumlah ?? 1,
                'kondisi' => $assignedFacilities->get($facility->id)?->pivot->kondisi ?? 'Baik',
            ]);

        return view('admin.rooms.edit', compact('room', 'facilityEntries'));
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate($this->rules($room));
        $validated['is_active'] = $request->boolean('is_active');
        $photo = $request->file('photo');
        $facilityData = $validated['facilities'] ?? [];
        $roomData = Arr::except($validated, ['facilities', 'photo']);
        $oldPhotoPath = $room->photo_path;

        if ($photo !== null) {
            $roomData['photo_path'] = $this->storePhoto($photo);
        }

        DB::transaction(function () use ($room, $roomData, $facilityData): void {
            $room->update($roomData);
            $room->facilities()->sync($this->pivotData($facilityData));
        });

        if ($photo !== null && $oldPhotoPath !== null) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('admin.rooms.show', $room)
            ->with('status', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $photoPath = $room->photo_path;
        $room->delete();

        if ($photoPath !== null) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('admin.rooms.index')
            ->with('status', 'Data ruangan berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, string|ValidationRule|\Illuminate\Contracts\Validation\Rule>>
     */
    private function rules(?Room $room = null): array
    {
        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('rooms', 'code')->ignore($room)],
            'name' => ['required', 'string', 'max:255'],
            'building' => ['required', 'string', 'max:255'],
            'floor' => ['nullable', 'string', 'max:30'],
            'capacity' => ['required', 'integer', 'min:1', 'max:65535'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'facilities' => ['nullable', 'array'],
            'facilities.*.facility_id' => ['required', 'integer', 'distinct', 'exists:facilities,id'],
            'facilities.*.jumlah' => ['required', 'integer', 'min:1'],
            'facilities.*.kondisi' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * @param  array<int, array{facility_id: int|string, jumlah: int|string, kondisi: string}>  $facilities
     * @return array<int, array{jumlah: int, kondisi: string}>
     */
    private function pivotData(array $facilities): array
    {
        $pivotData = [];

        foreach ($facilities as $facility) {
            $pivotData[(int) $facility['facility_id']] = [
                'jumlah' => (int) $facility['jumlah'],
                'kondisi' => $facility['kondisi'],
            ];
        }

        return $pivotData;
    }

    private function storePhoto(UploadedFile $photo): string
    {
        $path = $photo->store('rooms', 'public');

        if ($path === false) {
            throw new RuntimeException('Foto ruangan gagal disimpan ke disk publik.');
        }

        return $path;
    }
}
