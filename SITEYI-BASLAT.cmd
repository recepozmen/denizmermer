@echo off
setlocal
cd /d "%~dp0"
title Dortyol Mermer - Yerel Sunucu
set "PORT=8000"
if "%~1"=="8001" set "PORT=8001"
set "PHP_EXE=php.exe"
where php.exe >nul 2>nul
if errorlevel 1 set "PHP_EXE=C:\Users\User\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.4_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe"
echo.
echo DORTYOL MERMER - YEREL SUNUCU
echo Proje: %CD%
echo.
"%PHP_EXE%" --version
if errorlevel 1 goto error
if not exist "artisan" goto error
if not exist "vendor\autoload.php" goto error
echo.
echo Site: http://127.0.0.1:%PORT%/
echo Admin: http://127.0.0.1:%PORT%/admin/dashboard
echo Bu pencereyi kapatmayin. Durdurmak icin Ctrl+C.
echo.
"%PHP_EXE%" -d max_execution_time=180 artisan serve --host=127.0.0.1 --port=%PORT% --tries=1
echo.
echo Sunucu durdu. Yukaridaki hata mesajini kontrol edin.
pause
exit /b
:error
echo PHP veya Laravel baslatma dosyalari bulunamadi.
pause
exit /b 1