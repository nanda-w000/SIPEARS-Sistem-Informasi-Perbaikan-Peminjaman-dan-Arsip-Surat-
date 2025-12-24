@echo off
title 3Website - Server Laravel
color 0A
echo ========================================
echo    STARTING 3WEBSITE SERVER
echo ========================================
echo.
echo Project: 3Website (All Modules)
echo Port: 8000
echo URL: http://localhost:8000
echo.
echo ========================================
echo.

cd /d "d:\xampp\htdocs\3Website"
php artisan serve

pause
