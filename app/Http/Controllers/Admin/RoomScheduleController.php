<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidatorInstance;
use Illuminate\View\View;

class RoomScheduleController extends Controller
{
    private const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function index(Request $request): View
    {
        $schedules = RoomSchedule::query()
            ->with('room')
            ->when($request->filled('room_id'), fn ($query) => $query->where('room_id', $request->integer('room_id')))
            ->when($request->filled('hari'), fn ($query) => $query->where('hari', $request->string('hari')->value()))
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('jam_mulai')
            ->paginate(15)
            ->withQueryString();
        $rooms = Room::query()->orderBy('code')->get();
        $days = self::DAYS;

        return view('admin.schedules.index', compact('schedules', 'rooms', 'days'));
    }

    public function create(): View
    {
        $schedule = new RoomSchedule;
        $rooms = Room::query()->where('is_active', true)->orderBy('code')->get();
        $days = self::DAYS;

        return view('admin.schedules.create', compact('schedule', 'rooms', 'days'));
    }

    public function store(Request $request): RedirectResponse
    {
        $schedule = RoomSchedule::create($this->validatedData($request));

        return redirect()->route('admin.schedules.show', $schedule)
            ->with('status', 'Jadwal rutin berhasil ditambahkan.');
    }

    public function show(RoomSchedule $schedule): View
    {
        $schedule->load('room');

        return view('admin.schedules.show', compact('schedule'));
    }

    public function edit(RoomSchedule $schedule): View
    {
        $rooms = Room::query()->orderBy('code')->get();
        $days = self::DAYS;

        return view('admin.schedules.edit', compact('schedule', 'rooms', 'days'));
    }

    public function update(Request $request, RoomSchedule $schedule): RedirectResponse
    {
        $schedule->update($this->validatedData($request, $schedule));

        return redirect()->route('admin.schedules.show', $schedule)
            ->with('status', 'Jadwal rutin berhasil diperbarui.');
    }

    public function destroy(RoomSchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('status', 'Jadwal rutin berhasil dihapus.');
    }

    /**
     * @return array{room_id: int, hari: string, jam_mulai: string, jam_selesai: string, mata_kuliah: ?string, kegiatan: ?string}
     */
    private function validatedData(Request $request, ?RoomSchedule $schedule = null): array
    {
        $validator = Validator::make($request->all(), [
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'hari' => ['required', 'string', Rule::in(self::DAYS)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'mata_kuliah' => ['nullable', 'required_without:kegiatan', 'string', 'max:255'],
            'kegiatan' => ['nullable', 'string', 'max:255'],
        ]);

        $validator->after(function (ValidatorInstance $validator) use ($request, $schedule): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $overlapQuery = RoomSchedule::query()
                ->where('room_id', $request->integer('room_id'))
                ->where('hari', $request->string('hari')->value())
                ->where('jam_mulai', '<', $request->string('jam_selesai')->value().':00')
                ->where('jam_selesai', '>', $request->string('jam_mulai')->value().':00');

            if ($schedule !== null) {
                $overlapQuery->where('id', '<>', $schedule->id);
            }

            if ($overlapQuery->exists()) {
                $validator->errors()->add('jam_mulai', 'Waktu jadwal bertabrakan dengan jadwal lain di ruangan dan hari tersebut.');
            }
        });

        $validated = $validator->validate();
        $validated['room_id'] = (int) $validated['room_id'];
        $validated['jam_mulai'] .= ':00';
        $validated['jam_selesai'] .= ':00';

        return $validated;
    }
}
