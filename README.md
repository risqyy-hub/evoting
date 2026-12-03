# E-Voting Sekolah

Aplikasi Laravel 12 untuk simulasi pemilihan ketua organisasi sekolah, dengan autentikasi pemilih token/RFID, bilik suara, pengelolaan kandidat dan pemilih, serta hasil yang hanya dapat diakses administrator setelah pemilihan ditutup.

## Kebutuhan
- PHP 8.2+, Composer, Node.js/NPM, MySQL/MariaDB (XAMPP).
- Ekstensi PHP `pdo_mysql`, `fileinfo`, `openssl`, `mbstring` aktif.

## Instalasi Windows / XAMPP
1. Jalankan Apache dan MySQL dari XAMPP, lalu buat database `evoting_db` dengan collation `utf8mb4_unicode_ci` melalui phpMyAdmin. Jangan gunakan migration fresh pada database yang berisi data penting.
2. Dari folder proyek jalankan:
   ```powershell
   composer install
   npm install
   Copy-Item .env.example .env
   ```
3. Atur `.env`:
   ```dotenv
   APP_NAME="E-Voting Sekolah"
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=evoting_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Tailwind CSS dan Chart.js dibangun secara lokal melalui Vite; browser tidak perlu mengambil Tailwind dari CDN.
4. Siapkan aplikasi:
   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```
5. Untuk pengembangan, jalankan terminal pertama `npm run dev`, terminal kedua `php artisan serve`, buka `http://127.0.0.1:8000`.

## Akun demo
- Administrator: **admin** / **SekolahDemo!2026** (segera ganti di lingkungan nyata).
- Pemilih token demo: **DEMO000001** sampai **DEMO000024**.
- Contoh UID RFID: **04A1B2C3**, **04D5E6F7**. Pada halaman pemilih pilih metode RFID dan tempel kartu; keyboard-wedge mengirim UID seperti input keyboard. UID bisa juga diketik manual.
- Seeder memulai pemilihan dalam status **ditutup**, dengan empat kandidat dan 24 pemilih. Admin perlu membuka pemilihan dari dashboard sebelum voting. Tidak ada suara demo yang dibuat oleh seeder.

## Catatan keamanan dan operasional
- Suara disimpan dalam transaksi DB, pemilih dikunci saat pemungutan, dan `votes.voter_id` memiliki UNIQUE serta foreign key. Kandidat/pemilih dengan relasi suara dilindungi dari penghapusan.
- Hasil tidak disajikan ke pemilih dan route quick count memeriksa status pemilihan ditutup. UID RFID tidak ditampilkan di tabel, hanya status registrasi.
- UID RFID sederhana bukan bukti identitas yang tak dapat dipalsukan; sebagian kartu RFID dapat disalin. Untuk pemilihan resmi, gunakan kartu dan prosedur verifikasi yang sesuai.
- Foto dapat diunggah dari Admin → Kandidat (JPG/JPEG/PNG/WebP, maksimal 3 MB) atau diletakkan manual di `public/assets/candidates`. Setelah menyalin foto, pada form Edit isi jalurnya seperti `assets/candidates/alya.jpg`. Tampilan ballot, profil, konfirmasi, serta admin memakai URL foto yang sama. Pastikan `php artisan storage:link` dijalankan untuk foto yang diunggah.

## Tes
```powershell
php artisan test
```

Seeder demo memakai empat kandidat dan 24 pemilih, tanpa menghasilkan vote. Jika ingin melihat portrait pada showcase, unggah foto kandidat dari menu admin; tanpa foto, aplikasi menggunakan ilustrasi fallback lokal.
