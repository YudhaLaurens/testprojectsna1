#!/bin/bash

echo "============================================"
echo "OPTIMIZING PROJECT FOR ZIP"
echo "============================================"
echo ""

echo "[1/7] Clearing all caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear

echo ""
echo "[2/7] Optimizing autoloader..."
composer dump-autoload --optimize --classmap-authoritative

echo ""
echo "[3/7] Building production assets..."
npm run build
if [ $? -ne 0 ]; then
    echo "[WARNING] Failed to build assets"
fi

echo ""
echo "[4/7] Caching configuration..."
php artisan config:cache

echo ""
echo "[5/7] Caching routes..."
php artisan route:cache

echo ""
echo "[6/7] Caching views..."
php artisan view:cache

echo ""
echo "[7/7] Removing unnecessary files..."
if [ -d "node_modules" ]; then
    echo "Removing node_modules..."
    rm -rf node_modules
fi
if [ -d "vendor" ]; then
    echo "Removing vendor..."
    rm -rf vendor
fi
if [ -f "storage/logs/*.log" ]; then
    echo "Clearing log files..."
    rm -f storage/logs/*.log
fi
if [ -f ".env" ]; then
    echo "[INFO] .env file will not be included in zip (as expected)"
fi

echo ""
echo "============================================"
echo "OPTIMIZATION COMPLETED!"
echo "============================================"
echo ""
echo "Project is ready to be zipped."
echo "After extraction, run setup.sh to install dependencies."
echo ""

