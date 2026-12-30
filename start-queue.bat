@echo off
cd /d %~dp0

where php >nul 2>nul
if %errorlevel%==0 (
    set PHPEXE=php
) else (
    for /d %%D in (C:\laragon\bin\php\php-*) do set PHPEXE=%%D\php.exe
)

if not defined PHPEXE (
    echo PHP tidak ditemukan. Jalankan lewat Terminal Laragon: php artisan queue:work
    pause
    exit /b
)

echo Menggunakan PHP: %PHPEXE%
echo Antrian WA Blast berjalan. Jangan tutup jendela ini selama blast berlangsung.
"%PHPEXE%" artisan queue:work --sleep=3 --tries=1 --timeout=120
pause
