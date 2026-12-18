# Panduan Penggunaan Web Persebaran Menara Telekomunikasi

## 1. Pendahuluan

Website **Persebaran Menara Telekomunikasi** merupakan sistem berbasis **GIS (Geographic Information System)** yang menampilkan informasi lokasi menara di wilayah **Kabupaten Tulungagung**.  
Website ini dibangun menggunakan **Laravel**, **LeafletJS**, **Bootstrap**, dan **DataTables**, dengan dua peran utama pengguna:

- **Pengguna Umum**, yang dapat melihat peta persebaran menara dan detail informasinya.
- **Admin**, yang dapat mengelola data menara dan memantau aktivitas sistem.

---

## 2. Cara Akses Website

1. Buka browser (Google Chrome, Edge, atau Firefox).
2. Ketik alamat web, misalnya:  
   _(sesuaikan dengan alamat sistem)_
3. Halaman utama akan menampilkan **peta persebaran menara**.

---

## 3. Panduan untuk Pengguna Umum

### 3.1 Melihat Peta Persebaran Menara

- Setelah halaman utama terbuka, akan muncul **peta wilayah Kabupaten Tulungagung**.
- Titik-titik pada peta menandakan **lokasi menara telekomunikasi** dari berbagai provider.
- Gunakan tombol `+` dan `–` atau scroll mouse untuk **zoom in / zoom out**.

### 3.2 Melihat Informasi Detail Menara

- Klik salah satu **marker (titik)** di peta.
- Panel samping kanan akan menampilkan informasi detail seperti:
  - Nama provider
  - Alamat dan koordinat
  - Tinggi menara
  - Jumlah penyewa
  - Pemilik lahan
  - Tanggal survei

### 3.3 Mencari Lokasi Menara

- Gunakan **kolom pencarian** di bagian atas tabel atau peta.
- Ketik nama provider, alamat, atau kecamatan → hasil akan muncul otomatis.

### 3.4 Menampilkan Lokasi Terdekat

- Klik di sembarang titik pada peta (bukan di marker).
- Sistem akan menampilkan **garis putus-putus** ke **3 lokasi menara terdekat**, lengkap dengan:
  - Nama provider
  - Jarak dalam meter
  - Titik-titik penunjuk di peta

### 3.5 Melihat Detail di Tabel

- Di bawah atau di samping peta terdapat tabel daftar menara.
- Klik salah satu baris untuk menyorot dan menampilkan lokasi tersebut di peta.

---

## 4. Panduan untuk Admin

### 4.1 Login ke Dashboard

1. Klik tombol **Login** di kanan atas halaman utama.
2. Masukkan **email dan password admin**.
3. Setelah berhasil login, kamu akan masuk ke halaman **Dashboard Admin**.

### 4.2 Melihat Data Menara

- Pilih menu **Data Lokasi / Menara**.
- Sistem akan menampilkan tabel berisi seluruh data menara dari database.
- Kamu bisa memfilter data berdasarkan provider, kecamatan, atau tahun.

### 4.3 Menambahkan Data Baru

1. Klik tombol **Tambah Lokasi**.
2. Isi seluruh kolom pada form, termasuk:
   - Provider
   - Alamat, Desa, Kecamatan
   - Tinggi menara, jumlah penyewa, dan informasi lahan
   - Koordinat (bisa diambil dari peta interaktif)
3. Klik tombol **Simpan**.
4. Sistem akan mencatat aktivitas kamu di **log aktivitas admin**.

### 4.4 Mengedit Data Menara

1. Klik tombol **Edit** pada salah satu data.
2. Ubah informasi sesuai kebutuhan.
3. Klik **Update** untuk menyimpan perubahan.
4. Aktivitas akan tercatat otomatis di log.

### 4.5 Menghapus Data Menara

1. Klik tombol **Hapus** pada baris data yang ingin dihapus.
2. Konfirmasi penghapusan → data akan dihapus dari database.
3. Aktivitas penghapusan juga dicatat di log.

### 4.6 Melihat Log Aktivitas

- Buka menu **Log Aktivitas / Activity**.
- Di sana akan tampil daftar aktivitas seperti:
  - Menambah lokasi
  - Mengedit data
  - Menghapus lokasi
  - Waktu dan nama admin yang melakukan tindakan

### 4.7 Menampilkan Data di Peta Admin

- Di halaman admin juga terdapat **peta interaktif** untuk memastikan data yang dimasukkan sesuai koordinat.
- Klik marker untuk melihat informasi yang sama seperti di tampilan publik.

---

## 5. Tips Penggunaan

- Gunakan koordinat akurat (latitude & longitude) agar marker muncul di lokasi yang tepat.
- Pastikan format data lengkap saat input agar informasi tampil sempurna.
- Jika peta tidak muncul, pastikan koneksi internet stabil dan layer Leaflet termuat dengan benar.
- Logout setiap selesai menggunakan akun admin untuk menjaga keamanan data.

---

## 6. Penutup

Website persebaran menara ini diharapkan dapat membantu pihak **Diskominfo Tulungagung** dalam memantau persebaran menara telekomunikasi, serta memberikan akses informasi yang terbuka bagi masyarakat umum.

---

**Dibangun dengan menggunakan Laravel, LeafletJS, dan Bootstrap.**
