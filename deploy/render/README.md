# Deploy Laravel SIPGAR ke Render dan Neon

Render mengambil aplikasi dari branch `main`. Gunakan Web Service dengan runtime **Docker**, tipe instance **Free**, root directory proyek, Dockerfile `./Dockerfile`, dan health check `/up`. Biarkan Docker Command kosong agar Render memakai startup bawaan image.

## Environment Render

Simpan nilai rahasia hanya dalam pengaturan Environment Render. Pertahankan `APP_KEY` production yang sudah ditetapkan dan gunakan `APP_URL` HTTPS dari layanan Render. Nilai konfigurasi yang dipakai:

| Variabel | Konfigurasi |
| --- | --- |
| `APP_ENV`, `APP_DEBUG` | `production`, `false` |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | Connection string PostgreSQL Neon dengan `sslmode=require`. `DATABASE_URL` juga diterima bila `DB_URL` tidak ada. |
| `DB_SSLMODE` | `require` jika URL tidak menetapkan SSL mode. |
| `PORT` | Nilai yang disediakan Render, dengan default 10000. |
| `RENDER_RUN_MIGRATIONS` | Default `true`. Gunakan `false` bila migrasi sudah dikelola secara terpisah. |

Startup menguji konfigurasi Apache, membuat cache konfigurasi Laravel, lalu menjalankan migrasi yang masih pending. Satu transaksi dan advisory lock PostgreSQL mencegah dua proses deploy menjalankan migrasi SIPGAR bersamaan. Deploy tidak menjalankan seeder atau reset database. Cadangkan atau buat branch Neon sebelum migrasi production jika berisi data penting. Database MySQL lokal tidak dipindahkan otomatis ke Neon.

Image runtime memakai batas 96 MB per proses PHP dan maksimum tiga worker Apache. Build Composer dan Vite berlangsung di stage terpisah. Flutter, model ML, dependensi lokal, dan file rahasia berada di luar konteks build. Disk Render Free bersifat sementara sehingga unggahan runtime, termasuk foto baru dan bukti pembayaran, memerlukan penyimpanan eksternal bila harus bertahan setelah redeploy atau restart. Startup tidak menjalankan worker ML.

Seeder demo hanya untuk non-production. Saat mengujinya di database sementara, tetapkan `SIPGAR_SEED_PASSWORD` dengan nilai buatan minimal 12 karakter. Jangan jalankan seeder demo di Neon production.

Rujukan: [Docker di Render](https://render.com/docs/docker), [Render Free](https://render.com/docs/free), [koneksi Neon](https://neon.com/docs/connect/connect-from-any-app).
