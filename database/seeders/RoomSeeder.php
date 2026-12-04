<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $facilityDescriptions = [
            'AC' => 'Pendingin ruangan.',
            'Papan tulis' => 'Papan tulis kelas.',
            'Proyektor' => 'Proyektor presentasi.',
            'Komputer' => 'Komputer untuk kegiatan belajar.',
            'Sound system' => 'Perangkat pengeras suara.',
            'Kursi' => 'Kursi untuk peserta.',
        ];

        $facilities = collect($facilityDescriptions)
            ->mapWithKeys(fn (string $description, string $name): array => [
                $name => Facility::firstOrCreate(['name' => $name], ['description' => $description]),
            ]);

        $rooms = [
            [
                'code' => 'A-101',
                'name' => 'Ruang Kuliah A-101',
                'building' => 'Gedung A',
                'floor' => '1',
                'capacity' => 40,
                'description' => 'Ruang kuliah reguler dengan fasilitas presentasi.',
                'facilities' => ['AC' => [2, 'Baik'], 'Papan tulis' => [1, 'Baik'], 'Proyektor' => [1, 'Baik'], 'Kursi' => [40, 'Baik']],
            ],
            [
                'code' => 'A-102',
                'name' => 'Ruang Kuliah A-102',
                'building' => 'Gedung A',
                'floor' => '1',
                'capacity' => 36,
                'description' => 'Ruang kuliah untuk kelas berukuran kecil dan menengah.',
                'facilities' => ['AC' => [2, 'Baik'], 'Papan tulis' => [1, 'Baik'], 'Kursi' => [36, 'Baik']],
            ],
            [
                'code' => 'B-201',
                'name' => 'Ruang Seminar B-201',
                'building' => 'Gedung B',
                'floor' => '2',
                'capacity' => 60,
                'description' => 'Ruang seminar dengan pengeras suara.',
                'facilities' => ['AC' => [3, 'Baik'], 'Proyektor' => [1, 'Baik'], 'Sound system' => [1, 'Baik'], 'Kursi' => [60, 'Baik']],
            ],
            [
                'code' => 'C-LAB1',
                'name' => 'Laboratorium Komputer 1',
                'building' => 'Gedung C',
                'floor' => '1',
                'capacity' => 30,
                'description' => 'Laboratorium komputer untuk praktikum.',
                'facilities' => ['AC' => [2, 'Baik'], 'Komputer' => [30, 'Baik'], 'Proyektor' => [1, 'Baik'], 'Papan tulis' => [1, 'Baik']],
            ],
            [
                'code' => 'AUD-01',
                'name' => 'Auditorium Utama',
                'building' => 'Gedung Utama',
                'floor' => '1',
                'capacity' => 150,
                'description' => 'Auditorium untuk kuliah umum dan kegiatan kampus.',
                'facilities' => ['AC' => [6, 'Baik'], 'Proyektor' => [2, 'Baik'], 'Sound system' => [1, 'Baik'], 'Kursi' => [150, 'Baik']],
            ],
        ];

        foreach ($rooms as $roomData) {
            $roomFacilities = $roomData['facilities'];
            unset($roomData['facilities']);
            $room = Room::updateOrCreate(['code' => $roomData['code']], $roomData);
            $room->facilities()->sync(
                collect($roomFacilities)->mapWithKeys(fn (array $details, string $name): array => [
                    $facilities[$name]->id => ['jumlah' => $details[0], 'kondisi' => $details[1]],
                ])->all(),
            );
        }
    }
}
