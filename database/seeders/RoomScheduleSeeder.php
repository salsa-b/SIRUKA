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
            ['GIK-C-LT1', 1, '07:30', '09:10', 'Algoritma dan Pemrograman', 'teori', 'Ilkom A'],
            ['GIK-C-LT2', 2, '09:30', '11:10', 'Basis Data Lanjut', 'teori', 'Ilkom B'],
            ['GIK-B', 3, '13:30', '15:10', 'Rekayasa Perangkat Lunak', 'teori', 'Ilkom A'],
            ['LAB-RPL', 1, '13:30', '15:10', 'Praktikum Pemrograman Web', 'praktikum', 'Ilkom A'],
            ['LAB-KD-R2', 4, '08:00', '09:40', 'Praktikum Struktur Data', 'praktikum', 'Ilkom B'],
            ['LAB-KD-R3', 5, '08:00', '09:40', 'Praktikum Sistem Operasi', 'praktikum', 'Ilkom C'],
            ['MIPA-T-1A', 4, '13:30', '15:10', 'Cloud Computing', 'teori', 'Ilkom A'],
        ];

        foreach ($schedules as [$kode, $dayOfWeek, $jamMulai, $jamSelesai, $namaKegiatan, $jenis, $kelas]) {
            $room = Room::where('kode', $kode)->first();
            if (! $room) {
                continue;
            }

            RoomSchedule::updateOrCreate(
                [
                    'room_id' => $room->id,
                    'day_of_week' => $dayOfWeek,
                    'jam_mulai' => "{$jamMulai}:00",
                ],
                [
                    'jam_selesai' => "{$jamSelesai}:00",
                    'nama_kegiatan' => $namaKegiatan,
                    'jenis' => $jenis,
                    'kelas' => $kelas,
                    'periode' => 'Ganjil 2026/2027',
                    'aktif' => true,
                ],
            );
        }
    }
}
