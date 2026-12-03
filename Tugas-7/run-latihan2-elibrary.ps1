$projectDir = Join-Path $PSScriptRoot "latihan2-elibrary"
Set-Location $projectDir
Write-Host "Menjalankan Latihan 2A (E-Library) di http://localhost:8082 ..." -ForegroundColor Cyan
php -d extension=intl -d extension=gd -S localhost:8082 -t public vendor\codeigniter4\framework\system\rewrite.php
