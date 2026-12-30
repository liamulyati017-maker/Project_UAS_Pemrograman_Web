# Cherry Cam: Sistem Data Barang Toko Kamera

Project UAS Pemrograman Web, Universitas Pelita Bangsa.

| Identitas | |
|---|---|
| Nama | _Lia Mulyati_ |
| NIM | _312510167_ |
| Kelas | _I251D_ |
| Video YouTube | _isi link_ |
| Demo online | _isi link jika sudah di-hosting_ |

## Deskripsi

Aplikasi web sederhana untuk mengelola data barang toko kamera. Dibuat dengan PHP (OOP dan modular), MySQL, routing `.htaccess`, dan Tailwind CSS dengan pendekatan mobile first.

## Fitur

- Login dan logout dengan role **admin** dan **user**
- CRUD data barang (tambah, lihat, ubah, hapus)
- Pencarian nama/kode dan filter kategori
- Pagination (5 data per halaman), filter tetap terbawa saat pindah halaman
- Tampilan responsive: kartu di HP, tabel di layar lebar
- Keamanan: `password_hash`, prepared statement, token CSRF, escape output, folder internal diblokir

| Hak akses | Admin | User |
|---|---|---|
| Lihat, cari, filter | Ya | Ya |
| Tambah, ubah, hapus | Ya | Tidak (403) |

## Akun demo

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| User | `user` | `user123` |

## Cara menjalankan (XAMPP)

Butuh PHP 8.1 atau lebih baru.

1. Salin folder `uas-web` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih **Import**, lalu pilih `database/schema.sql`. Import ini menghapus dan membuat ulang tabel `users` dan `products` di database `uas_web`.
4. Jika user atau password MySQL berbeda, ubah `config/config.php`.
5. Buka `http://localhost/uas-web/`.

File CSS sudah jadi, sehingga Node.js hanya diperlukan jika ingin mengubah desain:

```bash
npm install
npx @tailwindcss/cli -i src/input.css -o assets/css/app.css --minify
```

## Struktur direktori

```
uas-web/
├── .htaccess            Rewrite URL dan blokir folder internal
├── index.php            Front controller dan daftar route
├── config/config.php    Koneksi database
├── core/                Router, Database, Model, Controller, Auth, helpers
├── app/
│   ├── controllers/     AuthController, ProductController
│   ├── models/          User, Product
│   └── views/           layout, auth, home, products, errors
├── assets/css/app.css   Hasil build Tailwind
├── src/input.css        Tema warna dan komponen
├── database/schema.sql  Tabel dan data awal
└── docs/                Screenshot, PDF dokumentasi, naskah video
```

## Penjelasan program

**Alur request:** `.htaccess` mengarahkan semua URL ke `index.php`, lalu `Router` mencocokkan URL dengan route dan memanggil method di controller. Controller meminta data ke model, kemudian menampilkan view.

| Route | Method | Fungsi | Akses |
|---|---|---|---|
| `/login` | GET, POST | Form dan proses login | Semua |
| `/logout` | POST | Keluar | Login |
| `/` | GET | Beranda dan ringkasan | Login |
| `/barang` | GET | Daftar, cari, filter, pagination | Login |
| `/barang/tambah` | GET, POST | Tambah barang | Admin |
| `/barang/ubah/{id}` | GET, POST | Ubah barang | Admin |
| `/barang/hapus/{id}` | POST | Hapus barang | Admin |

**Konsep OOP yang dipakai:**

- *Inheritance:* `User` dan `Product` mewarisi `Model`; controller mewarisi `Controller`.
- *Abstraction:* `Model` adalah abstract class berisi method query bersama.
- *Encapsulation:* koneksi PDO disimpan sebagai properti private di `Database`.
- *Autoload:* `spl_autoload_register` memuat class secara otomatis.

**Pencarian dan pagination:** `Product::where()` menyusun kondisi dari kata kunci dan kategori dengan parameter. Controller menghitung total data, lalu mengambil data per halaman memakai `LIMIT` dan `OFFSET`.

## Screenshot

### Login
![Login](docs/screenshots/01-login.png)
![Login gagal](docs/screenshots/02-login-gagal.png)

### Beranda
![Beranda](docs/screenshots/03-beranda-admin.png)

### Data barang, pagination, pencarian, filter
![Data barang](docs/screenshots/04-data-barang.png)
![Pagination](docs/screenshots/05-pagination.png)
![Pencarian](docs/screenshots/06-pencarian.png)
![Filter kategori](docs/screenshots/07-filter-kategori.png)

### Tambah, ubah, hapus
![Validasi](docs/screenshots/08-validasi.png)
![Form tambah](docs/screenshots/09-tambah.png)
![Tambah berhasil](docs/screenshots/10-tambah-berhasil.png)
![Form ubah](docs/screenshots/11-ubah.png)
![Ubah berhasil](docs/screenshots/12-ubah-berhasil.png)
![Hapus berhasil](docs/screenshots/13-hapus-berhasil.png)

### Role user
![Data barang user](docs/screenshots/14-data-barang-user.png)
![Akses ditolak](docs/screenshots/15-akses-ditolak.png)

### Tampilan mobile
<img src="docs/screenshots/16-mobile-login.png" width="250"> <img src="docs/screenshots/17-mobile-beranda.png" width="250"> <img src="docs/screenshots/18-mobile-data.png" width="250">

## Fitur Belanja

- **Keranjang:** user menambah, mengurangi, dan menghapus barang
- **Checkout:** mengisi nama, nomor HP, dan alamat pengiriman
- **Pembayaran:** contoh QR (bukan QRIS asli) yang bisa diunduh, batas waktu 60 menit
- **Status pesanan:** Menunggu Pembayaran, Menunggu Konfirmasi, Diproses, Selesai, atau Dibatalkan
- **Stok:** berkurang saat dipesan, kembali jika pesanan dibatalkan
- **Notifikasi admin:** muncul saat ada pesanan baru, selama halaman admin dibuka

Database tambahan: setelah import `database/schema.sql`, import juga `database/pesanan.sql` (tabel `orders` dan `order_items`).

| Route | Fungsi | Akses |
|---|---|---|
| `/keranjang` | Keranjang belanja | User |
| `/checkout` | Membuat pesanan | User |
| `/pesanan` | Daftar dan detail pesanan | Admin, User |

Demo online: http://cherrycam-lia.great-site.net (admin / admin123, user / user123)

### Screenshot fitur belanja
![Katalog](docs/screenshots/19-katalog-user.png)
![Keranjang](docs/screenshots/20-keranjang.png)
![Checkout](docs/screenshots/21-checkout.png)
![Pembayaran](docs/screenshots/22-pembayaran.png)
![Notifikasi admin](docs/screenshots/23-notifikasi-admin.png)
![Daftar pesanan](docs/screenshots/24-daftar-pesanan.png)
![Pesanan diproses](docs/screenshots/25-pesanan-diproses.png)
## Kesimpulan

Aplikasi Cherry Cam berhasil dibuat menggunakan PHP dengan konsep OOP dan modular, serta routing melalui .htaccess. Sistem login membedakan hak akses admin dan user. Admin dapat menambah, mengubah, dan menghapus data barang, sedangkan user hanya dapat melihat dan mencari data. Fitur CRUD, pencarian, filter kategori, dan pagination berjalan dengan baik, dan tampilannya responsive menggunakan Tailwind CSS dengan pendekatan mobile first.