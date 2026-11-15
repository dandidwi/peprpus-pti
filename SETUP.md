# Panduan Setup Lengkap (Cross-Platform)

Panduan ini berlaku untuk Windows, Linux, dan macOS. Dengan pendekatan **Container-First**, PC Host hanya butuh Git dan Podman (atau Docker). Tidak perlu install PHP, Composer, Node.js, atau MariaDB secara lokal.

---

## Prasyarat (Wajib)
Sebelum mulai, pastikan PC lu sudah terinstall:
1. **Git** (untuk clone repo)
2. **Podman Desktop** (atau Docker Desktop)
3. **Terminal** (PowerShell di Windows, Terminal/Zsh di Mac/Linux)

---

## Langkah 1: Clone Repository
Buka terminal, lalu jalankan:
git clone https://gitlab.com/dandy23/tugasdevops.git
cd tugasdevops

---

## Langkah 2: Nyalakan Container (Podman / Docker)
*Catatan: Jika menggunakan Docker, ganti semua perintah `podman` menjadi `docker`.*

### 2a. Inisialisasi Podman (Khusus Windows & Mac)
Jika baru pertama kali pakai Podman, pastikan mesin virtual-nya menyala:
podman machine start

### 2b. Jalankan Service
Dari dalam folder `devops1`, jalankan:
podman compose up -d --build
Tunggu sekitar 10-15 detik agar container selesai dibangun dan database siap.

### 2c. Verifikasi Container
Pastikan ketiga container berstatus `Up`:
podman ps
Harus muncul:
- `perpus-app`
- `perpus-web` (Port 8000)
- `perpus-mariadb` (Port 3306)

---

## Langkah 3: Konfigurasi Environment (.env)
Laravel butuh file `.env`. Kita akan meng-copy dari contoh dan **wajib** mengubah konfigurasi database.

Jalankan perintah ini secara berurutan:
# 1. Copy file .env.example ke .env
podman exec perpus-app cp .env.example .env

# 2. Ubah konfigurasi Database di dalam .env
# Nilai kredensial TIDAK ditulis di dokumentasi ini.
# Ambil nilainya dari file .env di root repo (dibuat dari .env.example).
- podman exec perpus-app sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=mariadb/' .env
- podman exec perpus-app sed -i 's/^# DB_HOST=.*/DB_HOST=db/' .env
- podman exec perpus-app sed -i 's/^# DB_PORT=.*/DB_PORT=3306/' .env
- podman exec perpus-app sed -i 's/^# DB_DATABASE=.*/DB_DATABASE=<isi dari .env>/' .env
- podman exec perpus-app sed -i 's/^# DB_USERNAME=.*/DB_USERNAME=<isi dari .env>/' .env
- podman exec perpus-app sed -i 's/^# DB_PASSWORD=.*/DB_PASSWORD=<isi dari .env>/' .env

*(Penting: Jangan gunakan `127.0.0.1` untuk DB_HOST. Harus `db` karena Laravel dan MariaDB berjalan di dalam jaringan container yang sama).*

---

## Langkah 4: Setup Backend (Laravel)
Jalankan perintah ini satu per satu:
# 1. Install dependency PHP
podman exec perpus-app composer install

# 2. Generate Application Key
podman exec perpus-app php artisan key:generate

# 3. Migrasi tabel & isi data dummy (Seeder)
podman exec perpus-app php artisan migrate --seed
Tunggu hingga proses selesai. Di akhir, lu harusnya melihat output `Database\Seeders\UserSeeder ... DONE` dll.

---

## Langkah 5: Setup Frontend (Vue + Vite)
Jalankan perintah ini untuk menginstall library Javascript dan meng-compile aset (CSS/JS):
# 1. Install dependency Node.js
podman exec perpus-app npm install

# 2. Build aset untuk production
podman exec perpus-app npm run build

---

## Langkah 6: Akses Aplikasi
Buka browser (Chrome/Firefox/Edge) dan akses:
**`http://localhost:8000`**
**`http://127.0.0.1:8000`**

Jika halaman beranda Laravel (berwarna putih dengan logo Laravel merah) muncul, berarti setup **BERHASIL**.

### Tes Login:
1. Klik tombol **Log in** di pojok kanan atas.
2. Masukkan kredensial:
   - **Email**: `admin@perpus.test`
   - **Password**: `password123`
3. Jika berhasil, lu akan diarahkan ke halaman **Dashboard Admin**.

---

## Perintah Harian (Setelah Setup Selesai)
Setiap kali lu mau lanjut ngoding di lain hari, lu **tidak perlu** mengulangi Langkah 1-5. Cukup:
# 1. Nyalakan container (jika PC baru dinyalakan)
podman compose up -d

# 2. Buka browser ke http://localhost:8000

Jika lu mengubah kode di file `.vue` (Frontend), jalankan build ulang agar perubahannya muncul:
podman exec perpus-app npm run build

Jika lu mengubah kode di file `.php` (Backend), perubahannya akan langsung aktif tanpa perlu restart container.

---

## Troubleshooting (Jika Gagal)
- **Error `podman: command not found`**: Pastikan Podman sudah terinstall dan masuk ke PATH sistem.
- **Error `port is already allocated`**: Port 8000 atau 3306 sedang dipakai aplikasi lain. Matikan aplikasi tersebut, atau ubah port di `compose.yaml`.
- **Layar Putih di Browser**: Frontend gagal di-build. Jalankan `podman exec perpus-app npm run build` lalu `Ctrl+F5` di browser.
- **Error koneksi Database**: Pastikan isi `.env` sudah benar (DB_HOST=db) dan container `perpus-mariadb` berstatus Up.
