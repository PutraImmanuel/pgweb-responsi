# Peta Rasa Salatiga

**Putra Immanuel Eka Prabowo** · `25/568122/SV/27368`

## a. Nama dan Deskripsi Produk

**Peta Rasa Salatiga** adalah aplikasi WebGIS pariwisata kuliner yang memetakan persebaran **10 destinasi kuliner legendaris** di Kota Salatiga, Jawa Tengah, pada empat kecamatan (Sidorejo, Tingkir, Argomulyo, dan Sidomukti).

Kota Salatiga memiliki banyak kuliner legendaris, tetapi informasinya masih sering disajikan dalam bentuk daftar teks tanpa peta sehingga sebaran lokasi dan akses jalannya sulit dibayangkan. Aplikasi ini menyatukan informasi titik lokasi, kategori, menu andalan, jam buka, serta alamat ke dalam peta interaktif yang terhubung ke basis data MySQL dan layer WMS GeoServer sehingga mudah dijelajahi sekaligus dikelola.

### Komponen & Fitur Utama
* **Beranda (`index.php`)** — Menampilkan ringkasan proyek, peta pratinjau (*mini map*) dengan layer GeoServer WMS dan *auto-fit bounds*, statistik total lokasi per kategori (4 Makanan Berat, 4 Camilan & Oleh-oleh, 2 Kedai & Minuman), serta grafik batang sebaran lokasi per kecamatan (Sidorejo 3, Tingkir 3, Argomulyo 2, Sidomukti 2).
* **Peta Interaktif (`peta.php`)** — Menampilkan 10 titik kuliner dari MySQL (`circleMarker` berwarna berdasarkan kategori) di atas basemap OpenStreetMap/Esri World Imagery dan layer WMS GeoServer (batas kecamatan serta jaringan jalan dengan urutan *custom pane* di Leaflet). Dilengkapi *tooltip* nama tempat saat kursor diarahkan (*hover*), *popup* detail saat titik diklik, kontrol layer, skala peta, dan legenda gabungan (`GetLegendGraphic`).
* **Manajemen Data Kuliner (`tabel.php`, `tambah.php`, `edit.php`, `hapus.php`)** — Menyajikan tabel seluruh destinasi kuliner lengkap dengan koordinat serta fitur CRUD (tambah dan edit data melalui modal Bootstrap, serta hapus data dengan dialog konfirmasi).

## b. Teknologi Pembangun Produk

| Komponen | Teknologi | Fungsi |
| :--- | :--- | :--- |
| **Antarmuka & Tata Letak** | HTML5, CSS3, Bootstrap 5.3.8, Bootstrap Icons 1.11.3 | Struktur halaman, skema warna hijau, grid responsif, tabel, progress bar, dan modal form |
| **Peta Interaktif** | JavaScript & Leaflet JS 1.9.4 | Menampilkan basemap, layer WMS, *custom pane*, marker kategori, *tooltip*, *popup*, kontrol layer, dan skala |
| **Backend & Server Lokal** | PHP (MySQLi prosedural) / XAMPP | Koneksi basis data (`koneksi.php`), pengambilan data ke peta/tabel, dan proses CRUD |
| **Basis Data** | phpMyAdmin (`db_kuliner_salatiga`) | Menyimpan data atribut dan koordinat kuliner pada tabel `kuliner_salatiga` |
| **Publikasi Data Spasial** | GeoServer (WMS) | Memublikasikan layer vektor `res_pgweb:Kecamatan_Salatiga` dan `res_pgweb:Jalan` (`EPSG:4326`) beserta legenda `GetLegendGraphic` |
| **Persiapan & Simbologi** | QGIS | Pengolahan shapefile dan ekspor gaya simbologi `.sld` untuk GeoServer |

## c. Sumber Data

* **Data Kuliner (Atribut):** Daftar Kuliner Heritage Dinas Kebudayaan dan Pariwisata Kota Salatiga ([tourism.salatiga.go.id](https://tourism.salatiga.go.id)).
* **Koordinat Lokasi (`latitude`, `longitude`):** Pengambilan titik lokasi melalui Google Maps dan verifikasi direktori peta Maptons.
* **Data Spasial Vektor (WMS):** Shapefile batas kecamatan (`res_pgweb:Kecamatan_Salatiga`) dan jaringan jalan (`res_pgweb:Jalan`) Kota Salatiga dalam sistem koordinat `EPSG:4326` yang dipublikasikan melalui workspace `res_pgweb` di GeoServer.
* **Peta Dasar (*Basemap*):** OpenStreetMap (`tile.openstreetmap.org`) dan Esri World Imagery (`server.arcgisonline.com`).

## d. Tangkapan Layar Komponen Penting Produk

### 1. Halaman Beranda (`index.php`)
Menampilkan *hero section* dengan peta pratinjau WMS, 4 kartu statistik kategori, grafik sebaran per kecamatan, dan informasi sumber data.

![Halaman Beranda Peta Rasa Salatiga](screenshots/beranda.png)

### 2. Halaman Peta Interaktif (`peta.php`)
Menampilkan basemap, layer GeoServer WMS batas kecamatan & jaringan jalan, 10 titik kuliner beserta *hover tooltip*, *popup* detail kuliner, kontrol layer, dan legenda (`GetLegendGraphic`).

![Halaman Peta Interaktif Peta Rasa Salatiga](screenshots/peta-interaktif.png)

### 3. Halaman Data Kuliner (`tabel.php`)
Menampilkan tabel seluruh data kuliner dari database `db_kuliner_salatiga` beserta tombol tambah, edit, dan hapus data.

![Halaman Tabel Data Kuliner](screenshots/tabel-data.png)

### 4. Modal Tambah & Edit Data (`tabel.php`)
Form modal Bootstrap untuk menambahkan atau memperbarui data atribut dan koordinat kuliner langsung ke MySQL.

![Modal Tambah Data Kuliner](screenshots/modal-tambah.png)
![Modal Edit Data Kuliner](screenshots/modal-edit.png)