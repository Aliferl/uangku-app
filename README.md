# uangku

Pencatatan keuangan pribadi berbasis Laravel: multi-user, banyak dompet, pemasukan/pengeluaran, transfer, ringkasan, dan laporan.

## Prasyarat

- Docker Desktop aktif
- PostgreSQL bisa diakses dari host pada port `5433`
- Database `uangku` sudah dibuat
- Kredensial PostgreSQL yang benar

## Setup lokal

1. Salin `.env.example` menjadi `.env`, lalu isi `DB_PASSWORD` dengan password lokal Anda. Jangan commit `.env`.
2. Jalankan PowerShell dari root project:

   ```powershell
   .\scripts\setup.ps1
   ```

3. Bila skema database belum dibuat dan database sudah dicadangkan, jalankan secara manual:

   ```powershell
   .\scripts\backup.ps1
   .\scripts\migrate.ps1
   ```

   Migrasi tidak berjalan otomatis saat container mulai. Script migrasi meminta konfirmasi eksplisit.

4. Buka `http://localhost:8000`.

## Script kerja harian

```powershell
.\scripts\test.ps1       # jalankan test Laravel di container
.\scripts\backup.ps1     # backup PostgreSQL ke database/backups (diabaikan Git)
docker compose up -d      # start tanpa build ulang
```

Perubahan PHP/Blade/route langsung terbaca lewat bind mount. Perubahan Dockerfile atau build config membutuhkan `docker compose up -d --build`.

## Git & keamanan

Commit `composer.lock` agar versi dependency konsisten. Jangan commit `.env`, password/token, dump/backup database, file key, `vendor`, atau `node_modules`. `.env.example` adalah template tanpa password.

Sebelum push, periksa:

```powershell
git status --short
git diff --cached --name-only
git diff --cached -- .env .env.example
```

Jangan push jika `.env`, kredensial, atau backup database muncul di staged files. Jika secret pernah masuk commit, menghapusnya dari commit terbaru tidak cukup—rotasi secret.
