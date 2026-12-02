$ErrorActionPreference = 'Stop'

docker compose exec app php artisan test
if ($LASTEXITCODE -ne 0) { throw 'Test gagal.' }
