# PEMWEBUTS - SISTEM INFORMASI INVENTARIS BARANG

## 1. Deskripsi Project

Sistem Informasi Inventaris Barang merupakan aplikasi berbasis REST API yang dikembangkan menggunakan framework Laravel. Aplikasi ini bertujuan untuk membantu pengelolaan data inventaris barang secara terstruktur, mulai dari pengelolaan barang, kategori barang, hingga pengelolaan gambar barang.

Project ini dibuat sebagai implementasi materi Pemrograman Web dengan menerapkan konsep REST API, autentikasi menggunakan JSON Web Token (JWT), pengelolaan database, serta fitur File Upload dan File Storage menggunakan Laravel.

## 2. Tujuan Project

Tujuan pengembangan aplikasi ini adalah:

1. Membangun REST API untuk pengelolaan data inventaris barang.
2. Menerapkan autentikasi pengguna menggunakan JWT.
3. Mengimplementasikan operasi CRUD (Create, Read, Update, Delete).
4. Mengelola data barang dan kategori barang.
5. Menerapkan fitur upload dan penyimpanan gambar menggunakan Laravel Storage.
6. Menghubungkan aplikasi dengan database MySQL.

## 3. Teknologi yang Digunakan

Teknologi dan tools yang digunakan dalam pengembangan project:

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel 12 | Framework backend |
| MySQL | Database |
| Composer | Dependency manager PHP |
| Postman | Pengujian REST API |
| Git | Version control |
| GitHub | Repository project |

## 4. Fitur Aplikasi

### 4.1 Autentikasi JWT

Aplikasi menggunakan JSON Web Token (JWT) untuk mengelola autentikasi pengguna.

Fitur autentikasi meliputi:
- Register pengguna.
- Login pengguna.
- Logout pengguna.
- Mendapatkan informasi pengguna yang sedang login.
- Proteksi endpoint menggunakan token JWT.

### 4.2 Manajemen Barang

Fitur manajemen barang memungkinkan pengguna mengelola data inventaris barang.

Operasi yang tersedia:
- Menampilkan seluruh data barang.
- Menampilkan detail barang.
- Menambahkan barang baru.
- Memperbarui data barang.
- Menghapus data barang.

### 4.3 Manajemen Kategori

Fitur kategori digunakan untuk mengelompokkan barang berdasarkan kategori tertentu.

Operasi yang tersedia:
- Menampilkan seluruh kategori.
- Menambahkan kategori.
- Memperbarui kategori.
- Menghapus kategori.

### 4.4 File Upload dan File Storage

Aplikasi menyediakan fitur pengunggahan gambar barang menggunakan Laravel Storage.

Fitur yang diterapkan:
- Mengunggah gambar ketika menambahkan barang.
- Memvalidasi file yang diunggah.
- Menyimpan gambar ke dalam storage.
- Menyimpan lokasi file ke database.
- Menghasilkan URL untuk mengakses gambar.
- Mengganti gambar ketika data barang diperbarui.
- Menghapus gambar dari storage ketika data barang dihapus.

## 5. Penerapan Topik File Upload dan File Storage

Penerapan File Upload dan File Storage dilakukan menggunakan fasilitas penyimpanan file yang tersedia pada Laravel.

### 5.1 Migration Database

Pada tabel `barang` ditambahkan kolom `file_path` dengan tipe data string dan bersifat nullable.

Kolom tersebut digunakan untuk menyimpan lokasi file gambar yang diunggah.

Contoh:

```php
$table->string('file_path')->nullable();
```

### 5.2 Validasi File

File gambar divalidasi sebelum disimpan ke dalam storage.

Validasi yang diterapkan meliputi:
- File harus berupa gambar.
- Ukuran file maksimal 10 MB.

### 5.3 Proses Upload File

Proses upload dilakukan menggunakan method `store()` dari Laravel Storage.

Contoh kode:

```php
$filePath = $request->file('file')->store('barang', 'public');
```

Kode tersebut digunakan untuk menyimpan gambar ke dalam direktori `barang` pada disk `public`.

### 5.4 Penyimpanan Lokasi File

Setelah file berhasil diunggah, lokasi penyimpanannya disimpan ke kolom `file_path` pada tabel `barang`.

Contoh lokasi file:

```text
barang/nama-file.png
```

### 5.5 Akses File Menggunakan Storage Link

Agar file dapat diakses melalui browser, Laravel menggunakan symbolic link.

Perintah yang digunakan:

```bash
php artisan storage:link
```

File yang disimpan pada:

```text
storage/app/public/barang
```

dapat diakses melalui:

```text
public/storage/barang
```

URL gambar kemudian dapat dihasilkan menggunakan Laravel Storage.

### 5.6 Update dan Delete File

Ketika gambar barang diperbarui, sistem menghapus gambar lama terlebih dahulu sebelum menyimpan gambar baru.

Ketika data barang dihapus, file gambar yang terkait juga dihapus dari storage agar tidak meninggalkan file yang tidak digunakan.

## 6. Endpoint API

Berikut endpoint utama yang tersedia pada aplikasi.

### 6.1 Autentikasi

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/register` | Registrasi pengguna |
| POST | `/api/login` | Login pengguna |
| POST | `/api/logout` | Logout pengguna |
| GET | `/api/me` | Mendapatkan data pengguna |

### 6.2 Barang

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/barang` | Menampilkan semua barang |
| POST | `/api/barang` | Menambahkan barang |
| GET | `/api/barang/{id}` | Melihat detail barang |
| PUT/PATCH | `/api/barang/{id}` | Memperbarui barang |
| DELETE | `/api/barang/{id}` | Menghapus barang |

### 6.3 Kategori

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/kategori` | Menampilkan semua kategori |
| POST | `/api/kategori` | Menambahkan kategori |
| GET | `/api/kategori/{id}` | Melihat detail kategori |
| PUT/PATCH | `/api/kategori/{id}` | Memperbarui kategori |
| DELETE | `/api/kategori/{id}` | Menghapus kategori |

## 7. Dokumentasi Pengujian API

Pengujian dilakukan menggunakan aplikasi Postman untuk memastikan setiap endpoint dapat berjalan sesuai fungsinya.

### 7.1 Pengujian Register

![Register](docs/screenshots/01-register.png.jpeg)

Gambar 1. Pengujian registrasi pengguna.

### 7.2 Pengujian Login JWT

![Login](docs/screenshots/02-login.png.jpeg)

Gambar 2. Pengujian login dan penerimaan token JWT.

### 7.3 Pengujian Autentikasi Token

![JWT Token](docs/screenshots/03-profile.png.png)

Gambar 3. Pengujian akses endpoint menggunakan Bearer Token.

### 7.4 Pengujian CRUD Barang

![GET Barang](docs/screenshots/04-get-barang.png.jpeg)

Gambar 4. Menampilkan data barang.

![POST Barang](docs/screenshots/05-post-barang.png.jpeg)

Gambar 5. Menambahkan data barang.

![PUT Barang](docs/screenshots/06-update-barang.png.jpeg)

Gambar 6. Memperbarui data barang.

![DELETE Barang](docs/screenshots/07-delete-barang.png.jpeg)

Gambar 7. Menghapus data barang.

### 7.5 Pengujian CRUD Kategori

![GET Kategori](docs/screenshots/08-get-kategori.png.jpeg)

Gambar 8. Menampilkan data kategori.

![POST Kategori](docs/screenshots/09-post-kategori.png.jpeg)

Gambar 9. Menambahkan data kategori.

![PUT Kategori](docs/screenshots/10-put-kategori.png.jpeg)

Gambar 10. Memperbarui data kategori.

![DELETE Kategori](docs/screenshots/11-delete-kategori.png.jpeg)

Gambar 11. Menghapus data kategori.

### 7.6 Pengujian File Upload dan Storage

![Upload Gambar](docs/screenshots/12-upload-gambar.png.jpeg)

Gambar 12. Proses upload gambar barang melalui Postman.

![Response Upload](docs/screenshots/13-response-upload.png.jpeg)

Gambar 13. Response API yang menampilkan lokasi dan URL gambar.

![Tampilan Gambar](docs/screenshots/14-tampilan-gambar.png.jpeg)

Gambar 14. Gambar berhasil diakses melalui browser.

![Update Gambar](docs/screenshots/15-update-gambar.png.jpeg)

Gambar 15. Proses memperbarui gambar barang.

![Delete Gambar](docs/screenshots/16-delete-gambar.png.jpeg)

Gambar 16. Proses menghapus barang beserta file gambarnya.

## 8. Cara Instalasi dan Menjalankan Project

Berikut langkah-langkah untuk menjalankan project secara lokal.

### 8.1 Clone Repository

```bash
git clone https://github.com/Rennovael/PemWebUTS.git
```

### 8.2 Masuk ke Folder Project

```bash
cd PemWebUTS
```

### 8.3 Install Dependency

```bash
composer install
```

### 8.4 Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

### 8.5 Generate Application Key

```bash
php artisan key:generate
```

### 8.6 Konfigurasi Database

Atur konfigurasi database pada file `.env` sesuai database MySQL lokal.

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan database dan seluruh migration awal project sudah tersedia sebelum menjalankan migration.

### 8.7 Jalankan Migration

```bash
php artisan migrate
```

### 8.8 Buat Storage Link

```bash
php artisan storage:link
```

### 8.9 Jalankan Server Laravel

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```text
http://127.0.0.1:8000
```

## 9. Kesimpulan

Berdasarkan pengembangan dan pengujian yang telah dilakukan, aplikasi Sistem Informasi Inventaris Barang berhasil menerapkan konsep REST API menggunakan framework Laravel.

Aplikasi menyediakan fitur autentikasi JWT, pengelolaan data barang, pengelolaan kategori, serta pengelolaan gambar barang menggunakan fitur File Upload dan File Storage.

Penerapan Laravel Storage memungkinkan file gambar disimpan, diakses, diperbarui, dan dihapus secara terstruktur. Dengan demikian, project ini menjadi implementasi materi Pemrograman Web dalam membangun layanan backend yang terintegrasi dengan database dan pengelolaan file.
