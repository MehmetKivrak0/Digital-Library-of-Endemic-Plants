@echo off
color 0A
echo ========================================
echo   Digital Library - Public Access
echo ========================================
echo.
echo [1] Checking XAMPP Status...
echo.
echo Please make sure:
echo   - XAMPP Control Panel is open
echo   - Apache is RUNNING (green)
echo   - MySQL is RUNNING (green)
echo.
echo [2] Starting Ngrok...
echo.
echo After ngrok starts, you will see:
echo   "Forwarding https://xxxxx.ngrok-free.app"
echo.
echo THIS IS YOUR PUBLIC URL!
echo Share: https://xxxxx.ngrok-free.app/digital-library/
echo.
echo Press Ctrl+C to stop when event is finished.
echo.
pause
echo.
echo Starting ngrok...
ngrok http 80


