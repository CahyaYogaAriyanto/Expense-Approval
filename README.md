# Expense Approval System

Aplikasi web berbasis **Laravel 12** untuk mengelola proses pengajuan transaksi pengeluaran perusahaan dengan mekanisme workflow approval bertingkat.

---

## Teknologi

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Bootstrap 5, HTML5, CSS3, JavaScript
- **Database:** MySQL
- **Authentication:** Laravel Breeze

---

## Cara Instalasi

### 1. Clone repository

```bash
git clone <url-repo>
cd expense-approval-system
```

### 2. Install dependencies

```bash
composer install
```

### 3. Copy file environment

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Konfigurasi database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_approval
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Buat database MySQL

```sql
CREATE DATABASE expense_approval;
```

### 7. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

### 8. Buat symlink storage

```bash
php artisan storage:link
```

### 9. Jalankan aplikasi

```bash
php artisan serve
```

Akses di: **http://localhost:8000**

---

## Akun Testing

| Role     | Email                | Password |
|----------|----------------------|----------|
| Staff    | staff@test.com       | password |
| SPV      | spv@test.com         | password |
| Manager  | manager@test.com     | password |
| Direktur | direktur@test.com    | password |
| Finance  | finance@test.com     | password |

---

## Struktur Database

| Tabel       | Deskripsi                                     |
|-------------|-----------------------------------------------|
| roles       | Data role pengguna (Staff, SPV, Manager, dll) |
| users       | Data pengguna dengan relasi ke roles          |
| categories  | Kategori pengajuan, termasuk flag PO Produk   |
| budgets     | Budget per kategori                           |
| submissions | Data pengajuan pengeluaran                    |
| approvals   | Log setiap langkah approval                   |
| payments    | Catatan pembayaran oleh Finance               |

---

## Workflow Approval

| Kondisi                                       | Alur                                     |
|-----------------------------------------------|------------------------------------------|
| Kategori PO Produk                            | Staff → Direktur → Finance               |
| Non-PO & nilai > Rp 10.000.000                | Staff → SPV → Manager → Direktur → Finance |
| Non-PO & nilai > Rp 5.000.000                 | Staff → SPV → Manager → Finance         |
| Non-PO & nilai ≤ Rp 5.000.000                 | Staff → SPV → Finance                   |
| Budget tidak mencukupi                        | Otomatis Rejected                        |

---

## Fitur

- ✅ Authentication (Login/Logout/Remember Me)
- ✅ Role Based Access Control (RBAC)
- ✅ Dashboard per role
- ✅ Buat & submit pengajuan dengan upload lampiran
- ✅ Workflow approval bertingkat otomatis
- ✅ Finance: validasi saldo & proses pembayaran
- ✅ Riwayat approval & payment history
- ✅ Pengecekan budget otomatis
- ✅ Status tracking lengkap
