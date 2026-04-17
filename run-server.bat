@echo off
REM Start PHP built-in server in the directory where this script resides
cd /d "%~dp0"
php -S 127.0.0.1:8000
pause
