@echo off
echo ============================================
echo LIBRARY MANAGEMENT SYSTEM - SETUP
echo ============================================
echo.

REM Check if PHP is installed
php --version >nul 2>&1
if errorlevel 1 (
    echo [ERROR] PHP is not installed or not in PATH
    echo Please install PHP 8.2 or higher
    pause
    exit /b 1
)

REM Check if Composer is installed
composer --version >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Composer is not installed or not in PATH
    echo Please install Composer from https://getcomposer.org/download/
    pause
    exit /b 1
)

REM Check if Node.js is installed
node --version >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Node.js is not installed or not in PATH
    echo Please install Node.js 18.0 or higher
    pause
    exit /b 1
)

echo [1/6] Installing PHP dependencies...
call composer install --no-dev --optimize-autoloader
if errorlevel 1 (
    echo [ERROR] Failed to install PHP dependencies
    pause
    exit /b 1
)

echo.
echo [2/6] Setting up environment file...
if not exist .env (
    if exist .env.example (
        copy .env.example .env
        echo [INFO] Created .env file from .env.example
    ) else (
        echo [WARNING] .env.example not found. Please create .env manually.
    )
) else (
    echo [INFO] .env file already exists
)

echo.
echo [3/6] Generating application key...
php artisan key:generate --ansi
if errorlevel 1 (
    echo [WARNING] Failed to generate application key
)

echo.
echo [4/6] Installing Node.js dependencies...
call npm install
if errorlevel 1 (
    echo [ERROR] Failed to install Node.js dependencies
    pause
    exit /b 1
)

echo.
echo [5/6] Building assets...
call npm run build
if errorlevel 1 (
    echo [ERROR] Failed to build assets
    pause
    exit /b 1
)

echo.
echo [6/6] Optimizing application...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo.
echo ============================================
echo SETUP COMPLETED!
echo ============================================
echo.
echo IMPORTANT: Please configure your .env file:
echo   1. Set DB_CONNECTION=mysql
echo   2. Set DB_DATABASE=finpro
echo   3. Set DB_USERNAME and DB_PASSWORD
echo   4. Import database/finpro.sql to your MySQL
echo   5. Run: php artisan migrate
echo.
echo Then start the server with:
echo   php artisan serve
echo.
pause

