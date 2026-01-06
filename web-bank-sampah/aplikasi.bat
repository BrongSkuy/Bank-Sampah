@echo off
setlocal
where php >nul 2>&1
if errorlevel 1 (
  echo PHP tidak ditemukan di PATH.
  echo Silakan install PHP untuk Windows: https://windows.php.net/download
  echo Setelah install, pastikan "php.exe" ada di PATH.
  pause
  exit /b 1
)
cd /d "%~dp0"
echo Menjalankan server pada http://127.0.0.1:8000 (folder public)
start "PHP Server" php -S 127.0.0.1:8000 -t "%~dp0public"
timeout /t 1 >nul
start "" http://127.0.0.1:8000
echo Untuk menghentikan server, tutup jendela "PHP Server" yang terbuka.
pause
endlocal
