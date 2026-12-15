param(
    [Parameter(Mandatory = $false)]
    [int]$Port = 8000,

    [switch]$FreshDb
)

$ErrorActionPreference = 'Stop'

$php = Get-Command php -ErrorAction SilentlyContinue | Select-Object -ExpandProperty Source
if (-not $php -and (Test-Path 'C:\xampp\php\php.exe')) {
    $php = 'C:\xampp\php\php.exe'
}
if (-not $php) {
    Write-Error "PHP tidak ditemukan. Pastikan PHP atau XAMPP terinstal di C:\xampp\php\php.exe."
    exit 1
}

Push-Location $PSScriptRoot
try {
    if (-not (Test-Path '.env')) {
        Copy-Item '.env.example' '.env'
        & $php -d extension=intl -d extension=sqlite3 artisan key:generate
    }

    $dbFile = Join-Path $PSScriptRoot 'database\database.sqlite'
    if ($FreshDb -and (Test-Path $dbFile)) {
        Remove-Item $dbFile -Force
    }
    if (-not (Test-Path $dbFile)) {
        New-Item -ItemType File -Path $dbFile -Force | Out-Null
        Write-Host "Menyiapkan database SQLite (migrasi + seeder)..." -ForegroundColor Cyan
        & $php -d extension=intl -d extension=sqlite3 artisan migrate --force
        & $php -d extension=intl -d extension=sqlite3 artisan db:seed --force
    }

    Write-Host "Menjalankan PBKK Laravel di http://127.0.0.1:$Port ..." -ForegroundColor Green
    & $php -d extension=intl -d extension=sqlite3 -d extension=gd -S "127.0.0.1:$Port" -t public server.php
} finally {
    Pop-Location
}
