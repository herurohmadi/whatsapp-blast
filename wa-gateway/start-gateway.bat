@echo off
cd /d %~dp0
if not exist .env (
  if not exist .env.example (
    echo File .env.example tidak ditemukan. Tidak dapat membuat .env.
    pause
    exit /b 1
  )
  copy /Y .env.example .env >nul
  if errorlevel 1 (
    echo Gagal menyalin .env.example menjadi .env.
    pause
    exit /b 1
  )
  echo File .env dibuat. Silakan ubah API_KEY di file .env lalu jalankan ulang.
  pause
  exit /b
)
if not exist node_modules (
  echo Install dependency, tunggu beberapa menit...
  call npm install
)
node server.js
pause
