@echo off
cd /d "%~dp0"
title TEMBAKU - Laravel Server

set "PHP_BIN=C:\php83\php.exe"
if not exist "%PHP_BIN%" set "PHP_BIN=php"

netstat -ano | findstr ":3306 " | findstr "LISTENING" >nul
if errorlevel 1 (
    if exist "C:\xampp\mysql\bin\mysqld.exe" (
        echo Menyalakan MySQL XAMPP...
        start "MySQL XAMPP" /min cmd /c "cd /d C:\xampp && mysql\bin\mysqld.exe --defaults-file=mysql\bin\my.ini --standalone"
        timeout /t 3 /nobreak >nul
    ) else (
        echo [Peringatan] MySQL belum berjalan di port 3306. Pastikan MySQL di XAMPP sudah dinyalakan.
    )
)

netstat -ano | findstr ":8000 " | findstr "LISTENING" >nul
if not errorlevel 1 (
    echo Server sudah berjalan di http://127.0.0.1:8000
    start http://127.0.0.1:8000
    timeout /t 3 >nul
    exit /b 0
)

echo Menjalankan server TEMBAKU di http://127.0.0.1:8000 ...
echo Tutup jendela ini atau tekan Ctrl+C untuk menghentikan server.
start "" /b cmd /c "timeout /t 2 /nobreak >nul & start http://127.0.0.1:8000"
"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000

if errorlevel 1 (
    echo.
    echo Server berhenti dengan error. Periksa pesan di atas.
    pause
)
