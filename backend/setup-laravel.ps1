# Bootstrap the backend folder as a full Laravel app so "php artisan serve" works.
# Run from project root: .\backend\setup-laravel.ps1

$ErrorActionPreference = "Stop"
$backend = $PSScriptRoot
$parent = Split-Path $backend -Parent
$temp = Join-Path $parent "backend-laravel-temp"

if (Test-Path "$backend\artisan") {
    Write-Host "Backend already has artisan. Run: cd backend && php artisan serve" -ForegroundColor Green
    exit 0
}

Write-Host "Creating full Laravel app in temp folder ..." -ForegroundColor Cyan
Set-Location $parent
& composer create-project laravel/laravel backend-laravel-temp --prefer-dist --no-interaction
if ($LASTEXITCODE -ne 0) { Write-Host "Composer create-project failed. Install Composer and PHP." -ForegroundColor Red; exit 1 }

Write-Host "Installing API stack and Sanctum (Laravel 11) ..." -ForegroundColor Cyan
Set-Location $temp
& php artisan install:api --no-interaction 2>$null
if ($LASTEXITCODE -ne 0) {
    & composer require laravel/sanctum --no-interaction
}

Write-Host "Copying your API code into Laravel app ..." -ForegroundColor Cyan
New-Item -ItemType Directory -Path "$temp\app\Http\Controllers\Api" -Force | Out-Null
Copy-Item "$backend\app\Http\Controllers\Api\*" "$temp\app\Http\Controllers\Api\" -Force
Copy-Item "$backend\app\Models\*" "$temp\app\Models\" -Force
Copy-Item "$backend\database\migrations\*" "$temp\database\migrations\" -Force
Copy-Item "$backend\database\seeders\*" "$temp\database\seeders\" -Force
Copy-Item "$backend\routes\api.php" "$temp\routes\api.php" -Force
Copy-Item "$backend\README.md" "$temp\README.md" -Force -ErrorAction SilentlyContinue
if (Test-Path "$backend\.env.example") { Copy-Item "$backend\.env.example" "$temp\.env.example" -Force }

Write-Host "Moving Laravel app into backend folder ..." -ForegroundColor Cyan
Get-ChildItem $backend -Force | Where-Object { $_.Name -ne "setup-laravel.ps1" } | Remove-Item -Recurse -Force
Get-ChildItem $backend -Force -File | Where-Object { $_.Name -ne "setup-laravel.ps1" } | Remove-Item -Force
Copy-Item "$temp\*" $backend -Recurse -Force
Copy-Item "$temp\.*" $backend -Force -ErrorAction SilentlyContinue
Remove-Item $temp -Recurse -Force
Set-Location $backend

if (-not (Test-Path "$backend\.env")) {
    Copy-Item "$backend\.env.example" "$backend\.env"
    & php artisan key:generate --no-interaction
    Write-Host "Generated .env and APP_KEY." -ForegroundColor Green
}

Write-Host ""
Write-Host "Done. Run these commands:" -ForegroundColor Green
Write-Host "  cd backend" -ForegroundColor White
Write-Host "  php artisan migrate" -ForegroundColor White
Write-Host "  php artisan serve" -ForegroundColor White
Write-Host ""
Write-Host "Then open the React app and sign up / log in." -ForegroundColor Cyan
