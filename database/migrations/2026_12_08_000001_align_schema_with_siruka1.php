<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Align users table (drop unique constraint on nim_nip if present)
        if (Schema::hasTable('users') && Schema::hasIndex('users', 'users_nim_nip_unique')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_nim_nip_unique');
            });
        }

        // 2. Align facilities table
        if (Schema::hasTable('facilities')) {
            if (Schema::hasColumn('facilities', 'name') && ! Schema::hasColumn('facilities', 'nama_fasilitas')) {
                if (Schema::hasIndex('facilities', 'facilities_name_unique')) {
                    Schema::table('facilities', function (Blueprint $table) {
                        $table->dropUnique('facilities_name_unique');
                    });
                }
                Schema::table('facilities', function (Blueprint $table) {
                    $table->renameColumn('name', 'nama_fasilitas');
                });
            }
            if (Schema::hasColumn('facilities', 'description')) {
                Schema::table('facilities', function (Blueprint $table) {
                    $table->dropColumn('description');
                });
            }
        }

        // 3. Align rooms table
        if (Schema::hasTable('rooms')) {
            if (Schema::hasColumn('rooms', 'code') && ! Schema::hasColumn('rooms', 'kode')) {
                if (Schema::hasIndex('rooms', 'rooms_code_unique')) {
                    Schema::table('rooms', function (Blueprint $table) {
                        $table->dropUnique('rooms_code_unique');
                    });
                }
                Schema::table('rooms', function (Blueprint $table) {
                    $table->renameColumn('code', 'kode');
                });
                Schema::table('rooms', function (Blueprint $table) {
                    $table->unique('kode');
                });
            }

            $renames = [
                'name' => 'nama',
                'building' => 'gedung',
                'floor' => 'lantai',
                'capacity' => 'kapasitas',
                'description' => 'deskripsi',
                'photo_path' => 'foto',
            ];
            foreach ($renames as $from => $to) {
                if (Schema::hasColumn('rooms', $from) && ! Schema::hasColumn('rooms', $to)) {
                    Schema::table('rooms', function (Blueprint $table) use ($from, $to) {
                        $table->renameColumn($from, $to);
                    });
                }
            }

            if (! Schema::hasColumn('rooms', 'status')) {
                Schema::table('rooms', function (Blueprint $table) {
                    $table->enum('status', ['tersedia', 'maintenance'])->default('tersedia')->after('foto');
                });

                if (Schema::hasColumn('rooms', 'is_active')) {
                    DB::table('rooms')->where('is_active', false)->update(['status' => 'maintenance']);
                    DB::table('rooms')->where('is_active', true)->update(['status' => 'tersedia']);
                }
            }

            if (Schema::hasColumn('rooms', 'is_active')) {
                Schema::table('rooms', function (Blueprint $table) {
                    $table->dropColumn('is_active');
                });
            }

            if (Schema::hasColumn('rooms', 'lantai')) {
                // Ensure existing floor values are numeric before changing to integer
                DB::table('rooms')->whereNull('lantai')->update(['lantai' => '1']);
                foreach (DB::table('rooms')->select('id', 'lantai')->get() as $room) {
                    $numeric = (int) preg_replace('/[^0-9]/', '', (string) $room->lantai);
                    DB::table('rooms')->where('id', $room->id)->update(['lantai' => $numeric > 0 ? $numeric : 1]);
                }
                if (DB::getDriverName() === 'pgsql') {
                    DB::statement("ALTER TABLE rooms ALTER COLUMN lantai TYPE INTEGER USING COALESCE(NULLIF(lantai, ''), '1')::integer");
                    DB::statement('ALTER TABLE rooms ALTER COLUMN lantai SET DEFAULT 1');
                    DB::statement('ALTER TABLE rooms ALTER COLUMN lantai SET NOT NULL');
                } else {
                    Schema::table('rooms', function (Blueprint $table) {
                        $table->integer('lantai')->default(1)->change();
                    });
                }
            }
        }

        // 4. Align facility_room table (add id PK, enum kondisi, catatan, kode_barang, nomor_inventaris, tahun)
        if (Schema::hasTable('facility_room') && ! Schema::hasColumn('facility_room', 'id')) {
            $existingPivot = DB::table('facility_room')->get()->map(function ($row) {
                $kondisi = strtolower((string) ($row->kondisi ?? 'baik'));
                if (! in_array($kondisi, ['baik', 'rusak ringan', 'rusak berat', 'perlu perbaikan'], true)) {
                    $kondisi = 'baik';
                }

                return [
                    'room_id' => $row->room_id,
                    'facility_id' => $row->facility_id,
                    'jumlah' => $row->jumlah ?? 1,
                    'kondisi' => $kondisi,
                    'created_at' => $row->created_at ?? now(),
                    'updated_at' => $row->updated_at ?? now(),
                ];
            })->all();

            Schema::drop('facility_room');
            Schema::create('facility_room', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
                $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();
                $table->unsignedInteger('jumlah')->default(1);
                $table->enum('kondisi', ['baik', 'rusak ringan', 'rusak berat', 'perlu perbaikan'])->default('baik');
                $table->text('catatan')->nullable();
                $table->string('kode_barang')->nullable();
                $table->string('nomor_inventaris')->nullable();
                $table->unsignedSmallInteger('tahun')->nullable();
                $table->timestamps();

                $table->unique(['room_id', 'facility_id']);
            });

            if (! empty($existingPivot)) {
                DB::table('facility_room')->insert($existingPivot);
            }
        }

        // 5. Align room_schedules table
        if (Schema::hasTable('room_schedules') && ! Schema::hasColumn('room_schedules', 'day_of_week')) {
            $dayMap = [
                'senin' => 1,
                'selasa' => 2,
                'rabu' => 3,
                'kamis' => 4,
                'jumat' => 5,
                'sabtu' => 6,
                'minggu' => 7,
            ];

            $existingSchedules = DB::table('room_schedules')->get()->map(function ($row) use ($dayMap) {
                $hariKey = strtolower(trim((string) ($row->hari ?? 'senin')));
                $dayOfWeek = $dayMap[$hariKey] ?? 1;
                $namaKegiatan = $row->mata_kuliah ?: ($row->kegiatan ?: 'Kegiatan Terjadwal');

                return [
                    'room_id' => $row->room_id,
                    'day_of_week' => $dayOfWeek,
                    'jam_mulai' => $row->jam_mulai,
                    'jam_selesai' => $row->jam_selesai,
                    'nama_kegiatan' => $namaKegiatan,
                    'jenis' => $row->mata_kuliah ? 'teori' : 'lainnya',
                    'kelas' => null,
                    'periode' => 'Ganjil 2026/2027',
                    'aktif' => true,
                    'created_at' => $row->created_at ?? now(),
                    'updated_at' => $row->updated_at ?? now(),
                ];
            })->all();

            Schema::drop('room_schedules');
            Schema::create('room_schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained()->cascadeOnDelete();
                $table->unsignedTinyInteger('day_of_week');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->string('nama_kegiatan');
                $table->enum('jenis', ['teori', 'praktikum', 'responsi', 'lainnya'])->default('teori');
                $table->string('kelas')->nullable();
                $table->string('periode')->default('Ganjil 2026/2027');
                $table->boolean('aktif')->default(true);
                $table->timestamps();

                $table->index(['room_id', 'day_of_week', 'aktif']);
            });

            if (! empty($existingSchedules)) {
                DB::table('room_schedules')->insert($existingSchedules);
            }
        }

        // 6. Align bookings table
        if (Schema::hasTable('bookings') && ! Schema::hasColumn('bookings', 'tanggal')) {
            $statusMap = [
                'pending' => 'menunggu',
                'approved' => 'disetujui',
                'rejected' => 'ditolak',
            ];

            $existingBookings = DB::table('bookings')->get()->map(function ($row) use ($statusMap) {
                return [
                    'id' => $row->id,
                    'user_id' => $row->user_id,
                    'room_id' => $row->room_id,
                    'tanggal' => $row->tanggal_pinjam,
                    'jam_mulai' => $row->jam_mulai,
                    'jam_selesai' => $row->jam_selesai,
                    'keperluan' => $row->keperluan,
                    'jumlah_peserta' => 1,
                    'status' => $statusMap[$row->status] ?? 'menunggu',
                    'alasan_penolakan' => $row->alasan_penolakan,
                    'created_at' => $row->created_at ?? now(),
                    'updated_at' => $row->updated_at ?? now(),
                ];
            })->all();

            Schema::drop('bookings');
            Schema::create('bookings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->string('keperluan');
                $table->integer('jumlah_peserta')->default(1);
                $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dibatalkan'])->default('menunggu');
                $table->text('alasan_penolakan')->nullable();
                $table->timestamps();
            });

            if (! empty($existingBookings)) {
                DB::table('bookings')->insert($existingBookings);
            }
        }
    }

    public function down(): void
    {
        // Forward-only alignment migration; rollback not supported without data loss.
    }
};
