@echo off
title Peminjaman Barang - Server Laravel
color 0B
echo ========================================
echo    STARTING PEMINJAMAN BARANG SERVER
echo ========================================
echo.
echo Project: Peminjaman Barang
echo Port: 8001
echo URL: http://localhost:8001
echo.
echo ========================================
echo.

cd /d "d:\xampp\htdocs\peminjaman-barang"
php artisan serve --port=8001

pause
