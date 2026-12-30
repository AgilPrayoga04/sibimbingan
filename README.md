# SiBimbingan: Portal Tracking Skripsi & Logbook Digital (Laravel 11)

**Live Demo:** https://sibimbingan.giilzdev.cv  
**REST API Playground:** https://sibimbingan.giilzdev.cv/api-docs  
**API Health Check:** https://sibimbingan.giilzdev.cv/api/v1/health

Sistem informasi akademik berbasis **Laravel 11** dan **MySQL/SQLite** untuk memantau progres bab skripsi (Proposal, Bab I-V, Sidang), pengajuan jadwal bimbingan, arsip catatan revisi, cetak Kartu Kendali PDF, serta menyediakan **REST API JSON** dengan autentikasi Bearer Token.

## Fitur Utama (3 Aktor / RBAC)
- **Mahasiswa:** Memantau persentase progres bab otomatis, mengajukan dokumen bab/revisi, mengajukan jadwal bimbingan (offline/online), mengisi logbook digital, pratinjau naskah A4, dan mencetak Kartu Kendali A4 PDF.
- **Dosen Pembimbing:** Menyetujui/menolak jadwal bimbingan, memberikan ACC bab atau meminta revisi dengan catatan versi, serta memverifikasi (paraf digital) logbook mahasiswa.
- **Admin Prodi:** Memantau seluruh progres skripsi mahasiswa S1 Sistem Informasi, rata-rata progres, menambah plotting skripsi baru, dan mencetak rekap logbook.

## Arsitektur Basis Data (6 Entitas Utama, 3NF)
```mermaid
erDiagram
    USERS ||--o| THESES : "student_id"
    USERS ||--o{ THESES : "supervisor_id"
    THESES ||--|{ THESIS_CHAPTERS : "has"
    THESES ||--o{ GUIDANCE_SCHEDULES : "has"
    THESES ||--o{ GUIDANCE_LOGS : "has"
    THESIS_CHAPTERS ||--o{ REVISIONS : "has"
    THESIS_CHAPTERS ||--o{ GUIDANCE_LOGS : "references"
```

## REST API Endpoints (`/api/v1`)
Tersedia juga halaman interaktif **API Playground** di `/api-docs` serta file `SiBimbingan.postman_collection.json` yang siap di-import ke Postman.

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/v1/health` | Public | Health check API |
| `POST` | `/api/v1/auth/login` | Public | Login & terbitkan Bearer token |
| `GET` | `/api/v1/me` | Bearer | Profil user aktif |
| `GET` | `/api/v1/theses` | Bearer | Daftar skripsi sesuai role |
| `GET` | `/api/v1/theses/{id}` | Bearer | Detail skripsi + bab + revisi + jadwal + logbook |
| `POST` | `/api/v1/theses/{id}/schedules` | Bearer | Ajukan jadwal bimbingan |
| `PATCH` | `/api/v1/schedules/{id}/status` | Bearer (Dosen/Admin) | Setujui/tolak/selesaikan jadwal |
| `POST` | `/api/v1/theses/{id}/logs` | Bearer | Tambah entri logbook |
| `PATCH` | `/api/v1/logs/{id}/verify` | Bearer (Dosen/Admin) | Verifikasi logbook |
| `PATCH` | `/api/v1/chapters/{id}/review` | Bearer (Dosen/Admin) | ACC atau minta revisi bab (+ auto hitung progres) |

## Akun Demo (Seeder)
Password semua akun demo: `password123`
- **Mahasiswa:** `mahasiswa@sibimbingan.test`
- **Dosen Pembimbing:** `dosen@sibimbingan.test`
- **Admin Prodi:** `admin@sibimbingan.test`

## Menjalankan Lokal
```bash
php artisan migrate:fresh --seed
php artisan serve
```
Buka `http://127.0.0.1:8000` di browser.

## Deploy Cepat (Tanpa VPS: Render.com / Railway)
Repositori ini sudah dilengkapi `Dockerfile` siap pakai untuk deploy langsung di Render.com, Railway, atau Docker VPS.
