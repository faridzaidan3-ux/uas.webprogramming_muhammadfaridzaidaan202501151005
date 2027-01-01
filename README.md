# LUXORA ESTATE (UAS Pemrograman Web 1, tema 12: Properti)
Nama:  Muhammad Farid Zaidaan  |  NIM: 202501151005

Repositori: https://github.com/faridzaidan3-ux/uas.webprogramming_muhammadfaridzaidaan202501151005

Aplikasi katalog properti dengan pengajuan survei, panel admin, dan REST API.
Teknologi: PHP 8 native, MySQL/MariaDB (PDO), Bootstrap 5, Bootstrap Icons (CSS), JavaScript murni, Fetch API.

## Fitur
- Pengunjung: beranda, katalog dengan pencarian, filter tipe/lokasi dan halaman, detail properti, pengajuan survei
- Admin: login, dashboard, tambah/ubah/hapus properti beserta foto (JPG, PNG, WEBP, maks 2 MB), kelola status survei
- REST API dengan token untuk operasi admin

## Instalasi di XAMPP
1. Ambil kode ke `htdocs` dengan nama folder **`properti`**:
   ```
   git clone https://github.com/faridzaidan3-ux/uas.webprogramming_muhammadfaridzaidaan202501151005.git properti
   ```
   Jika memakai Download ZIP, ekstrak lalu ubah nama foldernya menjadi `properti`.
2. Start Apache dan MySQL.
3. phpMyAdmin > Impor > `database/properti.sql` (membuat database `luxora`, menghapus tabel lama di dalamnya).
4. Konfigurasi database dan BASE ada di `config/config.php`.
5. Buka http://localhost/properti/ (admin: http://localhost/properti/login.php).

Admin: `admin` / `AdminProperti123!`
Token API: `ptk-7f3a91c4e2b84d60a5` (header `Authorization: Bearer <token>`)

## Uji API
Buka folder `postman/` di Postman (Local mode), koleksi ada di `postman/Luxora/`. Jalankan berurutan pada database yang baru diimpor.

Tanggal pada request survei bersifat tetap (`2027-01-11`, dan `2027-01-10` untuk uji hari Minggu). Setelah tanggal tersebut lewat, ganti dengan tanggal mendatang (hari kerja, dan hari Minggu untuk uji nomor 12).

## ERD
properti (id_properti PK) 1 --- N survei (id_survei PK, id_properti FK, ON DELETE CASCADE; UNIQUE id_properti+email). Tabel admin untuk login.

## Aturan bisnis (fungsi proses_survei, dipakai form dan API)
- Tanggal survei minimal besok: 422
- Tidak boleh hari Minggu: 422
- Satu email satu pengajuan per properti: 409
- Status pengajuan (baru, dikonfirmasi, selesai, batal) diubah oleh admin; pengajuan baru selalu berstatus baru

## Endpoint (di /api/)
| Method | Endpoint | Token | Status |
|---|---|---|---|
| GET | properti.php?q&page&per_page | tidak | 200 |
| GET | properti.php?id= | tidak | 200, 404 |
| POST | properti.php | ya | 201, 401, 403, 415, 400, 422 |
| PUT | properti.php?id= | ya | 200, 404, 422 |
| DELETE | properti.php?id= | ya | 200, 404 |
| POST | survei.php | tidak | 201, 404, 409, 422 |
| GET | survei.php | ya | 200, 401 |
| GET | statistik.php | tidak | 200 |

## Matriks pengujian
Diuji dengan PHP built-in server dan MariaDB di Linux.

| No | Skenario | Harapan | Aktual | Status |
|---|---|---|---|---|
| 1 | GET daftar | 200 | 200 | Lulus |
| 2 | Cari dan filter | 200 | 200 | Lulus |
| 3 | ID tidak ada | 404 | 404 | Lulus |
| 4 | POST tanpa token | 401 | 401 | Lulus |
| 5 | Token salah | 403 | 403 | Lulus |
| 6 | Bukan JSON | 415 | 415 | Lulus |
| 7 | JSON rusak | 400 | 400 | Lulus |
| 8 | Data kosong | 422 | 422 | Lulus |
| 9 | Tambah valid | 201 | 201 | Lulus |
| 10 | Ubah | 200 | 200 | Lulus |
| 11 | Hapus | 200 | 200 | Lulus |
| 12 | Survei valid | 201 | 201 | Lulus |
| 13 | Survei ganda | 409 | 409 | Lulus |
| 14 | Survei hari Minggu | 422 | 422 | Lulus |
| 15 | DELETE survei.php | 405 | 405 | Lulus |
| 16 | GET survei tanpa token | 401 | 401 | Lulus |
| 17 | Form tanpa JavaScript | 200 | 200 | Lulus |
| 18 | CSRF salah | 419 | 419 | Lulus |
| 19 | Admin ubah status survei | Tersimpan | Tersimpan | Lulus |

## Tangkapan layar

### Tampilan utama
![Tampilan utama](bukti/Bukti/Bukti%20-%20Tampilan%20Utama.png)

### Properti
![Properti](bukti/Bukti/Bukti%20-Properti.png)

### Pengajuan survei
![Pengajuan survei](bukti/Bukti/Bukti%20-%20Pengisian%20ajuan%20Survei.png)

### Survei berhasil
![Survei berhasil](bukti/Bukti/Bukti%20-%20Pengisian%20Survei%20Berhasil.png)

### Survei gagal
![Survei gagal](bukti/Bukti/Bukti%20-%20Pengisian%20Survei%20gagal.png)

### Kontak
![Kontak](bukti/Bukti/Bukti%20-%20Kontak.png)

### Login admin
![Login admin](bukti/Bukti/Bukti%20-%20Login%20Admin.png)

### Dashboard admin
![Dashboard admin](bukti/Bukti/Bukti%20-%20Dashboard%20Admin.png)

### Kelola properti
![Kelola properti](bukti/Bukti/Bukti%20-%20Kelola%20Properti%20Admin.png)

### Edit properti
![Edit properti](bukti/Bukti/Bukti%20-%20Edit%20Properti%20Admin.png)

### Daftar survei
![Daftar survei](bukti/Bukti/Bukti%20-%20Daftar%20Survei%20Admin.png)

### Performa Lighthouse
![Performa Lighthouse](bukti/Bukti/Bukti%20-%20Performa%20Situs%20by%20Lighthouse.png)

Bukti pengujian API ada di folder [`bukti/Bukti - Postman/`](bukti/Bukti%20-%20Postman/).

## Keterbatasan
Bootstrap, ikon, dan font memerlukan internet. Ganti foto contoh di `assets/images/` (hero.webp) dengan foto beresolusi tinggi.
