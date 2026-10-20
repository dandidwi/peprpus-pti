# 🛠️ Panduan Setup Development — Perpustakaan

Panduan lengkap setup proyek dari **nol** di PC baru (Windows).

---

## 📦 Prerequisites

Install dulu sebelum mulai:

### 1. PHP 8.2+ dengan ekstensi wajib

Download dari [windows.php.net](https://windows.php.net/download/) (pilih **VS17 x64 Thread Safe**).

Ekstensi yang wajib aktif di `php.ini` (hapus `;` di depannya):
```ini
extension=curl
extension=fileinfo
extension=gd
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=zip
```

Cek setelah install:
```powershell
php -v
php -m
```

### 2. Composer

Download dari [getcomposer.org](https://getcomposer.org/download/). Installer Windows, ikuti wizard.

Cek: `composer -V`

### 3. Node.js 18+ & npm

Download dari [nodejs.org](https://nodejs.org) (pilih **LTS**).

Cek: `node -v` dan `npm -v`

### 4. Podman Desktop

Download dari [podman-desktop.io](https://podman-desktop.io/). Install, jalankan sekali, dan pastikan WSL2 backend aktif.

Cek: `podman -v`

### 5. podman-compose (opsional tapi disarankan)

```powershell
pip install podman-compose
```

Cek: `podman-compose -v`

### 6. Git

Download dari [git-scm.com](https://git-scm.com/).

Cek: `git -v`

---

## 🚀 Langkah 1 — Clone Repo

```powershell
git clone https://gitlab.com/Bimawahy/devops1.git
cd devops1
git checkout dandy
```

Pastikan struktur folder:
```
devops1/
├── compose.yaml
├── README.md
├── SETUP.md
└── perpustakaan-app/
```

---

## 🐬 Langkah 2 — Start MariaDB via Podman

### 2a. Inisialisasi Podman machine (sekali saja per PC)

```powershell
podman machine list
```

Kalau kosong (belum ada machine):

```powershell
podman machine init
podman machine start
```

Kalau sudah ada tapi mati:

```powershell
podman machine start
```

### 2b. Jalankan container MariaDB

**Dari root repo** (`devops1/`, tempat `compose.yaml` berada):

```powershell
podman-compose up -d
```

Atau kalau `podman-compose` tidak dikenali:

```powershell
podman compose up -d
```

### 2c. Verifikasi

```powershell
podman ps
```

Harus muncul:

```
CONTAINER ID  IMAGE  ...  STATUS       PORTS                   NAMES
xxxxxxx       mariadb:lts  ...  Up X minutes  0.0.0.0:3306->3306/tcp  perpus-mariadb
```

Kalau `STATUS` bukan `Up` → cek log: `podman logs perpus-mariadb`

### 2d. Cek koneksi dari dalam container

```powershell
podman exec -it perpus-mariadb mariadb -u perpus_user -pperpus_pass perpustakaan_db -e "SHOW TABLES;"
```

Harusnya keluar daftar tabel. Kalau masih kosong (belum migrate), itu normal — lanjut ke Langkah 3.

---

## 🏗️ Langkah 3 — Setup Laravel

### 3a. Masuk ke folder aplikasi

```powershell
cd perpustakaan-app
```

Pastikan ada file `artisan`:
```powershell
dir artisan
```

### 3b. Install dependency PHP

```powershell
composer install
```

### 3c. Copy `.env.example` → `.env`

```powershell
copy .env.example .env
```

### 3d. Generate app key

```powershell
php artisan key:generate
```

### 3e. Edit `.env` — isi bagian database

Buka `.env` dengan editor (VSCode, Notepad++, dll). Cari bagian:

```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

Ubah jadi:

```env
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_db
DB_USERNAME=perpus_user
DB_PASSWORD=perpus_pass
```

> ⚠️ **Penting:**
> - Hapus tanda `#` di depan
> - **Tanpa spasi** di sekitar `=` (`DB_HOST=127.0.0.1`, bukan `DB_HOST = 127.0.0.1`)
> - `DB_HOST=127.0.0.1` karena Laravel jalan **di host Windows**, bukan di dalam container
> - Kalau nanti Laravel dipindah ke dalam container, baru ganti jadi `DB_HOST=mariadb`

### 3f. Migrate & seed database

```powershell
php artisan migrate --seed
```

Output yang diharapkan:
```
INFO  Running migrations.
...
INFO  Seeding database.
Database\Seeders\UserSeeder ............ DONE
Database\Seeders\CategorySeeder ........ DONE
Database\Seeders\BookSeeder ............ DONE
Database\Seeders\LoanSeeder ............ DONE
```

### 3g. Verifikasi database

```powershell
php artisan tinker
```

Di dalam tinker:
```php
\App\Models\User::count();        // = 8
\App\Models\Book::count();        // = 20
\App\Models\Loan::count();        // = 5
exit
```

Kalau semua angka cocok → database ✅.

---

## 🎨 Langkah 4 — Setup Frontend

### 4a. Install dependency JS

```powershell
npm install
```

### 4b. Build aset (production mode)

```powershell
npm run build
```

Atau, kalau mau **auto-rebuild saat edit Vue** (development):

```powershell
npm run dev
```

Jalankan `npm run dev` di **terminal terpisah** (biarkan tetap berjalan).

---

## 🚀 Langkah 5 — Jalankan Aplikasi

Dari folder `perpustakaan-app`:

```powershell
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## ✅ Test Login

| Role | Email | Password |
|---|---|---|
| Admin | `admin@perpus.test` | `password123` |
| Pustakawan | `pustakawan1@perpus.test` | `password123` |
| Anggota | `anggota1@perpus.test` | `password123` |

**Hasil yang diharapkan:**
- Login admin → redirect ke `/admin/dashboard`
- Login anggota → redirect ke `/anggota/dashboard`
- Akses `/admin/dashboard` sebagai anggota → **403 Forbidden**
- Akses `/admin/dashboard` tanpa login → redirect ke `/login`

---

## 🔄 Alur Harian Setelah Setup

Setiap kali mau ngoding, dari root repo:

```powershell
# 1. Pastikan Podman machine & MariaDB jalan
podman machine start
podman ps                          # harus ada perpus-mariadb Up

# 2. Kalau MariaDB mati, nyalakan
podman-compose up -d

# 3. Tarik update terbaru
git pull origin dandy

# 4. Masuk folder aplikasi
cd perpustakaan-app

# 5. Terminal 1: jalankan Laravel
php artisan serve

# 6. Terminal 2: jalankan Vite (auto-reload)
npm run dev
```

---

## 🆘 Troubleshooting

| Error | Penyebab | Fix |
|---|---|---|
| `Could not open input file: artisan` | Bukan di folder `perpustakaan-app` | `cd perpustakaan-app` |
| `SQLSTATE[HY000] [2002] Connection refused` | MariaDB belum jalan | `podman-compose up -d` |
| `Access denied for user 'perpus_user'` | Kredensial `.env` ≠ `compose.yaml` | Samakan `DB_USERNAME`/`DB_PASSWORD` dengan `MARIADB_USER`/`MARIADB_PASSWORD` |
| `Unknown database 'perpustakaan_db'` | Container dibuat tapi env beda | `podman-compose down -v` lalu `podman-compose up -d` (hapus volume) |
| `Cannot add foreign key constraint` | Urutan migration salah | Pastikan `categories` < `books` < `loans` di `database/migrations/` |
| `Route [admin.dashboard] not defined` | `routes/web.php` belum lengkap | Cek route `admin.dashboard` dan `anggota.dashboard` ada |
| `Target class [role] does not exist` | Middleware belum didaftarkan | Cek alias `role` di `bootstrap/app.php` |
| Blank page setelah login | Vite belum build | `npm run build` atau `npm run dev` |
| `Vite manifest not found` | Sama seperti di atas | `npm run build` |
| `php artisan` gagal karena parse error | Syntax error di suatu file | Jalankan `php -l <file>` untuk cek |
| Migration error `Out of range value for column 'year'` | Kolom `year` pakai tipe `YEAR` (range 1901-2155) | Ganti ke `smallInteger` di migration (sudah difix) |

---

## 🧹 Reset Total (Nuclear Option)

Kalau benar-benar kacau dan mau mulai dari bersih:

```powershell
# 1. Hentikan container + hapus volume
cd "path\ke\devops1"
podman-compose down -v

# 2. Nyala ulang MariaDB (data fresh)
podman-compose up -d

# 3. Masuk Laravel, reset DB
cd perpustakaan-app
php artisan migrate:fresh --seed

# 4. Rebuild frontend
npm run build
```

> ⚠️ `podman-compose down -v` **menghapus semua data** MariaDB. Hanya lakukan kalau memang mau mulai dari nol.

---

## 📞 Bantuan

Kalau nyangkut, kirim ke grup:
1. Output command yang error (lengkap)
2. OS yang dipakai (Windows 10/11)
3. Versi: `php -v`, `node -v`, `podman -v`