@echo off
title ManganRek (FOODORDER) - Local MySQL & Web Server
echo ===================================================
echo   MANGANREK (FOODORDER) - Menjalankan MySQL & Web
echo ===================================================

set "MYSQL_BIN=C:\Users\Asus Zenbook\AppData\Local\Programs\MariaDB\bin"
set "MYSQL_DATA=C:\Users\Asus Zenbook\AppData\Local\Programs\MariaDB\data"

tasklist /FI "IMAGENAME eq mariadbd.exe" 2>NUL | find /I /N "mariadbd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo [OK] Server MySQL (MariaDB) sudah berjalan di port 3306.
) else (
    echo [..] Menyalakan Server MySQL (MariaDB) di port 3306...
    start "" /B "%MYSQL_BIN%\mariadbd.exe" --datadir="%MYSQL_DATA%" --port=3306 --console
    timeout /t 3 /nobreak >NUL
)

echo [..] Menjalankan CodeIgniter 4 di http://localhost:8080 ...
cd /d "C:\Users\Asus Zenbook\.gemini\antigravity\scratch\FINAL_PROJECT_WEB_FRAMEWORK\01_SOURCE_CODE\foodorder"
start "" "http://localhost:8080"
php spark serve
