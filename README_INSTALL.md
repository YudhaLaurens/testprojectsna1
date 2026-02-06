# Library Management System - Installation Guide

## 📋 Requirements

Before installing, make sure you have:

- **PHP** >= 8.2 with extensions: BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PCRE, PDO, Tokenizer, XML
- **Composer** >= 2.0 ([Download](https://getcomposer.org/download/))
- **Node.js** >= 18.0 and **NPM** >= 9.0 ([Download](https://nodejs.org/))
- **MySQL** >= 5.7 or **MariaDB** >= 10.3
- **Web Server** (Apache/Nginx) - Optional for production

## 🚀 Quick Installation

### Windows:
```bash
setup.bat
```

### Linux/Mac:
```bash
chmod +x setup.sh
./setup.sh
```

## 📝 Manual Installation

If the setup script doesn't work, follow these steps:

### 1. Install PHP Dependencies
```bash
composer install --no-dev --optimize-autoloader
```

### 2. Setup Environment File
```bash
# Copy .env.example to .env
copy .env.example .env    # Windows
cp .env.example .env      # Linux/Mac

# Generate application key
php artisan key:generate
```

### 3. Configure Database
Edit `.env` file and set:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finpro
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Import Database
1. Create MySQL database named `finpro`
2. Import `database/finpro.sql` to your MySQL database

### 5. Install Node.js Dependencies
```bash
npm install
```

### 6. Build Assets
```bash
npm run build
```

### 7. Run Migrations
```bash
php artisan migrate
```

### 8. Start Development Server
```bash
php artisan serve
```

Access the application at: `http://localhost:8000`

## 🔧 Optimization (Before Zipping)

If you want to optimize the project before zipping:

### Windows:
```bash
optimize.bat
```

### Linux/Mac:
```bash
chmod +x optimize.sh
./optimize.sh
```

This will:
- Clear all caches
- Optimize autoloader
- Build production assets
- Remove `node_modules` and `vendor` folders (will be reinstalled on setup)

## 📦 After Extraction

After extracting the zip file:

1. Run the setup script (`setup.bat` or `setup.sh`)
2. Configure `.env` file with your database credentials
3. Import `database/finpro.sql` to MySQL
4. Run `php artisan migrate`
5. Start server with `php artisan serve`

## 🗂️ Project Structure

```
perpus/
├── app/                    # Application code
├── bootstrap/              # Bootstrap files
├── config/                 # Configuration files
├── database/               # Database migrations & SQL
│   └── finpro.sql         # Main database schema
├── public/                 # Public assets
├── resources/              # Views, CSS, JS
├── routes/                  # Route definitions
├── storage/                 # Storage files
├── setup.bat               # Windows setup script
├── setup.sh                # Linux/Mac setup script
├── optimize.bat            # Windows optimization script
├── optimize.sh             # Linux/Mac optimization script
├── requirements.txt        # Requirements documentation
└── README_INSTALL.md       # This file
```

## ⚠️ Important Notes

1. **Never commit `.env` file** - It contains sensitive information
2. **Database**: Make sure MySQL is running before importing `finpro.sql`
3. **Permissions**: On Linux/Mac, ensure `storage/` and `bootstrap/cache/` are writable
4. **Assets**: After setup, assets are built in `public/build/`

## 🐛 Troubleshooting

### Composer install fails
- Check PHP version: `php -v` (should be >= 8.2)
- Check Composer: `composer --version`

### NPM install fails
- Check Node.js version: `node -v` (should be >= 18.0)
- Clear npm cache: `npm cache clean --force`

### Database connection error
- Verify MySQL is running
- Check `.env` database credentials
- Ensure database `finpro` exists

### Assets not loading
- Run `npm run build` again
- Clear browser cache
- Check `public/build/` folder exists

## 📞 Support

For issues or questions, check:
- Laravel Documentation: https://laravel.com/docs
- Tailwind CSS: https://tailwindcss.com/docs
- Alpine.js: https://alpinejs.dev/

---

**Happy Coding! 🎉**

