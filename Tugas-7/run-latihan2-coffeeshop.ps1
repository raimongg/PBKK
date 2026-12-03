$projectDir = Join-Path $PSScriptRoot "latihan2-coffeeshop"
Set-Location $projectDir
Write-Host "Menjalankan Latihan 2B (Coffee Shop) di http://localhost:8083 ..." -ForegroundColor Cyan
php -d extension=intl -d extension=gd -S localhost:8083 -t public vendor\codeigniter4\framework\system\rewrite.php
