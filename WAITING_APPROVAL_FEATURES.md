# Fitur Waiting Approval - Filter dan Pagination

## Fitur yang Telah Ditambahkan

### 1. **Filter Pencarian**
- Pencarian berdasarkan:
  - Nomor Pengajuan (Submission Number)
  - Nama Pengaju (User Name)
- Real-time search dengan icon

### 2. **Filter Kategori**
- Dropdown untuk memfilter pengajuan berdasarkan kategori
- Menampilkan semua kategori yang tersedia
- Opsi "Semua" untuk menampilkan semua data

### 3. **Filter Tanggal (Date Range)**
- **Tanggal Mulai (Start Date):** Filter pengajuan dari tanggal tertentu
- **Tanggal Akhir (End Date):** Filter pengajuan sampai tanggal tertentu
- Bisa digunakan salah satu atau keduanya
- Format input: Date picker HTML5
- Menampilkan periode filter yang aktif

### 4. **Pagination Dinamis**
- Pilihan jumlah data per halaman:
  - 5 data
  - 10 data (default)
  - 20 data
- Auto-submit ketika mengubah jumlah data per halaman
- Informasi halaman dan total data yang detail
- Navigasi pagination dengan Bootstrap 5 styling

### 5. **UI/UX Improvements**
- **Icon-based labels** untuk setiap field filter
- **Badge "Filter Aktif"** ketika ada filter yang diterapkan
- **Informasi periode** ditampilkan jika menggunakan date range
- **Empty state** yang informatif dengan tombol reset
- **Table styling** dengan hover effect dan smooth transition
- **Avatar icon** untuk pengguna di tabel
- **Color-coded values** (Primary untuk nomor, Success untuk nilai)
- **Responsive design** untuk berbagai ukuran layar

### 6. **Informasi Summary**
- Menampilkan "Menampilkan X - Y dari Z pengajuan"
- Menampilkan "Halaman X dari Y"
- Menampilkan periode filter jika aktif
- Badge untuk menandai filter aktif

## File yang Dimodifikasi

### 1. **ApprovalController.php**
```php
app/Http/Controllers/ApprovalController.php
```
**Perubahan:**
- Menambahkan parameter `start_date` dan `end_date`
- Menghapus sorting manual (sort_by, sort_order)
- Default sorting: submitted_at DESC (terbaru dulu)
- Filter tanggal menggunakan `whereDate()` pada submitted_at
- Validasi per_page tetap (5, 10, 20)

### 2. **approvals/index.blade.php**
```php
resources/views/approvals/index.blade.php
```
**Perubahan:**
- Mengganti dropdown sorting dengan date range picker (start_date, end_date)
- Menambahkan icon untuk setiap label
- Menambahkan badge "Filter Aktif"
- Menambahkan informasi periode filter
- Meningkatkan styling tabel dengan hover effect
- Menambahkan avatar icon untuk user
- Memperbaiki empty state
- Menambahkan custom CSS untuk form focus state

### 3. **AppServiceProvider.php**
```php
app/Providers/AppServiceProvider.php
```
- Menambahkan `Paginator::useBootstrapFive()` untuk styling pagination

### 4. **bootstrap-5.blade.php (NEW)**
```php
resources/views/vendor/pagination/bootstrap-5.blade.php
```
- Custom pagination view untuk Bootstrap 5
- Styling yang konsisten dengan tema aplikasi

## Cara Penggunaan

### Filter Pencarian
1. Masukkan keyword di kolom pencarian (nomor pengajuan atau nama pengaju)
2. Sistem akan mencari di kedua field tersebut

### Filter Kategori
1. Pilih kategori dari dropdown
2. Pilih "Semua" untuk menampilkan semua kategori

### Filter Tanggal
1. **Pilih Tanggal Mulai:** Menampilkan pengajuan dari tanggal ini dan seterusnya
2. **Pilih Tanggal Akhir:** Menampilkan pengajuan sampai tanggal ini
3. **Gunakan keduanya:** Menampilkan pengajuan dalam rentang tanggal tertentu
4. **Periode akan ditampilkan** di bawah form filter jika aktif

### Kombinasi Filter
1. Anda bisa menggunakan semua filter secara bersamaan
2. Klik "Terapkan Filter" untuk menjalankan filter
3. Badge "Filter Aktif" akan muncul jika ada filter yang diterapkan
4. Klik "Reset" untuk menghapus semua filter

### Pagination
1. Pilih jumlah data per halaman (5, 10, atau 20) dari dropdown
2. Halaman akan otomatis reload dengan jumlah data yang dipilih
3. Gunakan navigasi pagination di bagian bawah tabel
4. Semua filter tetap aktif saat navigasi antar halaman

## Parameter Query String

Filter dan pagination menggunakan query string berikut:
- `search` - Keyword pencarian
- `category` - ID kategori
- `start_date` - Tanggal mulai (format: YYYY-MM-DD)
- `end_date` - Tanggal akhir (format: YYYY-MM-DD)
- `per_page` - Jumlah data per halaman (5, 10, 20)
- `page` - Nomor halaman saat ini

## Contoh URL

### Filter dengan pencarian dan kategori
```
/approvals?search=EXP001&category=2&per_page=10
```

### Filter dengan date range
```
/approvals?start_date=2026-01-01&end_date=2026-01-31&per_page=20
```

### Filter kombinasi lengkap
```
/approvals?search=John&category=3&start_date=2026-01-01&end_date=2026-12-31&per_page=20&page=2
```

## Contoh Use Case

### 1. Cari pengajuan bulan ini
```
Start Date: 2026-07-01
End Date: 2026-07-31
```

### 2. Cari pengajuan dari John untuk kategori Travel minggu ini
```
Search: John
Category: Travel
Start Date: 2026-07-07
End Date: 2026-07-13
```

### 3. Lihat 20 pengajuan terbaru
```
Per Page: 20
(Tanpa filter lain)
```

## Sorting Default

Data **otomatis diurutkan berdasarkan tanggal submit (terbaru dulu)**. Ini memastikan pengajuan yang paling baru muncul di bagian atas daftar.

## Testing

Untuk menguji fitur ini:

1. **Test Filter Pencarian:**
   - Masukkan nomor pengajuan yang valid
   - Masukkan nama pengaju
   - Coba dengan keyword yang tidak ada

2. **Test Filter Kategori:**
   - Pilih berbagai kategori
   - Pilih "Semua"

3. **Test Date Range:**
   - Hanya start date
   - Hanya end date
   - Keduanya (start dan end date)
   - Tanggal yang sama untuk keduanya
   - Date range tanpa data

4. **Test Pagination:**
   - Ubah jumlah data per halaman (5, 10, 20)
   - Navigasi antar halaman
   - Test dengan berbagai kombinasi filter

5. **Test Kombinasi:**
   - Gunakan semua filter bersamaan
   - Pastikan filter tetap aktif saat navigasi pagination
   - Test empty state dengan berbagai kombinasi
   - Verify badge "Filter Aktif" muncul

6. **Test UI/UX:**
   - Hover pada baris tabel
   - Focus pada input fields
   - Responsive pada mobile
   - Periode filter ditampilkan dengan benar

## Notes

- Semua parameter filter akan dipertahankan saat navigasi pagination
- Validation dilakukan untuk per_page (hanya menerima 5, 10, atau 20)
- Empty state menampilkan pesan yang berbeda untuk filtered/non-filtered data
- Date filter menggunakan `whereDate()` untuk performa optimal
- Default sorting: submitted_at DESC untuk menampilkan pengajuan terbaru
- Badge "Filter Aktif" hanya muncul jika minimal satu filter digunakan
- Informasi periode hanya ditampilkan jika start_date atau end_date aktif
- Tanggal menggunakan Carbon untuk formatting (d/m/Y H:i)

