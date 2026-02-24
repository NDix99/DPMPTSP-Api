# PowerShell script to restart Laravel server

Write-Host "Stopping any running Laravel server..." -ForegroundColor Yellow
Get-Process | Where-Object {$_.CommandLine -like "*php artisan serve*"} | Stop-Process -Force -ErrorAction SilentlyContinue

Write-Host "Clearing Laravel caches..." -ForegroundColor Yellow
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

Write-Host "Starting Laravel server..." -ForegroundColor Green
php artisan serve --host=0.0.0.0 --port=8000

Write-Host "Laravel server started on http://localhost:8000" -ForegroundColor Green
