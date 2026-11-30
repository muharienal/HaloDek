# HaloDek

Aplikasi pelaporan kendala PT Petrokopindo Cipta Selaras. Laravel 10, tanpa npm/Node.

## Kebutuhan

- [Laragon Full](https://laragon.org/download/) (PHP 8.1+, MySQL/MariaDB, Composer)

## Instalasi

1. Salin folder proyek, misalnya ke `D:\halodek`, lalu buka Terminal Laragon di folder itu:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. Buat database kosong `halodek` (HeidiSQL / phpMyAdmin).
3. Sesuaikan `.env` bila perlu (bawaan: user `root` tanpa password):
   ```
   APP_URL=http://IP-SERVER:8081
   DB_DATABASE=halodek
   INVENTARIS_URL=http://IP-SERVER:8082
   INVENTARIS_API_TOKEN=token-acak-minimal-16-karakter   # sama persis dengan di .env Inventaris
   ```
   Buat token: `php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"`
4. Buat tabel dan akun awal:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan di port **8081**:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8081
   ```
   Atau lewat Apache Laragon: `Listen 8081` + VirtualHost `*:8081` dengan `DocumentRoot` ke folder `public`. Izinkan port 8081 di Windows Firewall.

**Login awal:** tab **Admin**, NIK `00001`, password `00001`. Segera ganti password.

## Data contoh (opsional)

Pasang Inventaris dulu, kedua aplikasi harus menyala:

```bash
# di folder Inventaris
php artisan inventaris:data-contoh
# di folder HaloDek
php artisan halodek:data-contoh
```

Semua data dihapus dan diganti data contoh. Password akun contoh = NIK (karyawan cukup NIK).

## Memperbarui

Timpa file proyek (kecuali `.env`), lalu:

```bash
composer install
php artisan migrate
php artisan optimize:clear
```

## WhatsApp (opsional)

Atur di **Administrasi → WhatsApp** (token Fonnte, siapa menerima apa). Tidak perlu mengubah `.env`.
