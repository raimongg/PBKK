@echo off
echo Menghentikan Server MySQL / MariaDB lokal...
where mariadb-admin >NUL 2>&1
if %ERRORLEVEL%==0 (
    mariadb-admin -u root shutdown
) else (
    where mysqladmin >NUL 2>&1
    if %ERRORLEVEL%==0 (
        mysqladmin -u root shutdown
    ) else (
        echo Perintah mariadb-admin/mysqladmin tidak ditemukan di PATH. Hentikan MySQL melalui XAMPP/Laragon.
    )
)
echo Selesai.
pause
