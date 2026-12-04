<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomSchedule;
use Illuminate\Database\Seeder;

class RoomScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            ['A-101', 'Senin', '08:00', '09:40', 'Pengantar Informatika', null],
            ['A-101', 'Rabu', '10:00', '11:40', 'Kalkulus I', null],
            ['A-102', 'Selasa', '08:00', '09:40', 'Pengantar Akuntansi', null],
            ['A-102', 'Kamis', '13:00', '14:40', 'Statistika Dasar', null],
            ['B-201', 'Selasa', '10:00', '12:00', 'Metodologi Penelitian', null],
            ['B-201', 'Jumat', '13:00', '15:00', null, 'Seminar kemahasiswaan'],
            ['C-LAB1', 'Senin', '13:00', '15:00', 'Praktikum Pemrograman', null],
            ['C-LAB1', 'Rabu', '08:00', '10:00', 'Praktikum Basis Data', null],
            ['C-LAB1', 'Kamis', '10:00', '12:00', 'Praktikum Jaringan', null],
            ['AUD-01', 'Rabu', '13:00', '15:00', null, 'Kuliah umum'],
            ['AUD-01', 'Jumat', '09:00', '11:00', null, 'Kegiatan organisasi kampus'],
        ];

        foreach ($schedules as [$roomCode, $day, $start, $end, $course, $activity]) {
            $room = Room::where('code', $roomCode)->firstOrFail();

            RoomSchedule::updateOrCreate(
                [
                    'room_id' => $room->id,
                    'hari' => $day,
                    'jam_mulai' => "{$start}:00",
                ],
                [
                    'jam_selesai' => "{$end}:00",
                    'mata_kuliah' => $course,
                    'kegiatan' => $activity,
                ],
            );
        }
    }
}
