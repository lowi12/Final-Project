# Start the Laravel API backend (migrate + serve).
# Run from project root: .\backend\run.ps1
# Or from backend folder: .\run.ps1

$ErrorActionPreference = "Stop"
$backendDir = if ($PSScriptRoot) { $PSScriptRoot } else { "backend" }
$laravelDir = Join-Path $backendDir "backend"

if (-not (Test-Path (Join-Path $laravelDir "artisan"))) {
    Write-Host "Laravel app not found at $laravelDir. Run: .\backend\setup-laravel.ps1" -ForegroundColor Red
    exit 1
}

Set-Location $laravelDir

# Ensure .env exists
if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-Host "Created .env from .env.example" -ForegroundColor Cyan
    php artisan key:generate --no-interaction
}

# SQLite: ensure database file exists (default in .env.example)
$dbPath = "database\database.sqlite"
if (-not (Test-Path $dbPath)) {
    $null = New-Item -ItemType File -Path $dbPath -Force
    Write-Host "Created $dbPath" -ForegroundColor Cyan
}

Write-Host "Running migrations..." -ForegroundColor Cyan
php artisan migrate --force
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Write-Host ""
Write-Host "Starting API server at http://localhost:8000" -ForegroundColor Green
Write-Host "Keep this window open. In another terminal run: npm run dev" -ForegroundColor Yellow
Write-Host ""
php artisan serve
