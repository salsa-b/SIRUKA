<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        // 1. Users (Admin Jurusan & Mahasiswa/Peminjam)
        $admin = User::firstOrCreate(
            ['email' => 'admin@siruka.ac.id'],
            [
                'name' => 'Admin Jurusan Ilmu Komputer',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'nim_nip' => '198501012010121001',
                'no_hp' => '081272345678',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@ilkom.unila.ac.id'],
            [
                'name' => 'Dr. rer. nat. Akmal Junaidi, S.Si., M.Sc.',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'nim_nip' => '197004181995121001',
                'no_hp' => '081179012345',
            ]
        );

        $mhs1 = User::firstOrCreate(
            ['email' => 'alya@siruka.ac.id'],
            [
                'name' => 'Alya Zahra Kirana',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'nim_nip' => '2217051015',
                'no_hp' => '082188776655',
            ]
        );

        $mhs2 = User::firstOrCreate(
            ['email' => 'raris@student.unila.ac.id'],
            [
                'name' => 'Raris Anggustianto',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'nim_nip' => '2217051042',
                'no_hp' => '085269123456',
            ]
        );

        $mhs3 = User::firstOrCreate(
            ['email' => 'rizky@student.unila.ac.id'],
            [
                'name' => 'Muhammad Rizky Pratama',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'nim_nip' => '2317051088',
                'no_hp' => '081377889900',
            ]
        );

        // 2. Master Fasilitas
        $fProyektor = Facility::firstOrCreate(['nama_fasilitas' => 'Proyektor & Screen LCD 4K']);
        $fAc = Facility::firstOrCreate(['nama_fasilitas' => 'AC Split 2 PK Inverter']);
        $fSound = Facility::firstOrCreate(['nama_fasilitas' => 'Sound System & Mic Wireless']);
        $fWifi = Facility::firstOrCreate(['nama_fasilitas' => 'High Speed WiFi 1 Gbps']);
        $fWhiteboard = Facility::firstOrCreate(['nama_fasilitas' => 'Glass Whiteboard & Marker']);
        $fSmartTv = Facility::firstOrCreate(['nama_fasilitas' => 'Smart Interactive TV 75 Inch']);
        $fWorkstation = Facility::firstOrCreate(['nama_fasilitas' => 'Workstation PC Core i7 & RTX 4060']);
        $fPodium = Facility::firstOrCreate(['nama_fasilitas' => 'Podium Presentasi & Pointer']);
        $fCctv = Facility::firstOrCreate(['nama_fasilitas' => 'CCTV 24 Jam & RFID Access']);

        // 3. Master Ruangan Jurusan Ilmu Komputer FMIPA Unila
        $roomsConfig = [
            [
                'kode' => 'GIK-C-LT1',
                'nama' => 'GIK C Lt. 1',
                'gedung' => 'Gedung Ilmu Komputer (GIK) C',
                'lantai' => 1,
                'kapasitas' => 45,
                'deskripsi' => 'Ruang kuliah di lantai 1 Gedung Ilmu Komputer C. Dilengkapi proyektor dan AC, cocok untuk kuliah reguler dan tutorial.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWhiteboard->id],
            ],
            [
                'kode' => 'GIK-C-LT2',
                'nama' => 'GIK C Lt. 2',
                'gedung' => 'Gedung Ilmu Komputer (GIK) C',
                'lantai' => 2,
                'kapasitas' => 45,
                'deskripsi' => 'Ruang kuliah di lantai 2 Gedung Ilmu Komputer C. Dilengkapi fasilitas multimedia modern untuk kegiatan pembelajaran.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWhiteboard->id, $fSmartTv->id],
            ],
            [
                'kode' => 'GIK-A',
                'nama' => 'GIK A',
                'gedung' => 'Gedung Ilmu Komputer (GIK) A',
                'lantai' => 1,
                'kapasitas' => 60,
                'deskripsi' => 'Ruang kuliah besar di Gedung Ilmu Komputer A. Kapasitas lebih besar, ideal untuk kuliah bersama dan kelas besar.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWhiteboard->id, $fSound->id],
            ],
            [
                'kode' => 'GIK-B',
                'nama' => 'GIK B',
                'gedung' => 'Gedung Ilmu Komputer (GIK) B',
                'lantai' => 1,
                'kapasitas' => 50,
                'deskripsi' => 'Ruang kuliah di Gedung Ilmu Komputer B. Fasilitas lengkap untuk kegiatan perkuliahan, seminar kecil, dan diskusi kelompok.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWhiteboard->id],
            ],
            [
                'kode' => 'R-SEMINAR',
                'nama' => 'Ruang Seminar',
                'gedung' => 'Gedung Ilmu Komputer (GIK)',
                'lantai' => 3,
                'kapasitas' => 100,
                'deskripsi' => 'Ruang seminar berkapasitas besar untuk kuliah umum, workshop teknologi, seminar proposal, dan presentasi karya akhir mahasiswa Ilmu Komputer.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fSound->id, $fWifi->id, $fWhiteboard->id, $fPodium->id],
            ],
            [
                'kode' => 'R-BACA',
                'nama' => 'Ruang Baca',
                'gedung' => 'Gedung Ilmu Komputer (GIK)',
                'lantai' => 2,
                'kapasitas' => 30,
                'deskripsi' => 'Ruang baca dan diskusi tenang untuk mahasiswa. Tersedia koleksi buku referensi, jurnal, dan area belajar mandiri yang kondusif.',
                'status' => 'tersedia',
                'facilities' => [$fAc->id, $fWifi->id, $fSmartTv->id],
            ],
            [
                'kode' => 'MIPA-T-1A',
                'nama' => 'MIPA T Lt 1 A',
                'gedung' => 'Gedung MIPA Terpadu (MIPA T)',
                'lantai' => 1,
                'kapasitas' => 50,
                'deskripsi' => 'Ruang kuliah di lantai 1 Gedung MIPA Terpadu sayap A. Digunakan untuk mata kuliah matematika, fisika, dan sains dasar bersama.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWhiteboard->id],
            ],
            [
                'kode' => 'MIPA-T-1B',
                'nama' => 'MIPA T Lt 1 B',
                'gedung' => 'Gedung MIPA Terpadu (MIPA T)',
                'lantai' => 1,
                'kapasitas' => 50,
                'deskripsi' => 'Ruang kuliah di lantai 1 Gedung MIPA Terpadu sayap B. Fasilitas lengkap untuk perkuliahan bersama lintas jurusan FMIPA.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWhiteboard->id],
            ],
            [
                'kode' => 'LAB-RPL',
                'nama' => 'Lab RPL',
                'gedung' => 'Gedung Ilmu Komputer (GIK)',
                'lantai' => 2,
                'kapasitas' => 40,
                'deskripsi' => 'Laboratorium Rekayasa Perangkat Lunak. Dilengkapi workstation untuk pengembangan software, mobile application, web development, dan project riset RPL.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWhiteboard->id, $fWorkstation->id, $fCctv->id],
            ],
            [
                'kode' => 'LAB-KD-R1',
                'nama' => 'LAB Komputasi Dasar (KD) R1',
                'gedung' => 'Gedung Ilmu Komputer (GIK)',
                'lantai' => 1,
                'kapasitas' => 40,
                'deskripsi' => 'Laboratorium Komputasi Dasar Ruang 1. Tempat praktikum Dasar Pemrograman, Algoritma, dan Pemrograman Terstruktur bagi mahasiswa baru.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWorkstation->id],
            ],
            [
                'kode' => 'LAB-KD-R2',
                'nama' => 'LAB Komputasi Dasar (KD) R2',
                'gedung' => 'Gedung Ilmu Komputer (GIK)',
                'lantai' => 1,
                'kapasitas' => 40,
                'deskripsi' => 'Laboratorium Komputasi Dasar Ruang 2. Mendukung praktikum Struktur Data, Algoritma Lanjut, dan pemrograman berbasis objek.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWorkstation->id],
            ],
            [
                'kode' => 'LAB-KD-R3',
                'nama' => 'LAB Komputasi Dasar (KD) R3',
                'gedung' => 'Gedung Ilmu Komputer (GIK)',
                'lantai' => 1,
                'kapasitas' => 40,
                'deskripsi' => 'Laboratorium Komputasi Dasar Ruang 3. Digunakan untuk praktikum Basis Data, Pemrograman Web, dan kelas komputer reguler.',
                'status' => 'tersedia',
                'facilities' => [$fProyektor->id, $fAc->id, $fWifi->id, $fWorkstation->id, $fWhiteboard->id],
            ],
            [
                'kode' => 'LAB-KD-R4',
                'nama' => 'LAB Komputasi Dasar (KD) R4',
                'gedung' => 'Gedung Ilmu Komputer (GIK)',
                'lantai' => 1,
                'kapasitas' => 40,
                'deskripsi' => 'Laboratorium Komputasi Dasar Ruang 4. Fasilitas komputer untuk praktikum Jaringan Komputer, Sistem Operasi, dan pemrograman sistem.',
                'status' => 'maintenance',
                'facilities' => [$fAc->id, $fWifi->id],
            ],
        ];

        $defaultPhotos = [
            'GIK-C-LT1' => 'rooms/4A4QWHMS1RNfIgJp156OUDtgt8I7FzxGcuAG3tZA.jpg',
            'GIK-C-LT2' => 'rooms/4tbdvwdtpcjP1dLxerZczkTh4AokMDFz3zO0K2Wh.jpg',
            'GIK-A' => 'rooms/4WCKT312gicJOCO1iWmxVRMQ3EDhuvdAQpcHxqlc.jpg',
            'GIK-B' => 'rooms/98o5YYjPXrinpadS0QVjeWWlQvwAlIqBqjqnfDTY.jpg',
            'R-SEMINAR' => 'rooms/a9yA6vTHAHZI5bJrOUtM0IDhirHUEi7ijVEMGTTT.jpg',
            'R-BACA' => 'rooms/blqso6pwbQFgCKZM23TRbSJht2JuSw6MGhD1PZOj.jpg',
            'MIPA-T-1A' => 'rooms/ezWip7WVXDS8E072b3mWRleUSVL4TtGCxNEA7n33.jpg',
            'MIPA-T-1B' => 'rooms/FNXeSIEcwpaZCXFM684Fw8xHodyVgHU6zSunRAtU.jpg',
            'LAB-RPL' => 'rooms/iLOsTBT54RgqtgPh5MZyKxjefrqKgWFPJWe4mjzU.jpg',
            'LAB-KD-R1' => 'rooms/KswaWejmpkPNcs9j4MQWoqPpuk6AvHZBM3juVnuQ.jpg',
            'LAB-KD-R2' => 'rooms/OrldSVFtpghFFMCWHNif9ZExPhgvBoiPGrqsgNil.jpg',
            'LAB-KD-R3' => 'rooms/ujkcEJzGbdXQO0cJKOzcLvdp2iRx8LlXi3VNuklu.jpg',
            'LAB-KD-R4' => 'rooms/YRGfxmonokrBUn1EzurgE5KgMlS6Xgjl6LzMP9XP.jpg',
        ];

        $rooms = [];
        foreach ($roomsConfig as $cfg) {
            $facilityIds = $cfg['facilities'];
            unset($cfg['facilities']);
            $fotoPath = $defaultPhotos[$cfg['kode']] ?? null;
            if ($fotoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoPath)) {
                $cfg['foto'] = $fotoPath;
            }
            $room = Room::firstOrCreate(['kode' => $cfg['kode']], $cfg);
            if (! $room->foto && isset($cfg['foto'])) {
                $room->update(['foto' => $cfg['foto']]);
            }
            $room->facilities()->syncWithoutDetaching($facilityIds);
            $rooms[$cfg['kode']] = $room;
        }

        // 4. Sample Bookings (Hari ini & Mendatang & Riwayat)
        if (Booking::count() === 0) {
            Booking::create([
                'user_id' => $mhs1->id,
                'room_id' => $rooms['LAB-RPL']->id,
                'tanggal' => $today->toDateString(),
                'jam_mulai' => '08:00',
                'jam_selesai' => '11:00',
                'keperluan' => 'Workshop Pengembangan Web Service & API Laravel untuk Mahasiswa Semester 5',
                'jumlah_peserta' => 30,
                'status' => 'disetujui',
                'alasan_penolakan' => null,
            ]);

            Booking::create([
                'user_id' => $mhs2->id,
                'room_id' => $rooms['R-SEMINAR']->id,
                'tanggal' => $today->toDateString(),
                'jam_mulai' => '13:00',
                'jam_selesai' => '16:00',
                'keperluan' => 'Seminar Teknologi Cloud Computing & DevSecOps bersama Guest Lecturer',
                'jumlah_peserta' => 65,
                'status' => 'disetujui',
                'alasan_penolakan' => null,
            ]);

            Booking::create([
                'user_id' => $mhs1->id,
                'room_id' => $rooms['GIK-A']->id,
                'tanggal' => $today->copy()->addDay()->toDateString(),
                'jam_mulai' => '09:00',
                'jam_selesai' => '12:00',
                'keperluan' => 'Simulasi CTF (Capture The Flag) Persiapan Kompetisi Cyber Security Nasional',
                'jumlah_peserta' => 50,
                'status' => 'menunggu',
                'alasan_penolakan' => null,
            ]);

            Booking::create([
                'user_id' => $mhs3->id,
                'room_id' => $rooms['LAB-KD-R1']->id,
                'tanggal' => $today->copy()->addDays(2)->toDateString(),
                'jam_mulai' => '10:00',
                'jam_selesai' => '12:30',
                'keperluan' => 'Hands-on Training Fine Tuning Model LLM Open Source',
                'jumlah_peserta' => 35,
                'status' => 'menunggu',
                'alasan_penolakan' => null,
            ]);

            Booking::create([
                'user_id' => $mhs2->id,
                'room_id' => $rooms['GIK-C-LT1']->id,
                'tanggal' => $today->copy()->subDays(2)->toDateString(),
                'jam_mulai' => '08:00',
                'jam_selesai' => '10:00',
                'keperluan' => 'Latihan Mandiri Pemrograman',
                'jumlah_peserta' => 10,
                'status' => 'ditolak',
                'alasan_penolakan' => 'Ruangan pada jam tersebut sudah dijadwalkan untuk Ujian Praktikum Struktur Data reguler.',
            ]);

            Booking::create([
                'user_id' => $mhs1->id,
                'room_id' => $rooms['R-BACA']->id,
                'tanggal' => $today->copy()->subDay()->toDateString(),
                'jam_mulai' => '14:00',
                'jam_selesai' => '16:00',
                'keperluan' => 'Diskusi Kelompok Tugas Akhir',
                'jumlah_peserta' => 8,
                'status' => 'dibatalkan',
                'alasan_penolakan' => null,
            ]);
        }

        // 5. Jadwal Kuliah Rutin Jurusan Ilmu Komputer
        $this->call(RoomScheduleSeeder::class);
    }
}
