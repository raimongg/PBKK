@echo off
title ManganRek (FOODORDER) - Local MySQL & Web Server
echo ===================================================
echo   MANGANREK (FOODORDER) - Menjalankan MySQL ^& Web
echo ===================================================

set "PHP_DIR=C:\Users\Asus Zenbook\AppData\Local\Programs\PHP"
set "PHP_EXE=%PHP_DIR%\php.exe"
set "MYSQL_BIN=C:\Users\Asus Zenbook\AppData\Local\Programs\MariaDB\bin"
set "MYSQL_DATA=C:\Users\Asus Zenbook\AppData\Local\Programs\MariaDB\data"
set "APP_DIR=C:\Users\Asus Zenbook\.gemini\antigravity\scratch\FINAL_PROJECT_WEB_FRAMEWORK\01_SOURCE_CODE\foodorder"
set "PATH=%PHP_DIR%;%MYSQL_BIN%;%PATH%"

if not exist "%PHP_EXE%" (
    echo [ERROR] php.exe tidak ditemukan di "%PHP_EXE%"
    pause
    exit /b 1
)

tasklist /FI "IMAGENAME eq mariadbd.exe" 2>NUL | find /I /N "mariadbd.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo [OK] Server MySQL (MariaDB) sudah berjalan di port 3306.
) else (
    echo [..] Menyalakan Server MySQL (MariaDB) di port 3306...
    start "ManganRek MySQL" /MIN "%MYSQL_BIN%\mariadbd.exe" --datadir="%MYSQL_DATA%" --port=3306
    timeout /t 3 /nobreak >NUL
)

echo [..] Menjalankan CodeIgniter 4 di http://localhost:8080 ...
cd /d "%APP_DIR%"
start "" /B cmd /c "timeout /t 2 /nobreak >NUL & start http://localhost:8080"
"%PHP_EXE%" spark serve --host localhost --port 8080
echo.
echo [INFO] Server berhenti. Tekan tombol apa saja untuk menutup jendela ini.
pause
