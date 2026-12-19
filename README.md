# Cara Instalasi

## Kebutuhan

- PHP 8.4.1 atau lebih baru
- Composer
- MySQL / MariaDB
- Koneksi internet (CSS dan JS dimuat dari CDN). Node.js / npm tidak diperlukan.

## Langkah

1. Clone repository

   ```bash
   git clone https://github.com/sabitkerenuy/ProjectPBD.git
   cd ProjectPBD
   ```

2. Install dependency

   ```bash
   composer install
   ```

3. Buat file `.env` dan app key

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Windows CMD, ganti perintah pertama dengan `copy .env.example .env`.

4. Import database

   ```bash
   mysql -u root -p < database.sql
   ```

   Perintah ini membuat database `projectPBD` beserta tabel, function, procedure, dan data awalnya. Jika memakai phpMyAdmin, buka tab **Import** lalu pilih file `database.sql`.

5. Atur koneksi database di file `.env`

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=projectPBD
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   ```

   Hapus tanda `#` di depan baris `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`, lalu isi sesuai pengaturan MySQL kamu.

6. Hash password akun bawaan lewat tinker

   > **Catatan:** setiap kali menjalankan aplikasi dengan database yang baru di-import (termasuk import ulang `database.sql`), jalankan tinker ini **terlebih dahulu**. Password akun di `database.sql` masih berupa teks biasa, sedangkan aplikasi memeriksa password sebagai hash. Langkah ini cukup sekali per import dan aman kalau tidak sengaja diulang, karena password yang sudah di-hash tidak akan di-hash dua kali.

   ```bash
   php artisan tinker
   ```

   Lalu tempel perintah ini di dalam tinker:

   ```php
   foreach (DB::select('SELECT iduser, password FROM `user` WHERE password NOT LIKE ?', ['$2y$%']) as $u) { DB::update('UPDATE `user` SET password = ? WHERE iduser = ?', [Hash::make($u->password), $u->iduser]); }
   ```

   Cek hasilnya. Kolom `awal` di semua baris harus diawali `$2y$`:

   ```php
   DB::select('SELECT username, LEFT(password, 7) AS awal FROM `user`');
   ```

   Ketik `exit` untuk keluar dari tinker.

7. Jalankan aplikasi

   ```bash
   php artisan serve
   ```

   Buka http://127.0.0.1:8000

8. Login memakai akun yang ada di tabel `user` pada `database.sql`, atau buat akun baru lewat http://127.0.0.1:8000/register.
