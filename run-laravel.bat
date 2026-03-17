@echo off
echo ========================================
echo   Sistem Kasir Warung Bu Sri - Laravel
echo ========================================
echo.

REM Cek versi PHP
echo [1/5] Checking PHP version...
php -v
echo.

REM Cek apakah PHP 8.2+
php -r "if (version_compare(PHP_VERSION, '8.2.0', '<')) { echo 'ERROR: PHP 8.2+ required! Current: ' . PHP_VERSION . PHP_EOL; exit(1); }"
if %errorlevel% neq 0 (
    echo.
    echo ========================================
    echo   ERROR: PHP 8.2+ required!
    echo   Current version tidak memenuhi syarat.
    echo.
    echo   Solusi:
    echo   1. Restart terminal/command prompt
    echo   2. Pastikan XAMPP terbaru terinstall
    echo   3. Update PATH environment variable
    echo ========================================
    pause
    exit /b 1
)

echo [2/5] Installing dependencies...
cd /d "%~dp0"
if not exist vendor (
    composer install
    if %errorlevel% neq 0 (
        echo ERROR: Composer install failed!
        pause
        exit /b 1
    )
) else (
    echo Dependencies sudah terinstall.
)

echo.
echo [3/5] Checking .env file...
if not exist .env (
    echo .env tidak ditemukan, membuat dari .env.example...
    copy .env.example .env >nul
    php artisan key:generate
)

echo.
echo [4/5] Running migrations...
php artisan migrate --force

echo.
echo [5/5] Starting Laravel server...
echo.
echo ========================================
echo   Server akan berjalan di:
echo   http://localhost:8000
echo.
echo   Tekan Ctrl+C untuk stop server
echo ========================================
echo.

php artisan serve

pause

