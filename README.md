# HaloDek

<<<<<<< HEAD
Aplikasi pelaporan kendala PT Petrokopindo Cipta Selaras. Laravel 10, tanpa npm/Node.

## Kebutuhan

- [Laragon Full](https://laragon.org/download/) (PHP 8.1+, MySQL/MariaDB, Composer)

## Instalasi

=======
Aplikasi pelaporan kendala PT Petrokopindo Cipta Selaras.

## Instalasi

>>>>>>> 6a26c203822ee96694bb4b4a8523fd94848d0fc1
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
<<<<<<< HEAD

## Memasang di IIS (Windows Server)

Butuh: PHP 8.1+ NTS x64 (FastCGI terdaftar di IIS, misal lewat PHP Manager), modul **URL Rewrite**, Composer. File `public/web.config` sudah tersedia.

Jalankan di Git Bash **sebagai Administrator**:

```bash
APPCMD="/c/Windows/System32/inetsrv/appcmd.exe"
export MSYS_NO_PATHCONV=1

# 1. Tampilkan port 2 angka yang masih kosong (sudah mengecualikan port yang dipakai,
#    port situs IIS walau situsnya mati, dan port yang diblokir browser)
used=$( { netstat -ano | grep LISTENING | awk '{print $2}' | sed 's/.*://'; "$APPCMD" list site | grep -oE ':[0-9]+:' | tr -d ':'; } | sort -nu )
blok="11 13 15 17 19 20 21 22 23 25 37 42 43 53 67 68 69 77 79 80 87 88 95"
for p in $(seq 10 99); do echo " $used $blok " | tr '\n' ' ' | grep -qw "$p" || printf '%s ' "$p"; done; echo

# 2. Buat app pool + situs (contoh port 81; pakai salah satu dari daftar di atas)
PORT=81
"$APPCMD" add apppool /name:halodek /managedRuntimeVersion:
"$APPCMD" add site /name:halodek /physicalPath:"D:\halodek\public" /bindings:http/*:$PORT:
"$APPCMD" set app "halodek/" /applicationPool:halodek

# 3. Izin tulis untuk IIS + buka port di firewall
icacls "D:\halodek\storage" /grant "IIS_IUSRS:(OI)(CI)M" /T
icacls "D:\halodek\bootstrap\cache" /grant "IIS_IUSRS:(OI)(CI)M" /T
netsh advfirewall firewall add rule name="halodek $PORT" dir=in action=allow protocol=TCP localport=$PORT
```

Sesuaikan alamat di `.env` kedua aplikasi dengan port yang dipakai (misal `http://IP-SERVER:81`), lalu `php artisan optimize:clear`.

## Mengaktifkan HTTPS

Dibutuhkan agar tombol **Pasang Aplikasi** bisa sekali klik. Tanpa HTTPS aplikasi tetap jalan.

1. Taruh `mkcert.exe` ([unduh](https://github.com/FiloSottile/mkcert/releases)) di `C:\laragon\etc\ssl\`, buka CMD (Administrator) di sana:
   ```
   mkcert -install
   mkcert -cert-file pcs.pem -key-file pcs-key.pem laptop-3rt83m6j 192.168.1.10 localhost 127.0.0.1
   type "%LOCALAPPDATA%\mkcert\rootCA.pem" >> C:\laragon\etc\ssl\cacert.pem
   ```
   Ganti `192.168.1.10` dengan IP server.
2. Laragon → Apache → SSL → **Enabled**. Salin `deploy/laragon-https.conf.example` ke `C:\laragon\etc\apache2\sites-enabled\pcs-https.conf`, lalu Reload Apache.
3. Ubah `APP_URL=https://192.168.1.10:8443` dan `INVENTARIS_URL=https://192.168.1.10:8444`, lalu `php artisan optimize:clear`.
4. Pasang `rootCA.pem` (dari `%LOCALAPPDATA%\mkcert\`) sebagai sertifikat tepercaya di tiap HP/laptop pengguna.

## Bila muncul error 500

1. Cek **Administrasi → Status Sistem**.
2. Lihat log: `grep "\.ERROR" storage/logs/laravel.log | tail -n 3 | cut -c1-400`
3. MySQL mati (`actively refused`): klik **Start All** di Laragon.
4. Tabel rusak (`doesn't exist in engine`): `mysqlcheck -u root halodek`, pulihkan dari backup. Selalu **Stop All** di Laragon sebelum mematikan laptop.
5. Setelah mengubah `.env`: `php artisan optimize:clear`.

## Server sungguhan

`.env`: `APP_ENV=production`, `APP_DEBUG=false`. Jangan commit `.env` dan jangan jalankan data contoh.
=======
>>>>>>> 6a26c203822ee96694bb4b4a8523fd94848d0fc1
