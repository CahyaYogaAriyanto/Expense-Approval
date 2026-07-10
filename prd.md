# Product Requirements Document (PRD)

# Sistem Pengajuan Transaksi Pengeluaran (Expense Approval System)

**Version:** 1.0

---

# 1. Project Overview

## Nama Project

Expense Approval System

## Deskripsi

Expense Approval System merupakan aplikasi berbasis web yang digunakan untuk mengelola proses pengajuan transaksi pengeluaran perusahaan dengan mekanisme workflow approval bertingkat berdasarkan kategori pengajuan, nilai transaksi, dan ketersediaan budget.

Sistem ini bertujuan untuk mendigitalisasi proses approval sehingga proses menjadi lebih cepat, transparan, terdokumentasi, dan mudah dipantau oleh seluruh pihak yang terlibat.

---

# 2. Objective

Tujuan utama pengembangan sistem ini adalah:

- Digitalisasi proses pengajuan pengeluaran
- Mengurangi proses approval manual
- Mengimplementasikan workflow approval perusahaan
- Menyediakan histori approval yang terdokumentasi
- Mengelola pembayaran setelah approval selesai
- Memastikan pengeluaran sesuai budget

---

# 3. Technology Stack

## Backend

- Laravel 12 (Latest Stable)
- PHP 8.3+

## Database

- MySQL

## Frontend

- Bootstrap 5
- HTML5
- CSS3
- JavaScript

## Authentication

- Laravel Breeze

## Storage

- Laravel Storage

## Source Control

- Git
- GitHub

---

# 4. User Roles

## 1. Staff

### Hak Akses

- Login
- Dashboard
- Membuat Pengajuan
- Upload Dokumen
- Melihat Detail Pengajuan
- Melihat Status
- Melihat Riwayat Pengajuan

---

## 2. Supervisor (SPV)

### Hak Akses

- Login
- Dashboard
- Melihat Pengajuan Waiting Approval
- Approve
- Reject
- Memberikan Catatan Approval

---

## 3. Manager

### Hak Akses

- Login
- Dashboard
- Melihat Pengajuan Waiting Manager
- Approve
- Reject
- Memberikan Catatan

---

## 4. Direktur

### Hak Akses

- Login
- Dashboard
- Melihat Pengajuan Waiting Director
- Approve
- Reject
- Memberikan Catatan

---

## 5. Finance

### Hak Akses

- Login
- Dashboard
- Melihat Pengajuan yang telah selesai approval
- Validasi Saldo
- Memproses Pembayaran
- Mengubah Status menjadi Paid

---

# 5. Workflow Approval

## Business Rules

### Rule 1

Jika kategori adalah **PO Produk**, maka alur approval menjadi:

```
Staff
    ↓
Direktur
    ↓
Finance
```

---

### Rule 2

Jika kategori bukan PO Produk dan nilai pengajuan lebih dari Rp5.000.000 maka:

```
Staff
    ↓
SPV
    ↓
Manager
```

---

### Rule 3

Jika nilai pengajuan lebih dari Rp10.000.000 maka:

```
Staff
    ↓
SPV
    ↓
Manager
    ↓
Direktur
```

---

### Rule 4

Jika budget kategori tidak mencukupi

Status:

```
Rejected
```

---

### Rule 5

Jika salah satu approver melakukan Reject

Status:

```
Rejected
```

---

### Rule 6

Jika seluruh approval selesai

Status:

```
Waiting Finance
```

---

### Rule 7

Finance melakukan pengecekan saldo.

Jika saldo mencukupi

```
Process Payment
↓

Paid
```

Jika saldo tidak mencukupi

```
Rejected
```

---

# 6. Functional Requirements

## Authentication

- Login
- Logout
- Remember Me
- Middleware Authentication
- Role Based Access Control (RBAC)

---

## Dashboard

### Staff

Menampilkan:

- Total Pengajuan
- Draft
- Submitted
- Rejected
- Paid

### SPV

Menampilkan:

- Waiting Approval
- Approved Hari Ini
- Rejected Hari Ini

### Manager

Menampilkan:

- Waiting Approval Manager

### Direktur

Menampilkan:

- Waiting Approval Direktur

### Finance

Menampilkan:

- Waiting Payment
- Total Pengeluaran
- Total Paid

---

# 7. Modul Pengajuan

## Form Pengajuan

| Field | Tipe |
|--------|------|
| Nomor Pengajuan | Auto Generate |
| Tanggal Pengajuan | Date |
| Nama Pengaju | User |
| Kategori | Dropdown |
| Nilai Pengajuan | Decimal |
| Deskripsi | Textarea |
| Lampiran | File Upload |
| Status | Enum |

---

## Upload Dokumen

Format yang diperbolehkan

- PDF
- JPG
- JPEG
- PNG

Maksimal ukuran file

```
5 MB
```

File disimpan menggunakan Laravel Storage.

---

# 8. Approval Module

Setiap approver memiliki halaman approval yang berisi:

- Nomor Pengajuan
- Nama Pengaju
- Nilai Pengajuan
- Kategori
- Status
- Detail
- Approve
- Reject

Saat melakukan approval tersedia field:

- Catatan Approval

---

# 9. Finance Module

Finance memiliki halaman:

## Waiting Payment

Fitur:

- Melihat transaksi selesai approval
- Validasi saldo
- Proses pembayaran
- Mengubah status menjadi Paid

---

# 10. Status Pengajuan

Status yang digunakan:

```
Draft

Submitted

Waiting SPV Approval

Waiting Manager Approval

Waiting Director Approval

Waiting Finance

Paid

Rejected
```

---

# 11. Database Design

## users

```
id
role_id
name
email
password
timestamps
```

---

## roles

```
id
name
timestamps
```

Data Role

- Staff
- SPV
- Manager
- Director
- Finance

---

## categories

```
id
name
is_po_product
timestamps
```

---

## budgets

```
id
category_id
budget
used_budget
remaining_budget
timestamps
```

---

## submissions

```
id
submission_number
user_id
category_id
amount
description
attachment
status
submitted_at
timestamps
```

---

## approvals

```
id
submission_id
approver_id
role
status
notes
approved_at
sequence
timestamps
```

---

## payments

```
id
submission_id
payment_number
finance_id
paid_amount
payment_date
status
timestamps
```

---

# 12. Entity Relationship

```
Roles
    │
    │1
    ▼
Users
    │
    │1
    ▼
Submissions
   │──────────────┐
   ▼              ▼
Categories     Approvals
   │              │
   ▼              ▼
Budgets        Users

Submissions
      │
      ▼
Payments
```

---

# 13. Folder Structure

```
app/
│
├── Http
│   ├── Controllers
│   ├── Requests
│   └── Middleware
│
├── Models
├── Policies
├── Services
├── Repositories
├── Helpers
│
database/
│
├── migrations
├── seeders
│
resources/
│
├── views
│   ├── dashboard
│   ├── submissions
│   ├── approvals
│   ├── finance
│   └── layouts
```

---

# 14. User Interface

## Authentication

- Login

---

## Staff

- Dashboard
- List Pengajuan
- Detail Pengajuan
- Buat Pengajuan

---

## Supervisor

- Dashboard
- Waiting Approval
- Detail Approval

---

## Manager

- Dashboard
- Waiting Approval

---

## Direktur

- Dashboard
- Waiting Approval

---

## Finance

- Dashboard
- Waiting Payment
- Payment History

---

# 15. Security

- Authentication
- Authorization menggunakan Policy
- CSRF Protection
- XSS Protection
- SQL Injection Protection
- Form Validation
- File Validation
- Role Middleware

---

# 16. Validation

## Nilai Pengajuan

```
required
numeric
min:1
```

## Kategori

```
required
exists
```

## Lampiran

```
required

mimes:
pdf,
jpg,
jpeg,
png

max:5120
```

---

# 17. Activity Flow

## Staff

```
Login

↓

Dashboard

↓

Buat Pengajuan

↓

Upload Dokumen

↓

Submit

↓

Waiting Approval
```

---

## Supervisor

```
Login

↓

Waiting Approval

↓

Review

↓

Approve / Reject
```

---

## Manager

```
Login

↓

Waiting Approval

↓

Approve / Reject
```

---

## Direktur

```
Login

↓

Waiting Approval

↓

Approve / Reject
```

---

## Finance

```
Login

↓

Waiting Payment

↓

Validasi Saldo

↓

Process Payment

↓

Paid
```

---

# 18. Future Enhancement

Beberapa fitur tambahan yang dapat dikembangkan:

- Dashboard Statistik
- Export PDF
- Export Excel
- Email Notification
- Activity Log
- Audit Trail
- Multi File Upload
- REST API
- Real-time Notification
- Search & Filter
- Soft Delete

---

# 19. Deliverables

Repository GitHub wajib berisi:

- Source Code
- Migration
- Seeder
- README.md

README.md minimal memuat:

- Cara instalasi
- Cara menjalankan project
- Struktur database
- Daftar akun testing

Contoh akun:

| Role | Email | Password |
|------|-------|----------|
| Staff | staff@test.com | password |
| SPV | spv@test.com | password |
| Manager | manager@test.com | password |
| Direktur | direktur@test.com | password |
| Finance | finance@test.com | password |

---

# 20. Clean Architecture Recommendation

Disarankan menggunakan arsitektur:

```
Controller
        │
        ▼
Service Layer
        │
        ▼
Repository
        │
        ▼
Model
```

Dengan pemisahan business logic menjadi:

- ApprovalService
- BudgetService
- PaymentService
- SubmissionService

Gunakan:

- Form Request Validation
- Laravel Policy
- DB::transaction()
- Service Layer
- Repository Pattern

agar kode lebih bersih, mudah diuji (testable), mudah dikembangkan, dan sesuai dengan praktik Clean Architecture Laravel.