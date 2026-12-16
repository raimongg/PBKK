@echo off
title ManganRek (FOODORDER) - Local Web Server
echo ===================================================
echo   MANGANREK (FOODORDER) - Menjalankan Server Lokal
echo ===================================================
echo Pastikan layanan MySQL / MariaDB (XAMPP / Laragon) sudah aktif di port 3306.
echo.
cd /d "%~dp001_SOURCE_CODE\foodorder"
start "" "http://localhost:8080"
php spark serve
