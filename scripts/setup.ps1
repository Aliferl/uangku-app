$ErrorActionPreference = 'Stop'

if (-not (Get-Command docker -ErrorAction SilentlyContinue)) {
    throw 'Docker CLI tidak ditemukan. Pasang dan jalankan Docker Desktop terlebih dahulu.'
}

docker compose up -d --build
if ($LASTEXITCODE -ne 0) { throw 'Gagal membangun/menyalakan container.' }

docker compose exec app php artisan key:generate
if ($LASTEXITCODE -ne 0) { throw 'Gagal membuat APP_KEY.' }

Write-Host 'Setup container selesai. Migrasi database TIDAK dijalankan otomatis.'
Write-Host 'Jika database baru/sudah dicadangkan, jalankan .\scripts\migrate.ps1 secara manual.'
