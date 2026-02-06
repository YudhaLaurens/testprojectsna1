#!/bin/bash

echo "============================================"
echo "LIBRARY MANAGEMENT SYSTEM - SETUP"
echo "============================================"
echo ""

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "[ERROR] PHP is not installed or not in PATH"
    echo "Please install PHP 8.2 or higher"
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "[ERROR] Composer is not installed or not in PATH"
    echo "Please install Composer from https://getcomposer.org/download/"
    exit 1
fi

# Check if Node.js is installed
if ! command -v node &> /dev/null; then
    echo "[ERROR] Node.js is not installed or not in PATH"
    echo "Please install Node.js 18.0 or higher"
    exit 1
fi

echo "[1/6] Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader
if [ $? -ne 0 ]; then
    echo "[ERROR] Failed to install PHP dependencies"
    exit 1
fi

echo ""
echo "[2/6] Setting up environment file..."
if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        cp .env.example .env
        echo "[INFO] Created .env file from .env.example"
    else
        echo "[WARNING] .env.example not found. Please create .env manually."
    fi
else
    echo "[INFO] .env file already exists"
fi

echo ""
echo "[3/6] Generating application key..."
php artisan key:generate --ansi
if [ $? -ne 0 ]; then
    echo "[WARNING] Failed to generate application key"
fi

echo ""
echo "[4/6] Installing Node.js dependencies..."
npm install
if [ $? -ne 0 ]; then
    echo "[ERROR] Failed to install Node.js dependencies"
    exit 1
fi

echo ""
echo "[5/6] Building assets..."
npm run build
if [ $? -ne 0 ]; then
    echo "[ERROR] Failed to build assets"
    exit 1
fi

echo ""
echo "[6/6] Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "============================================"
echo "SETUP COMPLETED!"
echo "============================================"
echo ""
echo "IMPORTANT: Please configure your .env file:"
echo "  1. Set DB_CONNECTION=mysql"
echo "  2. Set DB_DATABASE=finpro"
echo "  3. Set DB_USERNAME and DB_PASSWORD"
echo "  4. Import database/finpro.sql to your MySQL"
echo "  5. Run: php artisan migrate"
echo ""
echo "Then start the server with:"
echo "  php artisan serve"
echo ""

