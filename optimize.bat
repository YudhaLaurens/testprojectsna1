@echo off
echo ============================================
echo OPTIMIZING PROJECT FOR ZIP
echo ============================================
echo.

echo [1/7] Clearing all caches...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear

echo.
echo [2/7] Optimizing autoloader...
composer dump-autoload --optimize --classmap-authoritative

echo.
echo [3/7] Building production assets...
call npm run build
if errorlevel 1 (
    echo [WARNING] Failed to build assets
)

echo.
echo [4/7] Caching configuration...
php artisan config:cache

echo.
echo [5/7] Caching routes...
php artisan route:cache

echo.
echo [6/7] Caching views...
php artisan view:cache

echo.
echo [7/7] Removing unnecessary files...
if exist node_modules (
    echo Removing node_modules...
    rmdir /s /q node_modules
)
if exist vendor (
    echo Removing vendor...
    rmdir /s /q vendor
)
if exist storage\logs\*.log (
    echo Clearing log files...
    del /q storage\logs\*.log
)
if exist .env (
    echo [INFO] .env file will not be included in zip (as expected)
)

echo.
echo ============================================
echo OPTIMIZATION COMPLETED!
echo ============================================
echo.
echo Project is ready to be zipped.
echo After extraction, run setup.bat to install dependencies.
echo.
pause

