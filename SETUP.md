# Setup LaPeace versi multi-lab (Laravel + Laragon)

## A. (Disarankan) Simpan versi lama dulu
1. Di File Explorer, salin folder D:\laragon\www\lapeace menjadi D:\laragon\www\lapeace-lama.
2. Buat database baru `lapeace_lama` di phpMyAdmin.
3. Buka .env di folder lapeace-lama, ubah DB_DATABASE=lapeace_lama.
4. Terminal Laragon (satu perintah per baris):
   cd /d D:\laragon\www\lapeace-lama
   php artisan config:clear
   php artisan migrate:fresh --seed
5. Reload Laragon, buka http://lapeace-lama.test

## B. Pasang versi baru di folder lapeace
1. Ekstrak zip ini.
2. Salin 5 folder: app, config, database, resources, routes ke D:\laragon\www\lapeace. Pilih Replace the files in the destination.
3. Cek folder database\migrations. Harus ada (tanpa file ganda):
   0001_01_01_* (3 file bawaan Laravel)
   2026_12_08_000001_create_lab_table.php
   2026_12_08_000002_create_kategori_table.php
   2026_12_09_000001_add_role_to_users_table.php
   2026_12_09_000002_create_alat_table.php
   2026_12_09_000003_create_peminjaman_table.php
   2026_12_09_000004_create_perawatan_table.php
4. (Opsional) Tambah baris di .env: LAPEACE_REGISTRASI=true  (ubah ke false untuk menutup halaman Daftar)
5. Terminal Laragon (satu perintah per baris). SEMUA DATA LAMA DI DATABASE lapeace AKAN HILANG:
   cd /d D:\laragon\www\lapeace
   php artisan config:clear
   php artisan view:clear
   php artisan migrate:fresh --seed
   php artisan db:seed --class=DemoSeeder
6. Muat ulang browser (Ctrl+F5), buka http://lapeace.test

## Akun
Admin : admin@lapeace.test  / admin123
User  : user@lapeace.test   / user123
User 2: user2@lapeace.test  / user123
Akun baru bisa dibuat lewat tombol Daftar di halaman login (peran User).

## Catatan
- DatabaseSeeder membuat akun, 4 lab (TKITI=TK, LSD=SD, LSE=SE, RDBI=RD), dan 8 kategori.
- DemoSeeder (opsional) membuat data contoh alat, peminjaman, perawatan. Jalankan sekali setelah migrate:fresh --seed.
