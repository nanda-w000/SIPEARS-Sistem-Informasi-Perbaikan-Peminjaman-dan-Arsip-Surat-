@echo off
title Perbaikan Barang - Server Laravel
color 0C
echo ========================================
echo    STARTING PERBAIKAN BARANG SERVER
echo ========================================
echo.
echo Project: Perbaikan Barang (Service)
echo Port: 8002
echo URL: http://localhost:8002
echo.
echo ========================================
echo.

cd /d "d:\xampp\htdocs\perbaikan-barang"
php artisan serve --port=8002

pause
