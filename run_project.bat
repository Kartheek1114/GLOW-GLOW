@echo off
set PORT=8080
echo.
echo ========================================================
echo   Grow-Glow: Starting Local Development Server
echo ========================================================
echo.
echo   PROJECT: Grow-Glow (Plant Care Companion)
echo   URL:     http://localhost:%PORT%
echo.
echo   - Press Ctrl+C to stop the server
echo   - Keep this window open while using the app
echo.
echo ========================================================
echo.

:: Check if php is installed
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP is not found in your system path!
    echo Please install PHP and add it to your environment variables.
    pause
    exit /b
)

:: Start the browser
start http://localhost:%PORT%/index.php

:: Start the PHP built-in server
php -S localhost:%PORT%
