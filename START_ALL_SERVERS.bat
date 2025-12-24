@echo off
title ALL SERVERS - 3 Modules
color 0E
echo ==========================================================
echo    STARTING ALL 3 MODULE SERVERS
echo ==========================================================
echo.
echo This will start 3 servers in separate windows:
echo   1. Peminjaman Barang  - Port 8001
echo   2. Perbaikan Barang   - Port 8002
echo   3. Pengarsipan Surat  - Port 8003
echo.
echo Press CTRL+C in each window to stop the servers
echo ==========================================================
echo.
pause

start "Peminjaman Barang (Port 8001)" cmd /k "cd /d d:\xampp\htdocs\peminjaman-barang && color 0B && php artisan serve --port=8001"
timeout /t 2 /nobreak >nul

start "Perbaikan Barang (Port 8002)" cmd /k "cd /d d:\xampp\htdocs\perbaikan-barang && color 0C && php artisan serve --port=8002"
timeout /t 2 /nobreak >nul

start "Pengarsipan Surat (Port 8003)" cmd /k "cd /d d:\xampp\htdocs\pengarsipan-surat && color 0D && php artisan serve --port=8003"

echo.
echo ==========================================================
echo All servers started!
echo ==========================================================
echo.
pause
