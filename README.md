# Praktikum 13 — Testing, Debugging, Evaluasi Performa dan Usability

## Identitas Praktikum

| Keterangan | Informasi |
|---|---|
| Nama | Mu’ammar Kadafi |
| NIM | 312510192 |
| Program Studi / Semester | Teknik Informatika / 3 |
| Mata Kuliah | Pemrograman Web |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |
| Kelas | I253C |
| Hari / Tanggal | Sabtu, 26 Desember 2026 |
| Pertemuan | 15 (Online) |

## 1. Deskripsi Aplikasi

Praktikum 13 merupakan pengujian dan evaluasi aplikasi web hasil pengembangan praktikum sebelumnya. Pengujian dilakukan untuk memastikan fungsi aplikasi berjalan dengan baik, memeriksa kesalahan sistem, mengukur performa halaman, serta mengevaluasi kemudahan penggunaan aplikasi.

Aplikasi yang diuji adalah **Aplikasi Manajemen Data Artikel** berbasis PHP OOP dan MySQL.

### Fitur yang Diuji

- Login dan autentikasi pengguna.
- Pembatasan akses halaman berdasarkan sesi login.
- Logout dan pengakhiran sesi pengguna.
- Menampilkan data artikel melalui API.
- Menambahkan artikel menggunakan API dengan metode POST.
- Validasi input artikel.
- Proteksi autentikasi dan token CSRF.
- Pembatasan metode HTTP yang diizinkan.

## 2. Lingkungan Pengujian

| Komponen | Keterangan |
|---|---|
| Sistem Operasi | Windows |
| Web Server | Apache (XAMPP) |
| Bahasa Pemrograman | PHP 8.2.12 |
| Database | MySQL |
| Nama Database | latihan1 |
| Browser | Google Chrome |
| Developer Tools | Chrome DevTools |
| Audit Performa | Google Lighthouse |

## 3. Daftar Test Case

Pengujian dilakukan menggunakan 10 test case untuk memastikan fungsi utama, autentikasi, validasi, dan keamanan API berjalan sesuai kebutuhan.

| ID | Skenario Pengujian | Hasil Aktual | Status |
|---|---|---|---|
| TC-01 | Login menggunakan email dan password yang benar. | Administrator berhasil login menggunakan kredensial yang benar. | PASS |
| TC-02 | Login menggunakan password yang salah. | Sistem menolak login dan pengguna tidak dapat masuk ke aplikasi. | PASS |
| TC-03 | Mengakses halaman tambah artikel tanpa login. | Sistem mengarahkan pengguna ke halaman login. | PASS |
| TC-04 | Melakukan logout. | Sistem mengakhiri sesi dan menolak akses ke halaman yang memerlukan autentikasi. | PASS |
| TC-05 | Mengambil data artikel melalui API GET. | API menampilkan data artikel dalam format JSON dengan HTTP 200 OK. | PASS |
| TC-06 | Menambahkan artikel melalui API POST. | Artikel berhasil disimpan dan ditampilkan pada daftar artikel. | PASS |
| TC-07 | Mengirimkan data artikel dengan judul atau isi kosong. | API menolak permintaan dan mengembalikan HTTP 400 Bad Request. | PASS |
| TC-08 | Mengirimkan permintaan POST tanpa autentikasi. | API menolak permintaan dengan HTTP 401 Unauthorized. | PASS |
| TC-09 | Mengirimkan permintaan POST dengan token CSRF tidak valid. | API menolak permintaan dengan HTTP 403 Forbidden. | PASS |
| TC-10 | Mengirimkan permintaan menggunakan metode HTTP PUT. | API menolak permintaan dengan HTTP 405 Method Not Allowed. | PASS |

**Rekapitulasi:** 10 dari 10 test case berhasil dengan persentase keberhasilan 100%.

### Bukti Pengujian

#### Pengujian Autentikasi

| ID | Bukti |
|---|---|
| TC-01 | ![TC-01 Login Valid](screenshots/TC-01_login_valid.png) |
| TC-02 | ![TC-02 Login Invalid](screenshots/TC-02_login_invalid.png) |
| TC-03 | ![TC-03 Akses Tanpa Sesi](screenshots/TC-03_akses_tanpa_sesi.png) |
| TC-04 | ![TC-04 Logout](screenshots/TC-04_logout.png) |

#### Pengujian API

| ID | Bukti |
|---|---|
| TC-05 | ![TC-05 API GET](screenshots/TC-05_api_get.png) |
| TC-06 | ![TC-06 API POST](screenshots/TC-06_api_post.png) |
| TC-07 | ![TC-07 Validasi Input](screenshots/TC-07_validasi_input.png) |
| TC-08 | ![TC-08 API 401](screenshots/TC-08_api_401.png) |
| TC-09 | ![TC-09 API 403](screenshots/TC-09_api_403.png) |
| TC-10 | ![TC-10 API 405](screenshots/TC-10_api_405.png) |

## 4. Debugging dan Pemeriksaan Kesalahan

Pemeriksaan debugging dilakukan melalui tiga bagian, yaitu Browser Console, Network Fetch/XHR, dan PHP Error Log.

| ID | Pemeriksaan | Hasil Aktual | Status |
|---|---|---|---|
| DEBUG-01 | Browser Console | Tidak ditemukan pesan kesalahan JavaScript berwarna merah. | PASS |
| DEBUG-02 | Network Fetch/XHR | Tidak ditemukan permintaan berstatus Failed maupun respons HTTP 4xx/5xx selama pemeriksaan. | PASS |
| DEBUG-03 | PHP Error Log | Tidak ditemukan pesan Fatal Error, Warning, maupun Notice. | PASS |

### Bukti Debugging

**DEBUG-01 — Browser Console**

![Debug Console](screenshots/DEBUG-01_console.png)

**DEBUG-02 — Network Fetch/XHR**

![Debug Network](screenshots/DEBUG-02_ferchxhr.png)

**DEBUG-03 — PHP Error Log**

![Debug PHP Error Log](screenshots/DEBUG-03_error_log.png)

Berdasarkan hasil pemeriksaan, tidak ditemukan kesalahan pada Browser Console, Network, maupun PHP Error Log selama proses pengujian.

## 5. Audit Performa

Audit performa dilakukan menggunakan Google Lighthouse dengan kategori Performance dan konfigurasi perangkat Desktop.

### Hasil Pengujian

| No. | Halaman | Skor Performance |
|---|---|---:|
| 1 | Daftar Artikel | 98/100 |
| 2 | Tambah Artikel | 100/100 |
| | **Rata-rata** | **99/100** |

### Bukti Audit Performa

**Halaman Daftar Artikel — 98/100**

![Audit Daftar Artikel](screenshots/audit_daftar_artikel.png)

**Halaman Tambah Artikel — 100/100**

![Audit Tambah Artikel](screenshots/audit_tambah_artikel.png)

Berdasarkan pengujian Google Lighthouse, halaman Daftar Artikel memperoleh skor 98/100, sedangkan halaman Tambah Artikel memperoleh skor 100/100. Rata-rata skor kedua halaman adalah 99/100. Hasil tersebut menunjukkan bahwa performa pemuatan halaman aplikasi sangat baik.

## 6. Evaluasi Usability

Evaluasi usability dilakukan terhadap tiga responden. Setiap responden diminta mencoba beberapa fitur utama aplikasi, yaitu:

1. Melakukan login ke aplikasi.
2. Membuka halaman Daftar Artikel.
3. Menambahkan artikel baru.
4. Melakukan logout.

### Hasil Evaluasi

| Responden | Hasil Penilaian |
|---|---|
| Responden 1 | Sangat Baik |
| Responden 2 | Sangat Baik |
| Responden 3 | Sangat Baik |

Berdasarkan hasil evaluasi, ketiga responden memberikan penilaian baik. Hal ini menunjukkan bahwa aplikasi cukup mudah digunakan, memiliki navigasi yang jelas, serta fitur yang dapat dipahami oleh pengguna.

## 7. Analisis Hasil Pengujian dan Rekomendasi

Berdasarkan seluruh pengujian, aplikasi telah berjalan sesuai dengan kebutuhan fungsional dan keamanan yang diuji. Seluruh 10 test case berhasil, tidak ditemukan kesalahan pada Browser Console, Network, maupun PHP Error Log. Hasil audit Lighthouse memperoleh rata-rata skor Performance 99/100. Selain itu, evaluasi usability menunjukkan bahwa ketiga responden memberikan penilaian baik.

### Rekomendasi Pengembangan

1. Mempertahankan mekanisme autentikasi dan validasi input.
2. Melakukan pengujian keamanan secara berkala.
3. Mempertahankan dan meningkatkan performa aplikasi.
4. Mengoptimalkan tampilan agar lebih responsif pada berbagai perangkat.
5. Melakukan evaluasi usability secara berkala dengan melibatkan lebih banyak responden.

## 8. Kesimpulan

Praktikum 13 telah dilaksanakan dengan melakukan pengujian fungsional, debugging, audit performa, dan evaluasi usability terhadap Aplikasi Manajemen Data Artikel. Hasil pengujian menunjukkan bahwa seluruh test case berhasil, tidak ditemukan kesalahan pada proses debugging, serta diperoleh rata-rata skor Performance Lighthouse sebesar 99/100. Evaluasi terhadap tiga responden juga menunjukkan hasil penilaian baik. Dengan demikian, aplikasi telah berjalan dengan baik berdasarkan pengujian yang dilakukan.





## Materi Tambahan — Pagination dan Pencarian Data Berbasis AJAX

### 1. Tujuan

Materi tambahan ini bertujuan mengimplementasikan fitur pagination dan pencarian data artikel menggunakan AJAX dengan Fetch API. Fitur ini memungkinkan pengguna menampilkan data secara bertahap dan mencari artikel berdasarkan judul tanpa harus memuat ulang seluruh halaman.

### 2. Struktur File

Beberapa file yang ditambahkan dan diperbarui dalam implementasi ini adalah:

```text
lab10_php_oop/
├── api/
│   └── artikel-list.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── artikel-list.js
├── class/
│   └── Database.php
└── module/
    └── artikel/
        └── index.php
```

### 3. Implementasi

**3.1 Menambahkan Method pada Database.php**

Menambahkan method `getConnection()` pada class Database untuk menyediakan akses koneksi MySQLi yang digunakan oleh endpoint API.

**3.2 Membuat Endpoint API**

Membuat file `api/artikel-list.php` untuk mengambil data artikel dari database. Endpoint menerima parameter pencarian (`q`) dan halaman (`page`), kemudian mengirimkan hasil dalam format JSON.

Implementasi menggunakan prepared statement untuk menangani pencarian dan pagination. Jumlah data dibatasi maksimal 10 artikel per halaman dengan menggunakan SQL `LIMIT` dan `OFFSET`.

**3.3 Membuat JavaScript**

Membuat file `assets/js/artikel-list.js` sebagai implementasi JavaScript untuk mengambil dan menampilkan data artikel menggunakan Fetch API. Implementasi juga menggunakan mekanisme debounce selama 300 milidetik agar pencarian tidak dilakukan pada setiap perubahan karakter secara langsung.

**3.4 Memperbarui Halaman Artikel**

Memperbarui `module/artikel/index.php` dengan menambahkan kolom pencarian, area daftar artikel, informasi halaman, dan tombol pagination. Tampilan artikel tetap menggunakan format card serta mempertahankan tombol tambah artikel.

**3.5 Menambahkan CSS**

Menambahkan pengaturan CSS pada `assets/css/style.css` untuk mengatur tampilan kolom pencarian, informasi pagination, dan tombol navigasi halaman agar sesuai dengan desain aplikasi.

### 4. Fitur yang Diimplementasikan

- Pagination dengan maksimal 10 artikel pada setiap halaman.
- Navigasi halaman berikutnya dan sebelumnya.
- Pencarian artikel berdasarkan judul.
- Pencarian menggunakan AJAX tanpa reload halaman penuh.
- Debounce selama 300 milidetik.
- Informasi jumlah artikel dan halaman aktif.
- Penanganan data kosong dan kegagalan request.
- Penggunaan `textContent` untuk menampilkan data secara aman.
- Pemeriksaan autentikasi pada endpoint API.

### 5. Pengujian Fitur Pagination dan Pencarian AJAX

Pengujian dilakukan untuk memastikan seluruh fitur berjalan sesuai kebutuhan.

**AJ-01 — Halaman Pertama**

Membuka halaman daftar artikel. Maksimal 10 artikel ditampilkan dengan informasi halaman yang benar.

![AJ-01 Halaman Pertama](screenshots/AJ-01_halaman_pertama.png)

**AJ-02 — Halaman Berikutnya**

Klik tombol halaman berikutnya. Data berubah ke halaman selanjutnya tanpa reload penuh.

![AJ-02 Halaman Berikutnya](screenshots/AJ-02_halaman_berikutnya.png)

**AJ-03 — Halaman Sebelumnya**

Klik tombol halaman sebelumnya. Sistem kembali menampilkan data dari halaman sebelumnya.

![AJ-03 Halaman Sebelumnya](screenshots/AJ-03_halaman_sebelumnya.png)

**AJ-04 — Pencarian Cocok**

Memasukkan kata kunci yang terdapat pada judul artikel. Sistem hanya menampilkan artikel yang sesuai dengan kata kunci.

![AJ-04 Pencarian Cocok](screenshots/AJ-04_pencarian_cocok.png)

Dokumentasi tambahan hasil pencarian:

![AJ-04 Pencarian Cocok Tambahan](screenshots/AJ-04_pencarian_cocok_1.png)

**AJ-05 — Pencarian Tidak Cocok**

Memasukkan kata kunci yang tidak tersedia. Sistem menampilkan pesan bahwa data artikel tidak ditemukan.

![AJ-05 Pencarian Tidak Cocok](screenshots/AJ-05_pencarian_tidak_cocok.png)

**AJ-06 — Pencarian Saat di Halaman Akhir**

Melakukan pencarian ketika berada di halaman terakhir. Sistem mengembalikan hasil pencarian mulai dari halaman pertama.

![AJ-06 Pencarian Halaman Akhir](screenshots/AJ-06_pencarian_halaman_akhir.png)

**AJ-07 — Input Kosong**

Menghapus kata kunci pencarian. Sistem menampilkan kembali seluruh artikel beserta pagination.

![AJ-07 Input Kosong](screenshots/AJ-07_input_kosong.png)

**AJ-08 — Request Gagal**

Menguji ketika endpoint tidak dapat diakses. Sistem menampilkan pesan kegagalan dan aplikasi tetap berjalan tanpa crash.

![AJ-08 Request Gagal](screenshots/AJ-08_request_gagal.png)

### 6. Tabel Hasil Pengujian

| ID | Skenario Pengujian | Hasil | Status |
|---|---|---|---|
| AJ-01 | Halaman pertama | Maksimal 10 artikel ditampilkan dengan informasi halaman yang benar. | PASS |
| AJ-02 | Halaman berikutnya | Data berpindah tanpa memuat ulang seluruh halaman. | PASS |
| AJ-03 | Halaman sebelumnya | Data kembali ke halaman sebelumnya. | PASS |
| AJ-04 | Pencarian cocok | Artikel yang sesuai dengan kata kunci ditampilkan. | PASS |
| AJ-05 | Pencarian tidak cocok | Pesan data tidak ditemukan ditampilkan. | PASS |
| AJ-06 | Pencarian saat di halaman akhir | Hasil pencarian dimulai kembali dari halaman pertama. | PASS |
| AJ-07 | Input kosong | Seluruh artikel ditampilkan kembali dengan pagination. | PASS |
| AJ-08 | Request gagal | Pesan kegagalan ditampilkan dan aplikasi tetap berjalan. | PASS |

### 7. Hasil dan Kesimpulan

Berdasarkan implementasi dan pengujian yang telah dilakukan, fitur pagination dan pencarian data berbasis AJAX berhasil diterapkan pada aplikasi manajemen data artikel. Seluruh delapan skenario pengujian, mulai dari navigasi halaman, pencarian artikel, penanganan input kosong, hingga kegagalan request, memperoleh status PASS.

Dengan demikian, fitur tambahan ini berhasil meningkatkan kemudahan dalam mengakses dan mencari data artikel. Pengambilan data dilakukan secara dinamis menggunakan Fetch API tanpa perlu memuat ulang seluruh halaman aplikasi.
