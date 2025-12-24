@echo off
title Pengarsipan Surat - Server Laravel
color 0D
echo ========================================
echo    STARTING PENGARSIPAN SURAT SERVER
echo ========================================
echo.
echo Project: Pengarsipan Surat (Arsip)
echo Port: 8003
echo URL: http://localhost:8003
echo.
echo ========================================
echo.

cd /d "d:\xampp\htdocs\pengarsipan-surat"
php artisan serve --port=8003

pause
