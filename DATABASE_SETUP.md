# Database Setup Instructions

## Quick Setup (Recommended for XAMPP)

### Option 1: Using phpMyAdmin (Easiest)

1. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

2. **Open phpMyAdmin**
   - Go to: http://localhost/phpmyadmin
   - Or click "Admin" button next to MySQL in XAMPP Control Panel

3. **Create Database**
   - Click "New" in the left sidebar
   - Database name: `finpro`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

4. **Import SQL File**
   - Select the `finpro` database from the left sidebar
   - Click the "Import" tab at the top
   - Click "Choose File" and select: `database/finpro.sql`
   - Click "Go" at the bottom
   - Wait for the import to complete

5. **Verify**
   - You should see all tables in the left sidebar (books, members, loans, etc.)

### Option 2: Using MySQL Command Line

If you have MySQL in your PATH:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS finpro CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
mysql -u root finpro < database/finpro.sql
```

Or using XAMPP's MySQL (if installed at default location):

```bash
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS finpro CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
C:\xampp\mysql\bin\mysql.exe -u root finpro < database/finpro.sql
```

## Verify Configuration

Make sure your `.env` file has:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finpro
DB_USERNAME=root
DB_PASSWORD=
```

## Test Connection

After setup, test the connection:

```bash
php artisan migrate:status
```

Or visit your application in the browser.

