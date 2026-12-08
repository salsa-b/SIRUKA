# 🏛️ SIRUKA — Sistem Informasi Peminjaman Ruangan

**UAP Praktikum Cloud Computing — Jurusan Ilmu Komputer, FMIPA Universitas Lampung**

**SIRUKA** adalah sistem informasi berbasis web untuk pengelolaan ruangan, inventaris fasilitas, jadwal perkuliahan, dan peminjaman ruangan kampus yang dibangun menggunakan **Laravel 13 (PHP 8.3)**, **Tailwind CSS v4 (Vite)**, dan **PostgreSQL 16**, serta dikemas dengan arsitektur **Docker Multi-Container** siap produksi.

---

## 👥 Anggota Kelompok

> *Silakan lengkapi nama dan NPM anggota kelompok sebelum melakukan `git push`.*

| No | Nama Lengkap | NPM | Program Studi |
|:---:|:---|:---|:---|
| 1 | `[Raris Anggustianto]` | `[2417052019]` | S1 Sistem Informasi |
| 2 | `[Salsabila Eka Putri]` | `[2417052015]` | S1 Sistem Informasi |
| 3 | `[Arkan Afarel]` | `[2417052013]` | S1 Sistem Informasi |
| 4 | `[Dila Alya Rah,a]` | `[2417052008]` | S1 Sistem Informasi |


---

## 📋 Deskripsi Sistem

SIRUKA mempermudah proses peminjaman ruangan dan laboratorium di lingkungan Jurusan Ilmu Komputer FMIPA Unila agar transparan, terhindar dari bentrok jadwal kuliah reguler maupun peminjaman lain, serta memiliki rekap laporan yang rapi.

### Fitur Utama
- **Halaman Publik & Katalog Ruangan:** Menampilkan daftar ruangan, status ketersediaan (`Tersedia` / `Maintenance`), kapasitas, fasilitas, dan jadwal penggunaan ruangan.
- **Role Peminjam (Mahasiswa/Dosen):**
  - Registrasi & manajemen profil (`NIM/NIP`, `No. HP`).
  - Cek ketersediaan jadwal ruangan secara real-time sebelum mengajukan peminjaman.
  - Pengajuan peminjaman ruangan dengan validasi otomatis anti-bentrok terhadap jadwal kuliah (`room_schedules`) dan peminjaman aktif (`bookings`).
  - Pantau status pengajuan (`Menunggu`, `Disetujui`, `Ditolak`, `Dibatalkan`) & cetak bukti peminjaman.
- **Role Admin Jurusan:**
  - Dashboard ringkasan statistik ruangan dan peminjaman.
  - CRUD Master Ruangan (beserta upload foto & toggle status maintenance), Master Fasilitas & Inventaris Ruangan, Jadwal Rutin Ruangan, serta Manajemen User.
  - Persetujuan atau penolakan pengajuan peminjaman (beserta alasan penolakan) dan cetak surat/laporan peminjaman.

---

## 👥 Anggota Kelompok

> *Silakan lengkapi nama dan NPM anggota kelompok sebelum melakukan `git push`.*

| No | Nama Lengkap | NPM | Program Studi |
|:---:|:---|:---|:---|
| 1 | `[Nama Anggota 1]` | `[NPM Anggota 1]` | S1 Ilmu Komputer |
| 2 | `[Nama Anggota 2]` | `[NPM Anggota 2]` | S1 Ilmu Komputer |
| 3 | `[Nama Anggota 3]` | `[NPM Anggota 3]` | S1 Ilmu Komputer |
| 4 | `[Nama Anggota 4]` | `[NPM Anggota 4]` | S1 Ilmu Komputer |
| 5 | `[Nama Anggota 5]` | `[NPM Anggota 5]` | S1 Ilmu Komputer |

---

## 📋 Deskripsi Sistem

SIRUKA mempermudah proses peminjaman ruangan dan laboratorium di lingkungan Jurusan Ilmu Komputer FMIPA Unila agar transparan, terhindar dari bentrok jadwal kuliah reguler maupun peminjaman lain, serta memiliki rekap laporan yang rapi.

### Fitur Utama
- **Halaman Publik & Katalog Ruangan:** Menampilkan daftar ruangan, status ketersediaan (`Tersedia` / `Maintenance`), kapasitas, fasilitas, dan jadwal penggunaan ruangan.
- **Role Peminjam (Mahasiswa/Dosen):**
  - Registrasi & manajemen profil (`NIM/NIP`, `No. HP`).
  - Cek ketersediaan jadwal ruangan secara real-time sebelum mengajukan peminjaman.
  - Pengajuan peminjaman ruangan dengan validasi otomatis anti-bentrok terhadap jadwal kuliah (`room_schedules`) dan peminjaman aktif (`bookings`).
  - Pantau status pengajuan (`Menunggu`, `Disetujui`, `Ditolak`, `Dibatalkan`) & cetak bukti peminjaman.
- **Role Admin Jurusan:**
  - Dashboard ringkasan statistik ruangan dan peminjaman.
  - CRUD Master Ruangan (beserta upload foto & toggle status maintenance), Master Fasilitas & Inventaris Ruangan, Jadwal Rutin Ruangan, serta Manajemen User.
  - Persetujuan atau penolakan pengajuan peminjaman (beserta alasan penolakan) dan cetak surat/laporan peminjaman.

---

## 🐳 Arsitektur Docker Multi-Container

Aplikasi dijalankan menggunakan **3 container terpisah** yang saling berkomunikasi di dalam **Custom Bridge Network (`siruka_net`)**:

```text
Browser / Host (:8080)
        │
        ▼
[ siruka_nginx ]  (nginx:alpine, port 8080 -> 80)
        │
        ├──► Menyajikan file statis (public/build, public/images, storage)
        │
        └──► FastCGI (app:9000) ──► [ siruka_app ]  (Multi-stage: node:20-alpine → php:8.3-fpm-alpine, non-root www-data)
                                           │
                                           └──► PostgreSQL TCP (db:5432, internal siruka_net)
                                                      │
                                                      ▼
                                                [ siruka_db ]  (postgres:16-alpine) ──► Volume: db_data
```

### Ringkasan Service

| Service | Container | Image / Build | Port Host | Peran & Keamanan |
|:---|:---|:---|:---:|:---|
| **`nginx`** | `siruka_nginx` | `nginx:alpine` | `8080:80` | Reverse proxy & web server (Gzip, security headers, cache aset statis, meneruskan request PHP via FastCGI ke `app:9000`). |
| **`app`** | `siruka_app` | Multi-Stage `Dockerfile` (`node:20-alpine` → `php:8.3-fpm-alpine`) | *(internal `9000`)* | Menjalankan Laravel sebagai **non-root user (`www-data`)** dengan ekstensi `pdo_pgsql`, `pdo_mysql`, `gd`, `mbstring`, `bcmath`, `opcache`. Menunggu `db` berstatus `healthy` sebelum start. |
| **`db`** | `siruka_db` | `postgres:16-alpine` | *(tidak diekspos)* | Database PostgreSQL 16 terisolasi di `siruka_net` (port `5432` tidak dibuka ke host), data persisten di named volume `db_data`, healthcheck via `pg_isready`. |

---

## 📁 Struktur File Project & Infrastruktur Docker

```text
SIRUKA/
├── app/
│   ├── Http/Controllers/      # Controller Auth, Home, Admin/*, dan Peminjam/*
│   ├── Http/Middleware/       # AdminMiddleware & PeminjamMiddleware
│   └── Models/                # User, Room, Facility, RoomSchedule, Booking
├── bootstrap/
│   └── app.php                # Konfigurasi routing, middleware alias, dan error pages
├── config/                    # Konfigurasi Laravel (app, database, filesystems, dll.)
├── database/
│   ├── migrations/            # Skema tabel & alignment PostgreSQL/SQLite
│   └── seeders/               # DatabaseSeeder (akun demo, fasilitas, 13 ruangan, sample booking)
├── docker/
│   ├── entrypoint.sh          # Script startup container app (sync public, APP_KEY, storage:link, migrate)
│   ├── nginx/
│   │   └── default.conf       # Konfigurasi server block Nginx (FastCGI ke app:9000)
│   └── php/
│       └── php.ini            # Tuning PHP produksi (timezone Asia/Jakarta, upload limit, OPcache)
├── public/                    # Webroot publik, aset statis, dan hasil build Vite
├── resources/
│   ├── css/ & js/             # Source Tailwind CSS v4 & JS
│   └── views/                 # Template Blade (layouts, landing, auth, admin, peminjam, errors)
├── routes/
│   ├── web.php                # Entry routing web
│   └── modules/               # Routing modular (public, auth, dashboard, admin/*, peminjam/*)
├── .dockerignore              # Mengecualikan .git, .env, node_modules, vendor, storage log/cache
├── .env.example               # Template konfigurasi environment default untuk Docker (pgsql)
├── Dockerfile                 # Multi-stage build (Frontend Vite + PHP 8.3 FPM Runtime)
├── docker-compose.yml         # Orkestrasi 3 service (app, nginx, db), network, & volumes
└── README.md                  # Dokumentasi project dan panduan Docker
```

---

## ⚙️ Konfigurasi & Cara Kerja Koneksi ke Docker

1. **`Dockerfile` (Multi-Stage Build):**
   - **Stage 1 (`frontend` - `node:20-alpine`):** Menjalankan `npm ci` dan `npm run build` untuk mengompilasi aset Tailwind CSS & Vite ke `public/build`.
   - **Stage 2 (`app` - `php:8.3-fpm-alpine`):** Memasang ekstensi PHP (`pdo_pgsql`, `gd`, `opcache`, dll.), menjalankan `composer install --no-dev --optimize-autoloader`, menyalin hasil build dari Stage 1, lalu mengatur kepemilikan ke user non-root `www-data`.
2. **`docker-compose.yml` (Orkestrasi & Koneksi Antar-Container):**
   - Menghubungkan `nginx`, `app`, dan `db` melalui network internal `siruka_net`.
   - `app` terhubung ke database menggunakan hostname service **`db`** (`DB_CONNECTION=pgsql`, `DB_HOST=db`, `DB_PORT=5432`, `DB_DATABASE=siruka_docker`).
   - Menyediakan **4 named volumes** agar data dan aset persisten: `db_data` (database PostgreSQL), `public_assets` (file `public/` untuk Nginx), `storage_public` (upload foto ruangan), dan `app_storage` (file private & `.app_key`).
3. **`docker/nginx/default.conf`:**
   - Mendengarkan port `80` di dalam container (dipetakan ke port `8080` di host) dan meneruskan seluruh request `.php` ke `fastcgi_pass app:9000`.
4. **`docker/entrypoint.sh` (Otomatisasi Saat Container Menyala):**
   - Menyinkronkan aset `public/build` ke volume Nginx.
   - Menyalin `.env.example` menjadi `.env` jika belum ada dan membuat `APP_KEY` otomatis.
   - Membuat symlink `public/storage` (`php artisan storage:link --force`).
   - Menunggu PostgreSQL (`db:5432`) siap lalu menjalankan `php artisan migrate --force`.
   - Melakukan caching `config`, `route`, dan `view` pada mode `production`.

### Variabel Lingkungan Docker (`.env.example`)

| Variabel | Default | Keterangan |
|:---|:---|:---|
| `DOCKER_APP_ENV` | `production` | Mode environment aplikasi di dalam container (`production` / `local`) |
| `DOCKER_APP_DEBUG` | `false` | Mode debug Laravel |
| `DOCKER_APP_URL` | `http://localhost:8080` | URL publik aplikasi pada Nginx |
| `DB_CONNECTION` | `pgsql` | Driver database PostgreSQL |
| `DB_HOST` | `db` | Hostname service database di dalam network `siruka_net` |
| `DB_PORT` | `5432` | Port internal PostgreSQL (tidak diekspos ke host) |
| `DB_DATABASE` | `siruka_docker` | Nama database khusus Docker |
| `DB_USERNAME` | `siruka_user` | Username PostgreSQL |
| `DB_PASSWORD` | `siruka_secret` | Password PostgreSQL |
| `AUTO_MIGRATE` | `true` | Menjalankan migrasi otomatis saat container `app` startup |

---

## 🚀 Langkah Menjalankan Proyek dari GitHub (Docker)

### 1. Prasyarat
- **Git**
- **Docker Engine** & **Docker Compose v2** (atau **Docker Desktop** pada Windows/macOS dalam status *Engine running*).

### 2. Clone Repository & Siapkan `.env`
```bash
git clone https://github.com/salsa-b/SIRUKA.git
cd SIRUKA
cp .env.example .env
```
*(Pada Windows PowerShell gunakan: `Copy-Item .env.example .env`)*

### 3. Build Image & Jalankan Seluruh Container
```bash
docker compose up -d --build
```
Tunggu hingga seluruh container (`siruka_db`, `siruka_app`, `siruka_nginx`) berstatus **`Up`** dan **`healthy`**:
```bash
docker compose ps
```

### 4. Isi Data Awal Database (Seeder)
Jalankan seeder di dalam container `app` untuk membuat akun demo, master fasilitas, 13 ruangan, dan contoh data peminjaman:
```bash
docker compose exec app php artisan db:seed
```
*(Jika ingin mereset ulang seluruh tabel dan mengisi ulang data seeder dari awal: `docker compose exec app php artisan migrate:fresh --seed`)*

### 5. Akses Aplikasi di Browser
Buka browser dan kunjungi:
- **Aplikasi SIRUKA:** [http://localhost:8080](http://localhost:8080)
- **Health Check Endpoint:** [http://localhost:8080/up](http://localhost:8080/up)

#### Akun Demo (Hasil Seeder)
| Role | Email | Password |
|:---|:---|:---|
| **Admin Jurusan** | `admin@siruka.ac.id` | `password` |
| **Admin Jurusan 2** | `admin@ilkom.unila.ac.id` | `password` |
| **Peminjam (Mahasiswa)** | `alya@siruka.ac.id` | `password` |

---

## 🛠️ Perintah Operasional & Debugging Docker

```bash
# Melihat status container yang berjalan
docker compose ps

# Melihat daftar image, network, dan volume Docker
docker images
docker network ls
docker volume ls

# Melihat log semua container secara real-time
docker compose logs -f

# Melihat log khusus aplikasi atau Nginx
docker compose logs -f app
docker compose logs -f nginx

# Cek status migrasi Laravel di dalam container
docker compose exec app php artisan migrate:status

# Masuk ke PostgreSQL CLI di dalam container db
docker compose exec db psql -U siruka_user -d siruka_docker

# Membersihkan cache Laravel setelah perubahan konfigurasi
docker compose exec app php artisan optimize:clear

# Menghentikan container (data database di volume db_data tetap aman)
docker compose down

# Menghentikan container sekaligus menghapus seluruh volume data (reset bersih)
docker compose down -v
```

---

## 📄 Lisensi
Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
