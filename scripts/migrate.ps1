$ErrorActionPreference = 'Stop'

$confirmation = Read-Host 'Migrasi dapat mengubah skema database. Pastikan backup tersedia. Ketik MIGRATE untuk melanjutkan'
if ($confirmation -cne 'MIGRATE') {
    Write-Host 'Dibatalkan; database tidak diubah.'
    exit 1
}

docker compose exec app php artisan migrate
if ($LASTEXITCODE -ne 0) { throw 'Migrasi gagal. Periksa output di atas; jangan mengulang tanpa meninjau penyebab.' }
