@echo off
cd /d "%~dp0"
echo ===================================================
echo   Janti Park Interactive Facility Directory
echo   Server berjalan di: http://127.0.0.1:8000
echo   Login Admin       : http://127.0.0.1:8000/login
echo   (Jangan tutup jendela ini selama website dibuka)
echo ===================================================
start http://127.0.0.1:8000
"C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" -d extension=pdo_sqlite artisan serve --host=127.0.0.1 --port=8000
pause
