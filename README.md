# Sistem Perpustakaan - devops1

Aplikasi perpustakaan berbasis web untuk tugas mata kuliah Proyek Teknologi Informasi.
Dibangun dengan **Laravel 11 + Vue 3 + Inertia.js + MariaDB**.

## Prinsip Proyek: Container-First
Semua *runtime* (PHP, Composer, Node.js, Nginx, MariaDB) berjalan di dalam container. 
**PC Host tidak akan terotori oleh instalasi lokal.** Cukup punya Podman (atau Docker) dan Git, maka proyek ini bisa jalan di Windows, Linux, maupun macOS tanpa perlu install PHP/Node.js di sistem.

## Fitur & Status Pengerjaan
- [x] Setup Infrastruktur Container (Podman, Nginx, MariaDB)
- [x] Skema Database & Migration (users, categories, books, loans, reservations)
- [x] Model Eloquent & Relasi
- [x] Seeder Data Dummy (Admin, Pustakawan, Anggota, Buku, Peminjaman)
- [x] Autentikasi & Role Middleware (Admin, Pustakawan, Anggota)
- [x] Dashboard Dasar (Admin & Anggota)
- [x] CRUD Buku - Tampilan Daftar/Index (Admin)
- [ ] CRUD Buku - Form Create & Edit
- [ ] CRUD Kategori
- [ ] Transaksi Peminjaman & Pengembalian
- [ ] OPAC Publik (Katalog tanpa login)

## Kredensial Development
Semua password user: `password123`
- **Admin**: `admin@perpus.test`
- **Pustakawan**: `pustakawan1@perpus.test`
- **Anggota**: `anggota1@perpus.test`

## Panduan Cepat
1. Clone repo: `git clone https://gitlab.com/Bimawahy/devops1.git`
2. Ikuti panduan setup lengkap di **[SETUP.md](./SETUP.md)**.
3. Untuk panduan alur kerja kelompok, baca **[WORKFLOW.md](./WORKFLOW.md)**.
4. Jika error, baca **[TROUBLESHOOTING.md](./TROUBLESHOOTING.md)**.

## Tim Pengembang
- Dandy
- Bima
- Ichsan