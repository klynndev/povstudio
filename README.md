# POVSTUDIO

POVSTUDIO is a Flutter customer app with a Laravel admin/API in `povstudio_admin`. Both use the same Laragon MySQL database `povstudio`.

## What is included

- Flutter customer app with package browsing, account sign-in, photo-session booking, booking history, and a frame-based camera booth.
- Laravel admin and API in `povstudio_admin`, serving both the admin website and mobile package, account, schedule, and booking endpoints.
- Existing photobooth admin workflows for frames, stickers, and users.

## Admin and API

The `povstudio_admin/.env` is configured for `127.0.0.1:3306`, database `povstudio`, user `root`, and an empty password. Confirm those values match your Laragon setup before changing them. This installation's Laravel dependencies require PHP 8.3; select Laragon PHP 8.3.30 before running Artisan commands.

```powershell
cd C:\MOBILE_SECOUND\povstudio_admin
composer install
php artisan migrate --force
php artisan db:seed --force
php artisan serve --host=0.0.0.0 --port=8000
```

The admin app and mobile app share package and booking data through `/api/v1`. Seed data only adds sample packages when their slugs do not already exist.

Development admin:

- Username: `admin`
- Password: `admin123`
- Dashboard: `http://127.0.0.1:8000/login`

Change the development password before using this app outside local development.

## Flutter app

### Menjalankan tampilan mobile di Chrome

Pastikan MySQL Laragon aktif dan jalankan admin/API di terminal pertama:

```powershell
cd C:\MOBILE_SECOUND\povstudio_admin
php artisan serve --host=0.0.0.0 --port=8000
```

Di terminal kedua, jalankan Flutter Web:

```powershell
cd C:\MOBILE_SECOUND\povstudio_mobile
flutter pub get
flutter run -d chrome
```

Di layar Chrome lebar, aplikasi ditampilkan sebagai panel mobile selebar maksimum 480 px. Untuk simulasi ukuran HP dan membuka kamera di localhost, gunakan **Toggle device toolbar** di Chrome DevTools (`Ctrl+Shift+M`).

### Menjalankan di Android

```powershell
cd C:\MOBILE_SECOUND\povstudio_mobile
flutter pub get
flutter run
```

Android Emulator memakai alamat API `10.0.2.2:8000/api/v1` secara otomatis. Untuk HP fisik, jalankan Flutter dengan `--dart-define=API_BASE_URL=http://IP-KOMPUTER:8000/api/v1`; pastikan HP dan komputer di jaringan yang sama dan port 8000 diizinkan melalui Windows Firewall. Data paket yang disimpan di menu **Paket Sesi Foto** pada admin langsung dibaca oleh aplikasi mobile.

The mobile package catalogue reads active packages from the same database the admin manages under **Paket Sesi Foto**. To use a physical Android phone, set `API_BASE_URL` to the computer's LAN address as described above.
