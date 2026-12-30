# Jenkins Lokal untuk CI Perpustakaan

Panduan ini berlaku untuk **Podman** maupun **Docker**. Semua perintah netral; ganti `podman` menjadi `docker` (atau sebaliknya) sesuai yang kamu pakai.

Tidak butuh server. Jenkins jalan di laptop.

---

## Prasyarat
- Podman Desktop / Podman CLI, **atau** Docker Desktop / Docker CLI
- Git
- (Opsional) SSH key atau Personal Access Token GitLab untuk checkout private repo

---

## Langkah 1 - Build image Jenkins custom

Image custom ini sudah berisi PHP 8.2, Composer, Node 20, dan npm.

```bash
podman build -t perpus-jenkins:1.0 jenkins/
# atau: docker build -t perpus-jenkins:1.0 jenkins/
```

Build sekali saja. Ulangi bila `jenkins/Containerfile` berubah.

---

## Langkah 2 - Jalankan Jenkins

```bash
podman compose -f jenkins/jenkins-compose.yaml up -d
# atau: docker compose -f jenkins/jenkins-compose.yaml up -d
```

Tunggu ~30 detik. Cek status:

```bash
podman ps
# atau: docker ps
```

Harus muncul container `perpus-jenkins` dengan port `8080` dan `50000`.

---

## Langkah 3 - Ambil password admin awal

```bash
podman exec perpus-jenkins cat /var/jenkins_home/secrets/initialAdminPassword
# atau: docker exec perpus-jenkins cat /var/jenkins_home/secrets/initialAdminPassword
```

Salin password. Buka browser ke **http://localhost:8080**, tempelkan password.

---

## Langkah 4 - Wizard awal Jenkins

1. Pilih **Install suggested plugins**. Tunggu sampai selesai.
2. Buat user admin (username + password sendiri).
3. Jenkins URL: biarkan `http://localhost:8080/`.
4. Selesai.

---

## Langkah 5 - Tambah plugin yang dibutuhkan

**Manage Jenkins -> Plugins -> Available plugins**, cari dan install:

- **Git**
- **GitLab**
- **Pipeline**
- **Pipeline: Stage View**
- **Timestamper**

Restart Jenkins bila diminta.

---

## Langkah 6 - Buat job pipeline

**New Item -> Pipeline -> nama: `perpus-ci` -> OK.**

Bagian **Pipeline**:

- Definition: **Pipeline script from SCM**
- SCM: **Git**
- Repository URL: `https://gitlab.com/dandy23/tugasdevops.git`
- Credentials: tambah **Username with password** (username GitLab, password = Personal Access Token `read_repository`).
- Branch Specifier: `*/dandy` (untuk uji awal), ganti ke `*/main` setelah merge.
- Script Path: `Jenkinsfile`

**Save.**

Bagian **Build Triggers**:
- Centang **Poll SCM** -> Schedule: `H/2 * * * *` (cek GitLab tiap 2 menit).
  Alternatif tanpa polling: cukup klik **Build Now** manual setiap kali mau build.

---

## Langkah 7 - Jalankan build pertama

Klik **Build Now**. Lihat **Console Output**.

Tahap yang akan dijalankan:
1. Checkout
2. Install Backend Deps (composer install)
3. Prepare Env
4. Lint (Pint)
5. Unit & Feature Test (php artisan test)
6. Install Frontend Deps (npm ci)
7. Build Frontend (npm run build)

- Bila semua lulus: **build hijau**. Screenshot untuk laporan.
- Bila ada yang gagal: **build merah**. Screenshot juga, lalu perbaiki kode, jalankan ulang, screenshot hijau.

---

## Bukti untuk laporan UTS

Simpan dua screenshot:
1. Build yang **gagal** (merah) beserta pesan error dari Console Output.
2. Build yang **lulus** (hijau) setelah perbaikan.

Pipeline GitLab (`.gitlab-ci.yml`) tetap ada dan berjalan paralel untuk SAST + Secret Detection. Dua-duanya hijau = aman.

---

## Perintah harian

```bash
# Nyalakan
podman compose -f jenkins/jenkins-compose.yaml up -d

# Matikan
podman compose -f jenkins/jenkins-compose.yaml down

# Hapus total (termasuk data Jenkins - hati-hati)
podman compose -f jenkins/jenkins-compose.yaml down -v
```

---

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `php: command not found` di pipeline | Image custom belum ter-build. Jalankan Langkah 1. |
| `permission denied` saat checkout private repo | Tambah Credentials Personal Access Token di Langkah 6. |
| Jenkins tidak otomatis build saat `git push` | Normal. Jenkins lokal tidak menerima webhook dari GitLab. Pakai **Poll SCM** atau **Build Now** manual. |
| Port 8080 sudah dipakai | Ubah di `jenkins-compose.yaml` bagian `ports` jadi `8090:8080`. |
| Butuh docker/podman di dalam pipeline | Buka komentar volume socket di `jenkins-compose.yaml`. |
