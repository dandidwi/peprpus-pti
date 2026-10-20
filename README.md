# 📚 Sistem Perpustakaan — devops1

Aplikasi perpustakaan berbasis web untuk tugas mata **kuliah**.

Dibangun dengan **Laravel 11 + Vue 3 + Inertia.js + MariaDB**, dijalankan menggunakan **Podman** sebagai container runtime.

---

## 🎯 Fitur

### Sudah Selesai
- [x] Setup environment (Podman + MariaDB)
- [x] Skema database (users, categories, books, loans, reservations)
- [x] Model Eloquent + relasi antar tabel
- [x] Seeder data dummy (8 user, 5 kategori, 20 buku, 5 loan)
- [x] Autentikasi (login, register, logout) via Laravel Breeze
- [x] Role-based access control (Admin, Pustakawan, Anggota, Publik)
- [x] Middleware `EnsureRole` + redirect setelah login sesuai role
- [x] Dashboard terpisah untuk admin dan anggota

### Rencana
- [ ] CRUD Buku (admin/pustakawan)
- [ ] CRUD Kategori
- [ ] Manajemen Anggota
- [ ] Proses Peminjaman & Pengembalian
- [ ] Perhitungan Denda Otomatis
- [ ] OPAC publik (katalog tanpa login)
- [ ] Halaman Riwayat Pinjam (anggota)
- [ ] Upload cover buku

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 11 (PHP 8.2+) |
| Frontend | Vue 3 + Inertia.js + Tailwind CSS |
| Database | MariaDB (via Podman) |
| Build Tool | Vite |
| Auth | Laravel Breeze |
| Container | Podman + podman-compose |

---

## 📁 Struktur Repo

```
devops1/
├── compose.yaml              # Konfigurasi Podman (MariaDB)
├── README.md
├── SETUP.md                  # Panduan setup lengkap
└── perpustakaan-app/         # Aplikasi Laravel + Vue
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/
    │   │   └── Middleware/
    │   │       └── EnsureRole.php
    │   └── Models/
    │       ├── User.php
    │       ├── Category.php
    │       ├── Book.php
    │       ├── Loan.php
    │       └── Reservation.php
    ├── database/
    │   ├── migrations/
    │   └── seeders/
    ├── resources/
    │   └── js/
    │       └── Pages/
    │           ├── Admin/Dashboard.vue
    │           └── Anggota/Dashboard.vue
    └── routes/
        └── web.php
```

---

## 🚀 Quick Start (PC Baru)

Kalau clone di PC baru (rumah, laptop teman, dll), ikuti panduan lengkap di **[SETUP.md](./SETUP.md)**.

Ringkasan:

```powershell
# 1. Clone repo
git clone https://gitlab.com/Bimawahy/devops1.git
cd devops1
git checkout dandy

# 2. Start MariaDB
podman machine start
podman-compose up -d

# 3. Setup Laravel
cd perpustakaan-app
copy .env.example .env
composer install
php artisan key:generate
# (edit .env — isi DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
php artisan migrate --seed
npm install
npm run build

# 4. Jalankan
php artisan serve
```

Buka: **http://localhost:8000**

---

## 👥 Role Pengguna

| Role | Akses |
|---|---|
| **Admin** | Semua fitur + kelola user + pengaturan sistem |
| **Pustakawan** | Kelola buku, proses peminjaman, lihat laporan |
| **Anggota** | Lihat katalog, pinjam buku, lihat riwayat sendiri |
| **Publik** | Lihat katalog saja (tanpa login, belum diimplementasi) |

---

## 🔑 Kredensial Development

**Semua user default password: `password123`**

| Role | Email |
|---|---|
| Admin | `admin@perpus.test` |
| Pustakawan | `pustakawan1@perpus.test` |
| Pustakawan | `pustakawan2@perpus.test` |
| Anggota | `anggota1@perpus.test` s/d `anggota5@perpus.test` |

> ⚠️ Kredensial ini **hanya untuk development**. Jangan pakai di production.

---

## 🗄️ Akses Database

**Koneksi dari host (DBeaver / HeidiSQL / TablePlus):**

| Setting | Value |
|---|---|
| Host | `127.0.0.1` |
| Port | `3306` |
| User | `perpus_user` |
| Password | `perpus_pass` |
| Database | `perpustakaan_db` |

**Masuk ke shell MariaDB via terminal:**

```powershell
podman exec -it perpus-mariadb mariadb -u perpus_user -pperpus_pass perpustakaan_db
```

**Reset database + seed ulang (hati-hati, data hilang):**

```powershell
cd perpustakaan-app
php artisan migrate:fresh --seed
```

---

## 🌿 Branch Workflow

Tim pakai branch terpisah per orang:

- `main` — branch produksi (jangan push langsung)
- `dandy`, `bima`, `ichsan` — branch masing-masing anggota
- `beta`, `FITUR_BARU`, `BUG_FIX` — untuk eksperimen / staging

**Alur kerja:**

```powershell
# Pindah ke branch sendiri
git checkout dandy

# Ambil update terbaru
git pull origin dandy

# ... kerjakan fitur ...

# Commit & push
git add .
git commit -m "feat: deskripsi fitur"
git push origin dandy
```

Setelah branch stabil, ajukan **Merge Request** ke `main` via GitLab.

---

## 📋 Status Pengerjaan

| Tahap | Status |
|---|---|
| 1. Setup Podman + MariaDB | ✅ |
| 2. Skema Database & Migration | ✅ |
| 3. Model Eloquent + Relasi | ✅ |
| 4. Seeder Data Dummy | ✅ |
| 5. Autentikasi + Role Middleware | ✅ |
| 6. CRUD Buku | ⏳ Next |
| 7. CRUD Kategori | ⏳ |
| 8. Peminjaman & Pengembalian | ⏳ |
| 9. OPAC Publik | ⏳ |
| 10. Dokumentasi & Laporan | ⏳ |

---

## 🆘 Troubleshooting

**Q: `php artisan` error "Could not open input file: artisan"**
A: Kamu bukan di folder `perpustakaan-app`. `cd perpustakaan-app` dulu.

**Q: `SQLSTATE[HY000] [2002] Connection refused`**
A: MariaDB belum jalan. Cek `podman ps`, harus ada `perpus-mariadb` status `Up`. Kalau belum: `podman-compose up -d`.

**Q: `Vite manifest not found`**
A: Frontend belum di-build. Jalankan `npm run build`.

**Q: Login sukses tapi blank page**
A: Sama seperti di atas — `npm run build` atau `npm run dev`.

**Q: `Route [admin.dashboard] not defined`**
A: `routes/web.php` belum di-update. Cek apakah route `admin.dashboard` dan `anggota.dashboard` ada di file tersebut.

**Q: `Target class [role] does not exist`**
A: Alias middleware `role` belum didaftarkan di `bootstrap/app.php`.

---

## 📝 Catatan

- `.env` **tidak di-commit** ke repo (berisi kredensial). Setiap PC baru harus copy dari `.env.example` lalu isi manual.
- `vendor/`, `node_modules/`, `public/build/` juga di-ignore untuk menjaga repo tetap kecil.
- Kalau `podman-compose` tidak dikenali, install: `pip install podman-compose`, atau pakai `podman compose` (built-in).

---

## 👨‍💻 Tim

- Dandy
- Bima
- Ichsan
