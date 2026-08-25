#!/bin/bash
# ============================================================
# SIMPROKER — Script Perbaikan Database
# Jalankan dari root folder simproker:
#   bash fix-database.sh
# ============================================================

set -e

echo ""
echo "=== SIMPROKER Database Fix ==="
echo ""

# 1. Jalankan migrasi terbaru (tambah kolom yang hilang + tabel notifications)
echo "[1/3] Menjalankan migrasi..."
php artisan migrate --force

echo ""
echo "[2/3] Menghapus cache & config..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# 3. Re-seed roles dan users
echo ""
echo "[3/3] Menyemai ulang roles & users..."
php artisan db:seed --class=RolesAndPermissionsSeeder --force
php artisan db:seed --class=MasterDataSeeder --force
php artisan db:seed --class=UserSeeder --force

echo ""
echo "=== Selesai! ==="
echo "Login dengan:"
echo "  admin / password (Super Admin)"
echo "  supervisor / password (Admin/Supervisor)"
echo "  budi / password (PIC)"
echo "  viewer / password (Viewer/Management)"
echo ""
