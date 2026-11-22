# Kedai Kopi Senja

Sistem informasi operasional **Kedai Kopi Senja** terdiri dari website desktop untuk Kasir dan Manajer serta aplikasi Android (APK) untuk Pelanggan. Ketiganya menggunakan backend Laravel dan database MySQL yang sama. Aplikasi Android dibuat dengan Flutter dan berkomunikasi dengan backend melalui REST API, bukan WebView.

---

## 1. Ringkasan

Kedai Kopi Senja membutuhkan sistem untuk menggantikan pencatatan pesanan dan stok secara manual. Kasir menggunakan website untuk membuat serta memproses pesanan, Manajer menggunakan website untuk mengelola menu, resep, bahan, persediaan, harga bahan, dan laporan, sedangkan Pelanggan menggunakan APK untuk melihat katalog, memesan, serta memantau pesanan miliknya. Sistem menghitung kebutuhan bahan dari resep untuk seluruh item dalam satu pesanan, memeriksa kecukupan stok sebelum pesanan disimpan, mengurangi stok ketika pesanan berhasil dibuat, dan mengembalikan pemakaian bahan apabila pesanan berstatus **Baru** dibatalkan oleh Kasir. Sistem juga menghitung HPP dan margin menu, menyimpan snapshot harga pada transaksi, serta menggunakan harga Supplier terakhir yang tersimpan apabila layanan Supplier tidak dapat digunakan.

**Pengguna dan tanggung jawabnya:**

- **Kasir — website desktop:** membuat pesanan, melihat daftar menu tanpa informasi resep/HPP/margin, mengubah status pesanan sesuai urutan, membatalkan pesanan yang masih berstatus Baru, dan mereset password Pelanggan.
- **Manajer — website desktop:** mengelola kategori/menu, resep, bahan, batas minimum, stok masuk, sinkronisasi harga Supplier, dan laporan. Manajer tidak membuat pesanan dan tidak mengubah atau membatalkan pesanan.
- **Pelanggan — APK Android:** mendaftar dengan nomor HP, login, melihat katalog, mencari dan memfilter menu, membuat pesanan dengan memilih meja dan metode pembayaran, melihat status serta struk pesanan sendiri, mengganti password, dan logout.

## 2. Teknologi

| Bagian | Teknologi | Penggunaan |
|---|---|---|
| Bahasa backend | PHP | Logika aplikasi server |
| Backend dan website | Laravel 13.42.0, Blade | Routing, autentikasi, validasi, aturan bisnis, halaman website, dan REST API |
| Tampilan website | HTML, CSS, JavaScript, Vite | Antarmuka desktop Kasir dan Manajer |
| Database | MySQL | Penyimpanan akun, kategori, menu, bahan, resep, stok, dan transaksi |
| Aplikasi Android | Flutter 3.50.1 dan Dart 3.14.0 | APK native untuk Pelanggan, bukan WebView |
| Autentikasi API | Laravel Sanctum | Token autentikasi Pelanggan pada REST API |
| Komunikasi aplikasi | REST API dan JSON | Pertukaran data antara APK dan backend Laravel |
| Lingkungan pengembangan | Windows, Laragon, Android SDK, Visual Studio Code | Menjalankan server, database, website, dan aplikasi Android |
| Diagram | Visual Paradigm, draw.io, PlantUML | Dokumentasi ERD dan Class Diagram |

Laravel digunakan agar website, aturan bisnis, pengelolaan database, dan API berada dalam satu backend. Flutter digunakan untuk membangun aplikasi Android mandiri. MySQL digunakan sebagai database relasional dengan primary key dan foreign key.

## 3. Cara menjalankan server

Petunjuk berikut menggunakan Windows dan Laragon.

### 3.1. Persiapan perangkat

Siapkan PHP yang sesuai dengan dependensi proyek, Composer, MySQL/MariaDB melalui Laragon, Node.js dan NPM. Flutter SDK serta Android SDK diperlukan apabila ingin menjalankan atau membangun APK dari source code.

### 3.2. Mengambil source code

Jalankan PowerShell:

```powershell
git clone https://github.com/azkatsuraya04-dot/UKK-CAFE.git UKK_CAFE_AZKA
cd UKK_CAFE_AZKA
composer install
npm install
```

Jika repositori masih privat, pastikan akun GitHub yang digunakan memiliki akses.

### 3.3. Menyiapkan konfigurasi Laravel

Salin file konfigurasi contoh menjadi `.env`, kemudian buat application key:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Buat database MySQL bernama `ukk_cafe_azka` melalui Laragon atau phpMyAdmin. Sesuaikan bagian database pada `.env` dengan konfigurasi MySQL di komputer yang digunakan. Contoh untuk instalasi Laragon lokal dengan konfigurasi default:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ukk_cafe_azka
DB_USERNAME=root
DB_PASSWORD=
```

Nama pengguna dan password MySQL dapat berbeda pada komputer lain. Sesuaikan dengan konfigurasi lokal. File `.env` berisi konfigurasi lokal dan rahasia, sehingga **tidak boleh diunggah ke GitHub**.

### 3.4. Migrasi dan seeder akun/kategori

Pastikan Laragon/MySQL sudah berjalan, kemudian jalankan:

```powershell
php artisan migrate --seed
```

Perintah tersebut menjalankan migrasi database dan `DatabaseSeeder`. `DatabaseSeeder` memanggil:

- `StaffUserSeeder` untuk menyiapkan akun staf Manajer dan Kasir.
- `MenuCategorySeeder` untuk menyiapkan kategori menu dari `database/data/Varian_C_Kafe/Data_Seeder_CSV/master_kategori_menu.csv`.

Seeder stok demo **tidak menggantikan impor CSV** dan dijalankan secara terpisah setelah data awal diimpor.

### 3.5. Mengatur layanan Supplier

Integrasi Supplier dijalankan oleh backend Laravel. URL layanan dan API key diatur pada konfigurasi server, yaitu `.env` yang dibaca melalui `config/services.php` atau konfigurasi Supplier yang digunakan oleh service di source code.

1. Buka `config/services.php` dan periksa bagian konfigurasi Supplier untuk mengetahui nama variabel environment yang digunakan.
2. Masukkan URL layanan dan API key dari dokumentasi Supplier UKK ke `.env` dengan nama variabel yang sesuai.
3. Jangan menuliskan API key langsung di source code, README, atau APK.
4. Setelah mengubah konfigurasi, bersihkan cache konfigurasi:

```powershell
php artisan config:clear
```

5. Login sebagai Manajer dan jalankan **Sinkronisasi Harga Supplier** dari halaman pengelolaan bahan.

Pada pengujian yang dilakukan, sinkronisasi normal berhasil memperbarui **20 harga**. Ketika API key diuji dengan nilai yang tidak valid, aplikasi menampilkan pemberitahuan fallback serta tetap menggunakan harga terakhir yang tersimpan beserta tanggal pembaruannya. API key dan URL layanan yang sebenarnya tidak dicantumkan di README agar tidak membocorkan konfigurasi layanan.

### 3.6. Mengimpor data awal CSV

Setelah migrasi dan seeder akun/kategori selesai, login ke website sebagai Manajer, buka menu **Impor Data CSV**, lalu unggah ketiga file berikut dalam satu proses:

```text
database/data/Varian_C_Kafe/Data_Awal/bahan.csv
database/data/Varian_C_Kafe/Data_Awal/menu.csv
database/data/Varian_C_Kafe/Data_Awal/resep.csv
```

Proses impor dijalankan oleh `CafeDataImportService`. Service membaca dan memvalidasi header ketiga CSV sebelum melakukan impor bahan, menu, dan resep. Baris yang dibuat, sudah tersedia, dilewati, atau bermasalah dicatat dalam laporan impor yang disimpan di:

```text
storage/app/cafe-import-reports/
```

**Hasil impor pada pengujian terakhir:**

| Data | Jumlah |
|---|---:|
| Bahan | 20 |
| Menu | 14 |
| Resep | 14 |
| Detail resep | 63 |
| Baris berstatus `CREATED` pada laporan | 97 |
| Baris berstatus `SKIP` pada laporan | 2 |

Dua baris resep yang dilewati adalah `Susu oat` dan `Sirup vanila` karena bahan tersebut tidak ditemukan pada data bahan. Jumlah tersebut merupakan hasil dari file CSV yang diuji dan dapat berbeda apabila isi CSV berubah.

### 3.7. Menjalankan seeder stok demo

Setelah impor ketiga CSV selesai, jalankan seeder stok demo secara terpisah:

```powershell
php artisan db:seed --class="Database\Seeders\DemoStockSeeder"
```

Seeder membaca file:

```text
database/data/Varian_C_Kafe/Data_Seeder_CSV/seed_stok_demo.csv
```

Seeder menyiapkan stok **Susu UHT sebanyak 0,3 liter**, yang disimpan pada satuan dasar database sebagai **300 ml**. Seeder menggunakan file penanda agar penyesuaian stok demo tidak diterapkan berulang kali. Jangan menghapus file penanda untuk memaksa seeder berjalan kembali pada database demo yang sudah disiapkan.

### 3.8. Menjalankan website

Bangun aset website, kemudian jalankan Laravel:

```powershell
npm run build
php artisan serve --host=0.0.0.0 --port=8000
```

Biarkan terminal server tetap terbuka selama website atau APK digunakan. Website dapat dibuka dari laptop melalui:

```text
http://127.0.0.1:8000
```

Untuk akses dari HP, gunakan alamat IPv4 laptop pada jaringan yang sama, bukan `localhost` atau `127.0.0.1`.

### 3.9. Menjalankan pengujian otomatis

Dari root proyek Laravel:

```powershell
php artisan test
```

Hasil pengujian terakhir yang dilaporkan:

```text
58 tests passed (270 assertions)
```

Pemeriksaan source code Flutter dilakukan dari folder `customer_app`:

```powershell
cd .\customer_app
flutter analyze
```

Hasil pemeriksaan terakhir:

```text
No issues found!
```

## 4. Cara memasang APK

APK release untuk pengumpulan disimpan pada:

```text
apk/kedai-kopi-senja.apk
```

Aplikasi ditujukan untuk Android dengan minimum **Android 8.0 (API 26)**.

### 4.1. Instalasi melalui perangkat Android

1. Pindahkan `apk/kedai-kopi-senja.apk` ke HP Android.
2. Buka file APK melalui File Manager.
3. Izinkan pemasangan dari sumber tersebut apabila Android meminta izin.
4. Selesaikan instalasi, kemudian buka aplikasi **Kedai Kopi Senja**.

### 4.2. Instalasi menggunakan ADB

Apabila Android SDK Platform Tools sudah tersedia dan USB debugging telah diaktifkan, jalankan dari root proyek:

```powershell
adb install .\apk\kedai-kopi-senja.apk
```

### 4.3. Mengatur alamat server API

Alamat backend yang digunakan APK diatur pada:

```text
customer_app/lib/config/api_config.dart
```

Nilai `baseUrl` harus menunjuk ke IP laptop yang menjalankan Laravel, dengan format:

```dart
static const String baseUrl = 'http://IP-LAPTOP:8000/api';
```

`IP-LAPTOP` harus diganti dengan IPv4 laptop yang benar-benar digunakan. Untuk demo melalui modem/Wi-Fi:

1. Sambungkan laptop dan HP ke jaringan Wi-Fi yang sama.
2. Jalankan `ipconfig` pada laptop dan catat IPv4 dari adapter Wi-Fi yang aktif.
3. Pastikan Laragon/MySQL berjalan.
4. Jalankan Laravel dengan `php artisan serve --host=0.0.0.0 --port=8000`.
5. Jika IP laptop berubah, ubah `baseUrl` pada `api_config.dart`.
6. Setelah alamat API berubah, build ulang APK release dan pasang APK hasil build terbaru.
7. Pastikan Windows Firewall mengizinkan koneksi PHP pada port 8000 untuk jaringan Private.

Perintah untuk membangun APK release dari source:

```powershell
cd D:\UKK_CAFE_AZKA\customer_app
flutter pub get
flutter analyze
flutter build apk --release
```

Hasil build berada pada:

```text
build/app/outputs/flutter-apk/app-release.apk
```

Salin APK hasil build ke folder pengumpulan:

```powershell
New-Item -ItemType Directory -Force ..\apk
Copy-Item .\build\app\outputs\flutter-apk\app-release.apk ..\apk\kedai-kopi-senja.apk -Force
```

**Catatan keamanan jaringan:** alamat HTTP dengan IP lokal digunakan untuk demonstrasi pada jaringan lokal. Untuk penggunaan publik/produksi, backend perlu ditempatkan pada server yang sesuai dan menggunakan HTTPS. Jangan mengekspos server pengembangan Laravel secara langsung ke internet.

## 5. Akun uji

Akun Manajer dan Kasir disiapkan melalui `StaffUserSeeder`. Akun Pelanggan dibuat melalui fitur registrasi pada APK. Gunakan akun berikut untuk pengujian lokal:

| Peran | Identitas login | Password uji |
|---|---|---|
| Manajer | `manager` | `Manager123` |
| Kasir | `kasir` | `Kasir123` |
| Pelanggan (APK) | `085797747514` | `Azkatsu04` |

Password dapat berubah apabila akun telah diperbarui atau password diganti selama pengujian. Pastikan kredensial di atas dicoba kembali pada database demo yang akan digunakan sebelum demonstrasi. Jangan menggunakan akun pribadi atau password utama yang dipakai pada layanan lain sebagai akun demo.

**Aturan akun Pelanggan:**

- Nomor HP harus unik, hanya terdiri dari angka, dan memiliki panjang 10–20 digit.
- Password minimal 8 karakter, dengan aturan tambahan minimal satu huruf besar dan satu angka.
- Pelanggan login menggunakan nomor HP.
- Jika Kasir mereset password menjadi password sementara, Pelanggan wajib menggantinya saat login berikutnya.
- Pelanggan dapat mengganti password sendiri dan logout melalui APK.

## 6. Letak berkas

| Kebutuhan | Lokasi |
|---|---|
| Migrasi database | `database/migrations/` |
| Model Eloquent | `app/Models/` |
| Controller website | `app/Http/Controllers/` |
| Controller REST API | `app/Http/Controllers/Api/` |
| Service impor CSV | `app/Services/CafeDataImportService.php` |
| Controller impor CSV | `app/Http/Controllers/CafeDataImportController.php` |
| Route website | `routes/web.php` |
| Route API | `routes/api.php` |
| Seeder utama | `database/seeders/DatabaseSeeder.php` |
| Seeder akun staf | `database/seeders/StaffUserSeeder.php` |
| Seeder kategori menu | `database/seeders/MenuCategorySeeder.php` |
| Seeder stok demo | `database/seeders/DemoStockSeeder.php` |
| CSV data awal | `database/data/Varian_C_Kafe/Data_Awal/` |
| CSV kategori dan stok demo | `database/data/Varian_C_Kafe/Data_Seeder_CSV/` |
| Laporan hasil impor | `storage/app/cafe-import-reports/` |
| Konfigurasi API APK | `customer_app/lib/config/api_config.dart` |
| Source code Flutter | `customer_app/lib/` |
| APK release | `apk/kedai-kopi-senja.apk` |
| ERD | `docs/erd/` |
| Class Diagram | `docs/uml/` |

Perintah untuk menjalankan seeder stok demo:

```powershell
php artisan db:seed --class="Database\Seeders\DemoStockSeeder"
```

## 7. Keputusan Anda

Bagian ini menjelaskan keputusan yang diserahkan kepada pengembang serta cara penanganan data awal.

### 7.1. Format nomor HP dan password Pelanggan

- Nomor HP disimpan sebagai string agar angka `0` di awal tidak hilang.
- Nomor HP wajib unik, hanya berisi digit `0–9`, dan memiliki panjang 10–20 digit.
- Spasi, tanda plus (`+`), tanda hubung, dan karakter selain angka tidak diterima.
- Password minimal 8 karakter. Sebagai aturan tambahan, password wajib memiliki sedikitnya satu huruf besar dan satu angka.

### 7.2. Satuan dasar dan normalisasi CSV

Satuan dasar bahan pada database adalah `g`, `ml`, dan `pcs`. Satuan pada CSV dikonversi ke satuan dasar sebagai berikut:

| Satuan pada CSV | Satuan dasar database | Konversi jumlah |
|---|---|---:|
| `kg` | `g` | dikali 1.000 |
| `g` | `g` | tetap |
| `liter` | `ml` | dikali 1.000 |
| `ml` | `ml` | tetap |
| `pcs` | `pcs` | tetap |

Harga juga dikonversi agar tersimpan sebagai harga per satuan dasar. Harga per kilogram dibagi 1.000 untuk memperoleh harga per gram. Harga per liter dibagi 1.000 untuk memperoleh harga per mililiter. Nilai jumlah dan stok disimpan dengan presisi desimal sesuai struktur database.

Batas minimum awal setiap bahan ditetapkan `0` sesuai ketentuan data awal.

### 7.3. Normalisasi nama dan pencocokan salah ketik bahan

- Spasi di awal dan akhir nama dibuang.
- Spasi berulang di tengah nama diringkas menjadi satu spasi.
- Pengecekan duplikasi nama dilakukan tanpa membedakan huruf besar dan kecil. Nama dengan spasi berlebih juga diperlakukan sebagai nama yang sama.
- Untuk salah ketik yang diketahui pada data resep, importer menggunakan aturan alias. Contohnya, bahan `Biji kopi arabica` pada menu berkode `MNU-005` dipetakan ke bahan `Biji kopi arabika`.
- Bahan yang sama sekali tidak ditemukan pada data bahan tidak dibuat otomatis. Baris resep tersebut dilewati dan dicatat pada laporan impor.
- Pada pengujian impor terakhir, dua baris yang dilewati adalah `Susu oat` dan `Sirup vanila` karena tidak ditemukan pada `bahan.csv`.

### 7.4. Aturan pesanan dan stok

- Satu pesanan dapat memiliki beberapa detail menu.
- Sebelum pesanan disimpan, kebutuhan bahan dihitung dari seluruh item pesanan. Apabila bahan yang sama digunakan beberapa menu, seluruh kebutuhannya dijumlahkan.
- Pesanan ditolak apabila stok salah satu bahan tidak mencukupi. Sistem menampilkan bahan yang kurang.
- Stok berkurang ketika pesanan berhasil dibuat.
- Status pesanan mengikuti urutan `Baru → Diproses → Selesai`; status tidak boleh dilompati atau dikembalikan ke tahap sebelumnya.
- Pembatalan hanya dapat dilakukan Kasir ketika pesanan masih berstatus `Baru`. Pemakaian bahan yang tercatat dikembalikan ke stok. Pesanan yang sudah `Diproses` tidak dapat dibatalkan.
- Menu tidak dapat dipesan apabila nonaktif, resep belum tersedia/tidak lengkap, atau stok bahan tidak mencukupi untuk satu porsi.
- Pelanggan hanya boleh memiliki satu pesanan berstatus `Baru` pada satu waktu dan tidak dapat membatalkan pesanan melalui APK.

### 7.5. Perhitungan biaya dan snapshot transaksi

- Service charge dihitung sebesar 5% dari subtotal.
- Pajak dihitung sebesar 10% dari subtotal ditambah service charge.
- Total merupakan subtotal ditambah service charge dan pajak.
- Metode pembayaran Tunai atau QRIS hanya dicatat oleh sistem; penerimaan uang dilakukan di luar aplikasi.
- Harga jual saat pesanan dibuat disimpan pada `order_details.unit_price_at_order`.
- HPP per unit saat pesanan dibuat disimpan pada `order_details.hpp_per_unit_at_order` apabila tersedia. Subtotal item disimpan pada `order_details.subtotal_item`.
- Snapshot digunakan agar struk historis tidak berubah ketika harga jual menu diubah setelah transaksi dibuat.

### 7.6. HPP, margin, dan harga bahan

- HPP menu dihitung dari penjumlahan `takaran bahan × harga bahan per satuan dasar` untuk seluruh bahan pada resep.
- Margin menu dihitung dari `harga jual − HPP`.
- Harga bahan diperbarui melalui layanan Supplier dari backend Laravel.
- Jika layanan Supplier tidak dapat dihubungi atau API key ditolak, harga terakhir yang tersimpan tetap digunakan dan tanggal pembaruan terakhir ditampilkan.
- API key dan URL Supplier berada pada konfigurasi server, bukan pada aplikasi Android.

### 7.7. Pembagian hak akses

- Manajer mengelola menu, resep, bahan, batas minimum, stok masuk, sinkronisasi harga, dan laporan.
- Kasir mengelola transaksi, perubahan status, pembatalan pesanan Baru, serta reset password Pelanggan. Kasir tidak melihat resep, HPP, atau margin.
- Pelanggan menggunakan APK dan hanya dapat melihat status serta struk pesanan miliknya sendiri.

## 8. Lembar self-check

Tabel berikut mengikuti 14 butir penerimaan pada Lampiran A. Klaim dan langkah uji di bawah disusun berdasarkan pengujian otomatis serta pengujian manual yang telah dilakukan selama pengerjaan.

| No. | Butir penerimaan | Klaim | Langkah uji singkat |
|---:|---|:---:|---|
| 1 | Kelola bahan dengan satuan dasar dan nama unik, menu dapat dinonaktifkan, serta resep dapat berisi beberapa bahan dan takaran. | Ya | Uji tambah/ubah bahan dan menu, validasi nama duplikat, nonaktifkan menu, lalu simpan resep dengan beberapa bahan. |
| 2 | Pencatatan stok masuk, pengaturan batas minimum, dan daftar bahan menipis. | Ya | Catat stok masuk, ubah batas minimum, lalu periksa daftar bahan dengan stok sama dengan atau di bawah batas minimum. |
| 3 | Pesanan beberapa item mengurangi stok sesuai resep × jumlah porsi; menu nonaktif/tanpa resep tidak dapat dipesan. | Ya | Buat pesanan beberapa menu, bandingkan stok sebelum/sesudah, lalu coba pesan menu nonaktif dan menu tanpa resep valid. |
| 4 | Pesanan ditolak jika stok tidak cukup; kebutuhan gabungan antar-item dihitung benar. **Butir inti.** | Ya | Pilih beberapa menu yang memakai bahan sama, lalu pastikan kebutuhan dijumlahkan sebelum validasi stok. |
| 5 | Menu otomatis berstatus Habis jika bahan tidak cukup untuk satu porsi. | Ya | Periksa menu ketika stok salah satu bahan berada di bawah kebutuhan satu porsi. |
| 6 | Status pesanan berjenjang; pembatalan hanya saat Baru oleh Kasir dan stok dikembalikan. | Ya | Uji perubahan status berurutan dan percobaan melompati status; batalkan pesanan Baru sebagai Kasir dan periksa stok kembali. |
| 7 | Struk menampilkan subtotal, service 5%, pajak 10% dengan urutan benar, serta transaksi lama tidak berubah setelah harga jual diubah. **Butir inti.** | Ya | Periksa perhitungan struk, ubah harga jual menu, kemudian buka kembali struk transaksi lama. |
| 8 | HPP dan margin dihitung dari resep. | Ya | Periksa HPP pada halaman resep dan cocokkan hasil margin dengan laporan. |
| 9 | Laporan penjualan per menu/periode, bahan menipis, margin, serta pembatasan hak akses. | Ya | Buka laporan sebagai Manajer; coba akses halaman Manajer sebagai Kasir; pastikan batasan pembuatan/perubahan pesanan dan tampilan HPP/margin berlaku. |
| 10 | CSV dinormalisasi; salah ketik dicocokkan; bahan tidak dikenal dilewati; batas minimum awal 0. | Ya | Impor tiga CSV, periksa satuan dasar, uji alias `Biji kopi arabica`, periksa laporan baris dilewati, dan periksa batas minimum awal. |
| 11 | Integrasi Supplier memakai API key serta fallback harga terakhir dan tanggal pembaruan. | Ya | Sinkronkan harga dengan konfigurasi valid, kemudian uji API key tidak valid dan pastikan harga serta tanggal terakhir tetap digunakan. |
| 12 | Akun Pelanggan: registrasi nomor HP unik, login, ganti password, reset oleh Kasir dengan kewajiban ganti password, dan logout. | Ya | Uji registrasi dan nomor duplikat, login, ganti password, reset oleh Kasir, login memakai password sementara, ganti password, lalu logout. |
| 13 | Pelanggan memesan dari APK dengan nomor meja; aturan stok sama dengan web; hanya satu pesanan Baru pada satu waktu. | Ya | Buat pesanan APK dengan meja 1–10 dan metode Tunai/QRIS, periksa stok, lalu coba membuat pesanan Baru kedua. |
| 14 | Pelanggan hanya melihat status dan struk pesanannya sendiri. | Ya | Buka riwayat dan detail pesanan akun Pelanggan, lalu uji akses terhadap ID pesanan milik akun lain dan pastikan ditolak. |

### Fitur opsional

| Kode | Fitur opsional | Dikerjakan |
|---|---|:---:|
| O1 | Ukuran Reguler dan Large dengan penyesuaian harga serta takaran. | Tidak |
| O2 | Promo happy hour. | Tidak |
| O3 | Penyesuaian stok karena bahan rusak/opname dengan alasan. | Tidak |
| O4 | Laporan jam ramai (jumlah pesanan per jam). | Tidak |
| O5 | Reset password melalui email dengan server email tiruan lokal. | Tidak |

## 9. Belum selesai / keterbatasan

- Pembayaran Tunai dan QRIS hanya dicatat sebagai metode pembayaran. Sistem tidak menghubungkan transaksi ke payment gateway dan tidak memverifikasi penerimaan uang secara otomatis.
- APK menggunakan alamat IP server lokal untuk demonstrasi. Jika alamat IP laptop berubah, `baseUrl` harus disesuaikan dan APK perlu dibangun ulang.
- Konfigurasi HTTP dengan IP lokal ditujukan untuk jaringan demo yang sama. Penggunaan publik/produksi memerlukan server deployment dan HTTPS.
- Fitur opsional O1 (ukuran Reguler/Large) dan O2 (happy hour) tidak dikerjakan.
- Sistem dibuat untuk satu outlet Kedai Kopi Senja.

## 10. Referensi dan Bantuan

- **Client Brief UKK RPL 2026/2027 — Soal 3 Varian C (Kafe):** sumber utama kebutuhan, aturan bisnis, 14 butir penerimaan, seeder data demo, dan ketentuan README.
- **Dokumentasi Laravel:** digunakan sebagai referensi routing, Eloquent ORM, validasi, autentikasi, migrasi, dan pengujian.
- **Dokumentasi Laravel Sanctum:** digunakan sebagai referensi autentikasi token REST API untuk aplikasi Pelanggan.
- **Dokumentasi Flutter dan Dart:** digunakan sebagai referensi pembangunan aplikasi Android dan komunikasi HTTP.
- **Dokumentasi MySQL:** digunakan sebagai referensi database relasional, tipe data, indeks, dan foreign key.
- **Visual Paradigm, draw.io, dan PlantUML:** digunakan untuk menyusun ERD dan Class Diagram.
- **Visual Studio Code, Laragon, dan phpMyAdmin:** digunakan untuk pengembangan, menjalankan server lokal, dan memeriksa database.
- **ChatGPT (OpenAI):** digunakan sebagai alat bantu diskusi teknis, penelusuran error, peninjauan logika, penyusunan langkah pengujian, serta perapian dokumentasi dan diagram. Saran AI diperiksa kembali terhadap client brief, source code, struktur database, dan hasil pengujian. Keputusan implementasi dan pengujian akhir dilakukan pada proyek ini.

---
