# 🏛️ SIRUKA — Sistem Informasi Peminjaman Ruangan

Aplikasi web berbasis **Laravel 13 (PHP 8.3)** dan **PostgreSQL 16** untuk pengelolaan dan peminjaman ruangan kampus yang dikemas menggunakan arsitektur **Docker Multi-Container** berstandar produksi.

---

## 🐳 Arsitektur Docker Multi-Container

Aplikasi dipisahkan menjadi 3 kontainer terisolasi di dalam **Custom Bridge Network (`siruka_net`)**:

```text
Host (:8080) ──► [ nginx (nginx:alpine) ] ──(FastCGI :9000)──► [ app (php:8.3-fpm-alpine, non-root www-data) ]
                         │                                                    │
                         └───────────── shared volumes (public/storage) ──────┤
                                                                              │ (siruka_net - internal only)
                                                                              ▼
                                                                  [ db (postgres:16-alpine) ] ──► volume: db_data
```

### Ringkasan Service & Standar Produksi

| Service | Container | Image / Build | Port Host | Fitur & Keamanan |
|:---|:---|:---|:---:|:---|
| **`nginx`** | `siruka_nginx` | `nginx:alpine` | `8080:80` | Web server, Gzip, security headers, cache aset statis, reverse proxy FastCGI ke `app:9000` |
| **`app`** | `siruka_app` | Multi-Stage `Dockerfile` (`node:20-alpine` → `php:8.3-fpm-alpine`) | *(internal `9000`)* | Berjalan sebagai **non-root user (`www-data`)**, ekstensi PHP lengkap (`pdo_mysql`, `pdo_pgsql`, `mbstring`, `gd`, `bcmath`, `exif`, `pcntl`, `opcache`), `composer --no-dev --optimize-autoloader`, menunggu `db` `service_healthy` |
| **`db`** | `siruka_db` | `postgres:16-alpine` | *(tidak diekspos)* | Terisolasi penuh di `siruka_net` (port `5432` tidak dibuka ke host), data persisten di named volume `db_data`, healthcheck via `pg_isready` |

---

## 📁 Struktur File Infrastruktur Docker

```text
.
├── .dockerignore              # Mengecualikan .git, .env, node_modules, vendor, log/cache storage
├── .env.example               # Template environment dengan default DB_CONNECTION=mysql & DB_HOST=db
├── Dockerfile                 # Multi-stage build (Stage 1: Node 20 Vite build, Stage 2: PHP 8.3 FPM non-root)
├── docker-compose.yml         # Orkestrasi 3 service (app, nginx, db), siruka_net, db_data, & healthcheck
└── docker/
    ├── entrypoint.sh          # Sinkronisasi aset public, auto APP_KEY, storage:link, & migrasi
    ├── nginx/
    │   └── default.conf       # Server block Nginx (root /var/www/html/public, FastCGI app:9000)
    └── php/
        └── php.ini            # Konfigurasi PHP produksi (timezone Asia/Jakarta, upload limit, OPcache)
```

---

## 🚀 Panduan Menjalankan Proyek via Docker

### 1. Prasyarat
- **Docker Engine** & **Docker Compose v2** (atau **Docker Desktop** pada Windows/macOS).

### 2. Clone Repositori & Siapkan `.env`
```bash
git clone https://github.com/salsa-b/SIRUKA.git
cd SIRUKA
cp .env.example .env
```
*(Pada Windows PowerShell gunakan `Copy-Item .env.example .env`.)*

### 3. Build & Jalankan Kontainer (`up`)
```bash
docker compose up -d --build
```
Pastikan seluruh kontainer berstatus **`Up`** dan **`healthy`**:
```bash
docker compose ps
```

### 4. Jalankan Migrasi & Seeder Database (`migrate --seed`)
Untuk menjalankan migrasi dan mengisi data awal (seeder):
```bash
docker compose exec app php artisan migrate --seed
```
Jika perlu mereset ulang seluruh tabel beserta data seeder:
```bash
docker compose exec app php artisan migrate:fresh --seed
```
*(Opsional: jika ingin membuat `APP_KEY` secara manual ke `.env` container atau menghubungkan ulang storage symlink)*:
```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan storage:link
```

### 5. Akses Aplikasi
Buka browser dan kunjungi:
- **Aplikasi SIRUKA**: [http://localhost:8080](http://localhost:8080)
- **Health Check Endpoint**: [http://localhost:8080/up](http://localhost:8080/up)

### 6. Menghentikan Kontainer (`down`)
Menghentikan dan menghapus kontainer (data database di named volume **`db_data`** tetap tersimpan aman):
```bash
docker compose down
```
Menghentikan kontainer **sekaligus menghapus seluruh volume data** (reset database bersih dari awal):
```bash
docker compose down -v
```

---

## 🛠️ Perintah Operasional & Debugging

```bash
# Melihat log semua kontainer secara real-time
docker compose logs -f

# Melihat log khusus aplikasi atau Nginx
docker compose logs -f app
docker compose logs -f nginx

# Cek status migrasi Laravel
docker compose exec app php artisan migrate:status

# Masuk ke PostgreSQL CLI di dalam kontainer db (tanpa expose port ke host)
docker compose exec db psql -U siruka_user -d siruka_docker

# Membersihkan cache Laravel setelah perubahan konfigurasi
docker compose exec app php artisan optimize:clear
```

---

## ⚙️ Variabel Lingkungan Docker (`.env`)

| Variabel | Default | Keterangan |
|:---|:---|:---|
| `DOCKER_APP_ENV` | `production` | Mode environment aplikasi di dalam kontainer (`production` / `local`) |
| `DOCKER_APP_DEBUG` | `false` | Mode debug Laravel |
| `DOCKER_APP_URL` | `http://localhost:8080` | URL publik aplikasi pada Nginx |
| `DB_CONNECTION` | `mysql` | Driver database utama |
| `DB_HOST` | `db` | Nama service database di dalam network `siruka_net` |
| `DB_PORT` | `3306` | Port internal MySQL (tidak diekspos ke host) |
| `DB_DATABASE` | `siruka` | Nama database |
| `DB_USERNAME` | `siruka_user` | User non-root aplikasi untuk MySQL |
| `DB_PASSWORD` | `siruka_secret` | Password user aplikasi MySQL |
| `DB_ROOT_PASSWORD` | `siruka_root_secret` | Password root MySQL (dipakai juga oleh healthcheck `mysqladmin ping`) |
| `AUTO_MIGRATE` | `true` | Jalankan `php artisan migrate --force` otomatis saat kontainer `app` startup |

---

## 📄 Lisensi
Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
