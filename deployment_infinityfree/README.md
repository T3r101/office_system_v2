# Laravel to InfinityFree Deployment Guide

## Beginner-Friendly Step-by-Step

### 1. Prerequisites (Local - in project root)
```bash
composer install --optimize-autoloader --no-dev --no-scripts
# Optional (if no errors):
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
**Status: Already done!**

### 2. Run Deployment Script
Double-click `deploy.bat` (Windows) or run `./deploy.sh` (Linux/Mac). This creates `infinityfree-ready/` folder.

### 3. Update .env
Edit `infinityfree-ready/laravel-core/.env`:
```
APP_NAME=\"Office System\"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://YOURDOMAIN.epizy.com  # Your InfinityFree domain

DB_CONNECTION=mysql
DB_HOST=sqlXXX.epizy.com  # From cPanel
DB_PORT=3306
DB_DATABASE=if0_XXXXXX  # Your DB name
DB_USERNAME=if0_XXXXXX  # Your DB user
DB_PASSWORD=yourpassword

# Generate APP_KEY if empty: php artisan key:generate --show (run locally)
APP_KEY=base64:yourkeyhere==
```

### 4. Export Local DB
- phpMyAdmin (XAMPP): Export `office_system` DB as `database.sql`
- Edit: Set AUTO_INCREMENT correctly, remove dev data if needed.

### 5. Upload to InfinityFree
- Login cPanel > File Manager > public_html/
- Upload **entire** `infinityfree-ready/` contents to public_html/ (htdocs/ becomes public_html/, laravel-core/ stays sibling)
- OR zip `infinityfree-ready/`, upload zip, extract.

**Important Upload Structure:**
```
public_html/
├── index.php (from htdocs/)
├── .htaccess
├── favicon.ico
├── robots.txt
├── images/
├── build/
├── excel.file/
├── storage/  # (link or copy)
└── laravel-core/  # ALL other files: app/, bootstrap/, vendor/, etc.
```

### 6. Setup DB on InfinityFree
- cPanel > MySQL Databases > Create DB/User
- phpMyAdmin > Import `database.sql`

### 7. Permissions (File Manager)
- laravel-core/storage/ : 755 folders, 644 files (recursive)
- laravel-core/bootstrap/cache/ : 755/644
- htdocs/storage/ : 755/644 (if copied)

### 8. Test
- Visit https://YOURDOMAIN.epizy.com
- Login (admin from seeder)

## Common Errors & Fixes
- **500 Internal Server Error**: 
  - Check paths in index.php (vendor/bootstrap to ../laravel-core/)
  - Permissions 644/755
  - .env APP_KEY set
- **404**: .htaccess mod_rewrite enabled (InfinityFree supports)
- **DB Connection Failed**: Wrong SQL creds/host
- **Missing vendor**: Upload full laravel-core/
- **Excel Import Fail**: storage writable
- **Slow Load**: First load compiles views (normal uncached)

## Final Folder Structure
```
infinityfree-ready/
├── htdocs/
│   ├── index.php (modified)
│   ├── .htaccess
│   ├── favicon.ico
│   ├── robots.txt
│   ├── images/
│   ├── build/
│   └── excel.file/
└── laravel-core/
    ├── .env  # EDIT THIS
    ├── vendor/
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── database/
    ├── resources/
    ├── routes/
    ├── storage/
    └── ... (all else)
```

**Ready! Zip `infinityfree-ready/` and upload. No SSH/Composer needed on server.**

*Contact support if mod_rewrite issues.*

