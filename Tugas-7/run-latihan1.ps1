$projectDir = Join-Path $PSScriptRoot "latihan1-portal-artikel"
Set-Location $projectDir
Write-Host "Menjalankan Latihan 1 (Portal Artikel) di http://localhost:8081 ..." -ForegroundColor Cyan
php -d extension=intl -d extension=gd -S localhost:8081 -t public vendor\codeigniter4\framework\system\rewrite.php
