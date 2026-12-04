<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomSchedule;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    private const WEEKDAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    private const OPENS_AT = '07:30';

    private const CLOSES_AT = '17:30';

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'kapasitas_min' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'facility_id' => ['nullable', 'integer', 'exists:facilities,id'],
        ]);

        $rooms = Room::query()
            ->where('is_active', true)
            ->with([
                'facilities' => fn ($query) => $query->orderBy('name'),
                'schedules' => fn ($query) => $query
                    ->whereIn('hari', self::WEEKDAYS)
                    ->orderBy('hari')
                    ->orderBy('jam_mulai'),
            ])
            ->when($filters['q'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('building', 'like', "%{$search}%");
                });
            })
            ->when($filters['kapasitas_min'] ?? null, fn ($query, $capacity) => $query->where('capacity', '>=', (int) $capacity))
            ->when($filters['facility_id'] ?? null, fn ($query, $facilityId) => $query->whereHas('facilities', fn ($query) => $query->whereKey((int) $facilityId)))
            ->orderBy('building')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $availabilityByRoom = $rooms->getCollection()
            ->mapWithKeys(fn (Room $room): array => [$room->id => $this->availabilityFor($room->schedules)]);
        $facilities = Facility::query()->orderBy('name')->get();

        return view('peminjam.rooms.index', compact('rooms', 'availabilityByRoom', 'facilities'));
    }

    public function show(Room $room): View
    {
        abort_unless($room->is_active, 404);

        $room->load([
            'facilities' => fn ($query) => $query->orderBy('name'),
            'schedules' => fn ($query) => $query
                ->whereIn('hari', self::WEEKDAYS)
                ->orderBy('hari')
                ->orderBy('jam_mulai'),
        ]);
        $availability = $this->availabilityFor($room->schedules);

        return view('peminjam.rooms.show', compact('room', 'availability'));
    }

    /**
     * @param  Collection<int, RoomSchedule>  $schedules
     * @return array<int, array{hari: string, slots: array<int, array{mulai: string, selesai: string}>}>
     */
    private function availabilityFor(Collection $schedules): array
    {
        $schedulesByDay = $schedules->groupBy('hari');
        $availability = [];

        foreach (self::WEEKDAYS as $day) {
            $cursor = self::OPENS_AT;
            $freeSlots = [];
            $daySchedules = $schedulesByDay->get($day, collect())->sortBy('jam_mulai');

            foreach ($daySchedules as $schedule) {
                $start = max(substr($schedule->jam_mulai, 0, 5), self::OPENS_AT);
                $end = min(substr($schedule->jam_selesai, 0, 5), self::CLOSES_AT);

                if ($end <= self::OPENS_AT || $start >= self::CLOSES_AT) {
                    continue;
                }

                if ($start > $cursor) {
                    $freeSlots[] = ['mulai' => $cursor, 'selesai' => $start];
                }

                if ($end > $cursor) {
                    $cursor = $end;
                }
            }

            if ($cursor < self::CLOSES_AT) {
                $freeSlots[] = ['mulai' => $cursor, 'selesai' => self::CLOSES_AT];
            }

            $availability[] = ['hari' => $day, 'slots' => $freeSlots];
        }

        return $availability;
    }
}
