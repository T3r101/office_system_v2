@echo off
setlocal enabledelayedexpansion

echo Laravel to InfinityFree Deployment Script v1.0
echo =============================================

set PROJECT_ROOT=%CD%
if not exist vendor (
    echo ERROR: Run 'composer install --no-dev --optimize-autoloader' first!
    pause
    exit /b 1
)

if exist infinityfree-ready rmdir /s /q infinityfree-ready
mkdir infinityfree-ready
mkdir infinityfree-ready\laravel-core
mkdir infinityfree-ready\htdocs

echo [1/5] Copying core files to laravel-core...
for /d %%d in (*) do if not "%%d"=="public" if not "%%d"=="infinityfree-ready" if not "%%d"==".git" xcopy "%%d" "infinityfree-ready\laravel-core\%%d\" /s /e /i /y >nul 2>&1
xcopy *.* infinityfree-ready\laravel-core\ /s /exclude:exclude_public.txt >nul 2>&1

echo [2/5] Cleaning laravel-core...
rmdir /s /q infinityfree-ready\laravel-core\public 2>nul
rmdir /s /q infinityfree-ready\laravel-core\.git 2>nul
rmdir /s /q infinityfree-ready\laravel-core\deployment_infinityfree 2>nul
rmdir /s /q infinityfree-ready\laravel-core\tests 2>nul
del infinityfree-ready\laravel-core\*.md /q 2>nul
del infinityfree-ready\laravel-core\composer.lock /q

echo [3/5] Copying htdocs assets...
xcopy public\.htaccess infinityfree-ready\htdocs\ /y >nul
xcopy public\favicon.ico infinityfree-ready\htdocs\ /y >nul
xcopy public\robots.txt infinityfree-ready\htdocs\ /y >nul
xcopy public\images infinityfree-ready\htdocs\images\ /s /e /i /y >nul
xcopy public\excel.file infinityfree-ready\htdocs\excel.file\ /s /e /i /y >nul
xcopy public\build infinityfree-ready\htdocs\build\ /s /e /i /y >nul

echo [4/5] Copying provided files...
copy htdocs\index.php infinityfree-ready\htdocs\index.php /y >nul
copy laravel-core\.env infinityfree-ready\laravel-core\.env /y >nul
copy htdocs\.htaccess infinityfree-ready\htdocs\.htaccess /y >nul

echo [5/5] Creating public/storage link placeholder...
mkdir infinityfree-ready\htdocs\storage 2>nul

echo.
echo SUCCESS! infinityfree-ready/ is ready for upload.
echo 1. Edit infinityfree-ready/laravel-core/.env with InfinityFree details
echo 2. Export DB: phpMyAdmin ^> Export database.sql familiar
echo 3. Upload infinityfree-ready/ to public_html/
echo See README.md for details and fixes.
echo.
start explorer infinityfree-ready
pause

