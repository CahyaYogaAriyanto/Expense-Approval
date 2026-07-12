# Expense Approval System - Dokumentasi Lengkap


### Fitur Utama
- 1 **Multi-level Approval Workflow** - Alur persetujuan otomatis berdasarkan kategori dan nominal
- 2 **Role-Based Access Control (RBAC)** - 5 role dengan hak akses berbeda
- 3 **Budget Management** - Pengecekan budget otomatis per kategori
- 4 **Company Balance Validation** - Validasi saldo perusahaan sebelum pembayaran
- 5 **Multi-file Upload** - Upload lampiran pendukung
- 6 **Real-time Dashboard** - Dashboard statistik per role dengan filter tanggal
- 7 **Comprehensive Reports** - Laporan statistik, activity log, export Excel/PDF
- 8 **Activity Logging** - Log semua aktivitas penting menggunakan Spatie Activity Log

---

## Teknologi

- **Framework:** Laravel 12.x
- **PHP Version:** 8.2+
- **Authentication:** Laravel Breeze
- **Database:** MySQL 8.0+
- **Storage:** Laravel File Storage (Public Disk)

### Frontend
- **CSS Framework:** Bootstrap 5.3
- **JavaScript:** Vanilla JS, Chart.js (untuk grafik)
- **Icons:** Bootstrap Icons

### Libraries & Packages
- **maatwebsite/excel** - Export Excel
- **barryvdh/laravel-dompdf** - Export PDF
- **spatie/laravel-activitylog** - Activity logging

## Instalasi
### Persyaratan Sistem
- PHP >= 8.2
- Composer 2.x
- MySQL >= 8.0
- Node.js & NPM (opsional, untuk asset compilation)

### Langkah Instalasi

#### 1. Clone Repository
```bash
git clone <repository-url>
cd Expense-Approval
```

#### 2. Install Dependencies
```bash
composer install
```

#### 3. Konfigurasi Environment
```bash
cp .env.example .env
```

Edit file `.env`:
```env
APP_NAME="Expense Approval System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_approval
DB_USERNAME=root
DB_PASSWORD=

CACHE_STORE=database
SESSION_DRIVER=database
```

#### 4. Generate Application Key
```bash
php artisan key:generate
```

#### 5. Buat Database
```sql
CREATE DATABASE expense_approval CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### 6. Jalankan Migration & Seeder
```bash
php artisan migrate --seed
```

Migration akan membuat:
- Tabel roles, users, categories, budgets
- Tabel submissions, approvals, payments
- Tabel company_balances, activity_log
- Tabel cache, sessions

Seeder akan mengisi:
- 5 role (Staff, SPV, Manager, Director, Finance)
- 5 user testing (1 per role)
- 5 kategori pengajuan
- Budget patokan per kategori
- Company balance Rp 1.000.000.000

#### 7. Buat Storage Link
```bash
php artisan storage:link
```

#### 8. Generate Cache Table (jika belum)
```bash
php artisan cache:table
php artisan migrate
```

#### 9. Jalankan Development Server
```bash
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## Akun Testing

Semua akun menggunakan password: `test123`

| Role      | Email                 | Username  | Password                         |
|-----------|-----------------------|-----------|----------------------------------|
| Staff     | staff@test.com        | Staff     | test123                          |
| SPV       | spv@test.com          | SPV User  | test123                          |
| Manager   | manager@test.com      | Manager   | test123                          |
| Director  | direktur@test.com     | Direktur  | test123                          |
| Finance   | finance@test.com      | Finance   | test123                          |

---

## Arsitektur Sistem

### Design Pattern
Aplikasi menggunakan **Service Layer Pattern** untuk memisahkan business logic dari controller:

```
Controller → Request Validation → Service Layer → Model → Database
```

### Struktur Folder
```
app/
├── Http/
│   ├── Controllers/        # Controller per fitur
│   ├── Middleware/         # RoleMiddleware
│   └── Requests/          # Form Request Validation
├── Models/                # Eloquent Models
├── Services/              # Business Logic Layer
│   ├── ApprovalService.php
│   ├── DashboardService.php
│   ├── PaymentService.php
│   └── SubmissionService.php
├── Policies/              # Authorization Policies
└── Exports/               # Excel Export Classes
resources/
├── css/               # Styling Css 
├── js/                # File Java Scripts Vanila
├── views              # Code Frontend blade
```

### Service Layer

#### 1. **SubmissionService**
Mengelola lifecycle submission:
- Generate submission number otomatis (`EXP-YYYYMMDD-XXXX`)
- Create draft dengan multi-file upload
- Submit ke workflow approval
- Update submission (hanya status Draft)
- Delete attachment

#### 2. **ApprovalService**
Mengelola workflow approval:
- `buildWorkflow()` - Menentukan approval steps berdasarkan kategori & nominal
- `createApprovalSteps()` - Membuat record approval per step
- `processApproval()` - Proses approve/reject dengan validasi budget
- `getNextApprovalStatus()` - Menentukan status berikutnya

#### 3. **PaymentService**
Mengelola proses pembayaran:
- Generate payment number otomatis (`PAY-YYYYMMDD-XXXX`)
- Validasi saldo perusahaan
- Process payment dengan update company balance
- Create payment record

#### 4. **DashboardService**
Menyediakan data untuk dashboard:
- Overall statistics dengan filter tanggal
- Monthly trend (6 bulan terakhir)
- Status breakdown
- Top categories by amount
- Budget utilization per kategori

---

### Tabel Detail

#### **users**
| Field      | Type         | Description                |
|------------|--------------|----------------------------|
| id         | bigint       | Primary key                |
| name       | varchar(255) | Nama user                  |
| email      | varchar(255) | Email (unique)             |
| password   | varchar(255) | Hashed password            |
| role_id    | bigint       | FK ke roles                |
| created_at | timestamp    |                            |
| updated_at | timestamp    |                            |

#### **roles**
| Field      | Type         | Description                |
|------------|--------------|----------------------------|
| id         | bigint       | Primary key                |
| name       | varchar(50)  | Staff, SPV, Manager, dll   |
| created_at | timestamp    |                            |
| updated_at | timestamp    |                            |

#### **categories**
| Field         | Type         | Description                     |
|---------------|--------------|---------------------------------|
| id            | bigint       | Primary key                     |
| name          | varchar(255) | Nama kategori                   |
| is_po_product | boolean      | True jika kategori PO Produk    |
| created_at    | timestamp    |                                 |
| updated_at    | timestamp    |                                 |

#### **budgets**
| Field       | Type         | Description                     |
|-------------|--------------|---------------------------------|
| id          | bigint       | Primary key                     |
| category_id | bigint       | FK ke categories (unique)       |
| budget      | decimal(15,2)| Budget patokan                  |
| created_at  | timestamp    |                                 |
| updated_at  | timestamp    |                                 |

#### **submissions**
| Field              | Type         | Description                           |
|--------------------|--------------|---------------------------------------|
| id                 | bigint       | Primary key                           |
| submission_number  | varchar(50)  | Nomor unik (EXP-YYYYMMDD-XXXX)        |
| user_id            | bigint       | FK ke users (pembuat)                 |
| category_id        | bigint       | FK ke categories                      |
| amount             | decimal(15,2)| Nominal pengajuan                     |
| description        | text         | Deskripsi/keterangan                  |
| attachment         | varchar(255) | Path file lampiran utama (deprecated) |
| status             | varchar(50)  | Draft, Submitted, Waiting..., Paid, Rejected |
| submitted_at       | timestamp    | Waktu submit (null jika masih draft)  |
| created_at         | timestamp    |                                       |
| updated_at         | timestamp    |                                       |

**Status Values:**
- `Draft` - Belum disubmit
- `Submitted` - Baru submit, belum masuk approval
- `Waiting SPV Approval` - Menunggu SPV
- `Waiting Manager Approval` - Menunggu Manager
- `Requird Action` - Perlu dilakukan tindakan diakun tersebut
- `Waiting Director Approval` - Menunggu Director
- `Waiting Finance` - Semua approval selesai, menunggu pembayaran
- `Paid` - Sudah dibayar
- `Rejected` - Ditolak Pengajuannya

#### **approvals**
| Field         | Type         | Description                        |
|---------------|--------------|------------------------------------|
| id            | bigint       | Primary key                        |
| submission_id | bigint       | FK ke submissions                  |
| approver_id   | bigint       | FK ke users (null jika belum approve) |
| role          | varchar(50)  | Role yang harus approve (SPV/Manager/Director) |
| status        | varchar(20)  | Pending, Approved, Rejected        |
| notes         | text         | Catatan approver                   |
| sequence      | int          | Urutan approval (1, 2, 3...)       |
| approved_at   | timestamp    | Waktu approve/reject               |
| created_at    | timestamp    |                                    |
| updated_at    | timestamp    |                                    |

#### **payments**
| Field          | Type         | Description                        |
|----------------|--------------|------------------------------------|
| id             | bigint       | Primary key                        |
| submission_id  | bigint       | FK ke submissions (unique)         |
| payment_number | varchar(50)  | Nomor unik (PAY-YYYYMMDD-XXXX)     |
| finance_id     | bigint       | FK ke users (finance yang proses)  |
| paid_amount    | decimal(15,2)| Nominal dibayar (0 jika rejected)  |
| payment_date   | date         | Tanggal pembayaran                 |
| status         | varchar(20)  | Paid, Rejected                     |
| created_at     | timestamp    |                                    |
| updated_at     | timestamp    |                                    |

#### **submission_attachments**
| Field          | Type         | Description                        |
|----------------|--------------|------------------------------------|
| id             | bigint       | Primary key                        |
| submission_id  | bigint       | FK ke submissions                  |
| file_path      | varchar(255) | Path di storage                    |
| original_name  | varchar(255) | Nama file asli                     |
| mime_type      | varchar(100) | Tipe MIME                          |
| file_size      | bigint       | Ukuran file (bytes)                |
| created_at     | timestamp    |                                    |
| updated_at     | timestamp    |                                    |

#### **company_balances**
| Field       | Type         | Description                        |
|-------------|--------------|------------------------------------|
| id          | bigint       | Primary key                        |
| balance     | decimal(15,2)| Saldo perusahaan                   |
| updated_at  | timestamp    |                                    |

**Note:** Tabel ini hanya memiliki 1 record (current balance)

---

## Workflow Approval
### Logic Penentuan Alur

Workflow ditentukan oleh **ApprovalService::buildWorkflow()** berdasarkan:

#### 1. **Kategori PO Produk**
```
Staff → Submit → Director → Finance
```
- Langsung ke Director (bypass SPV & Manager)
- Tidak ada validasi budget
- Sequence: Director (1)

#### 2. **Non-PO, Nominal > Rp 10.000.000**
```
Staff → Submit → SPV → Manager → Director → Finance
```
- SPV: Validasi budget, jika melebihi → auto reject
- Manager: Tidak validasi budget (> 10jt)
- Director: Final approval
- Sequence: SPV (1) → Manager (2) → Director (3)

#### 3. **Non-PO, Rp 5.000.001 - Rp 10.000.000**
```
Staff → Submit → SPV → Manager → Finance
```
- SPV: Validasi budget
- Manager: Validasi budget (untuk nilai ≤ 10jt), final approval
- Sequence: SPV (1) → Manager (2)

#### 4. **Non-PO, Nominal ≤ Rp 5.000.000**
```
Staff → Submit → SPV → Finance
```
- SPV: Validasi budget, final approval
- Sequence: SPV (1)

### Validasi Budget

**Aturan Validasi:**
- Dilakukan oleh **SPV** (semua nominal non-PO)
- Dilakukan oleh **Manager** (hanya untuk nominal ≤ Rp 10jt)
- Director **tidak** validasi budget
- Jika nominal > budget kategori → **Auto Reject** dengan catatan sistem

**Contoh:**
```
Kategori: Operasional
Budget Patokan: Rp 8.000.000
Pengajuan: Rp 9.000.000

SPV approve → REJECTED (otomatis oleh sistem)
Notes: "Ditolak karena nilai pengajuan (Rp 9.000.000) 
        melebihi budget patokan kategori (Rp 8.000.000)"
```

### Status Tracking

```
Draft → Submitted → Waiting SPV Approval
                         ↓ (reject)
                    [REJECTED]
                         ↓ (approve)
                    Waiting Manager Approval
                         ↓ (reject)
                    [REJECTED]
                         ↓ (approve)
                    Waiting Director Approval
                         ↓ (reject)
                    [REJECTED]
                         ↓ (approve)
                    Waiting Finance
                         ↓ (pay - saldo cukup)
                    [PAID]
                         ↓ (pay - saldo tidak cukup)
                    [REJECTED]
```

---

## Fitur Per Role

### 1. Staff
**Dashboard:**
- Total pengajuan (draft, submitted, rejected, paid)
- Filter data 

**Fitur:**
- Membuat pengajuan baru (draft)
- Upload multiple attachments
- Edit pengajuan (hanya status Draft)
- Delete attachment
- Submit pengajuan → masuk workflow
- Lihat detail & track status pengajuan
- Export submission detail ke PDF

**Routes:**
- `GET /submissions` - List pengajuan milik sendiri
- `GET /submissions/create` - Form buat pengajuan
- `POST /submissions` - Simpan draft
- `GET /submissions/{id}/edit` - Edit draft
