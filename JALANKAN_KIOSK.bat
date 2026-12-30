@echo off
cd /d "%~dp0"
echo ===================================================
echo   Menyalakan Mode Kiosk Janti Park (Fullscreen)
echo   Tekan Alt + F4 di browser jika ingin keluar kiosk
echo ===================================================

start "Janti Park Server" /min "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" -d extension=pdo_sqlite artisan serve --host=127.0.0.1 --port=8000
timeout /t 3 /nobreak >nul

if exist "%ProgramFiles(x86)%\Microsoft\Edge\Application\msedge.exe" (
    start "" "%ProgramFiles(x86)%\Microsoft\Edge\Application\msedge.exe" --kiosk "http://127.0.0.1:8000/kiosk" --edge-kiosk-type=fullscreen --no-first-run
) else if exist "%ProgramFiles%\Google\Chrome\Application\chrome.exe" (
    start "" "%ProgramFiles%\Google\Chrome\Application\chrome.exe" --kiosk "http://127.0.0.1:8000/kiosk" --no-first-run --disable-pinch
) else (
    start "" "http://127.0.0.1:8000/kiosk"
)
