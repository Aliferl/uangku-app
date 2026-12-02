$ErrorActionPreference = 'Stop'

$timestamp = Get-Date -Format 'yyyyMMdd-HHmmss'
$backupDir = Join-Path $PSScriptRoot '..\database\backups'
New-Item -ItemType Directory -Force -Path $backupDir | Out-Null
$backupFile = Join-Path $backupDir "uangku-$timestamp.dump"

$containerId = docker compose ps -q app
if ($LASTEXITCODE -ne 0 -or -not $containerId) { throw 'Container aplikasi belum aktif.' }
docker compose exec -T app pg_dump --version
if ($LASTEXITCODE -ne 0) { throw 'pg_dump tidak tersedia. Jalankan container dengan image yang sudah dibangun ulang.' }

$dbUser = docker compose exec -T app printenv DB_USERNAME
if ($LASTEXITCODE -ne 0 -or -not $dbUser) { throw 'DB_USERNAME tidak tersedia di container.' }
$dbName = docker compose exec -T app printenv DB_DATABASE
if ($LASTEXITCODE -ne 0 -or -not $dbName) { throw 'DB_DATABASE tidak tersedia di container.' }
$dbHost = docker compose exec -T app printenv DB_HOST
if ($LASTEXITCODE -ne 0 -or -not $dbHost) { throw 'DB_HOST tidak tersedia di container.' }
$dbPort = docker compose exec -T app printenv DB_PORT
if ($LASTEXITCODE -ne 0 -or -not $dbPort) { throw 'DB_PORT tidak tersedia di container.' }

$env:PGPASSWORD = docker compose exec -T app printenv DB_PASSWORD
if ($LASTEXITCODE -ne 0 -or -not $env:PGPASSWORD) { throw 'DB_PASSWORD tidak tersedia di container.' }

try {
    & docker compose exec -T app pg_dump --format=custom --no-owner --no-acl --host="$dbHost" --port="$dbPort" --username="$dbUser" "$dbName" | Set-Content -AsByteStream -Path $backupFile
    if ($LASTEXITCODE -ne 0) { throw 'pg_dump gagal.' }
}
finally {
    Remove-Item Env:\PGPASSWORD -ErrorAction SilentlyContinue
}

Write-Host "Backup database dibuat: $backupFile"
