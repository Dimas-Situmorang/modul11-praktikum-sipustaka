# SiPustaka REST API — Modul 11 Praktikum

API Laravel 13 untuk katalog buku kampus dan peminjaman. Autentikasi memakai token Laravel Sanctum.

## Menjalankan

1. Ikuti [SETUP.md](SETUP.md), buat database `db_sipustaka`, lalu jalankan `composer install` dan `php artisan migrate --seed`.
2. Jalankan `php artisan serve --host=0.0.0.0 --port=8000`.
3. Impor [Postman Collection](postman/Collection-Modul11.json) dan atur variabel `base_url`.

Akun demo setelah seeding: `demo@perpustakaan.test` / `praktikum123`.

Endpoint baca buku terbuka; tulis buku dan peminjaman memerlukan token. Sampul disimpan pada disk lokal privat dan dibaca lewat endpoint API.
