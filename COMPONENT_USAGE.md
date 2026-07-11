# Filterable Table Component

## Deskripsi
Component Blade yang dapat digunakan kembali untuk menampilkan tabel data dengan fitur filtering dan pagination yang konsisten di seluruh aplikasi.

## Lokasi
`resources/views/components/filterable-table.blade.php`

## Fitur
- ✅ Filter pencarian
- ✅ Filter kategori (dropdown)
- ✅ Filter tanggal (start date & end date)
- ✅ Pagination dengan pilihan 5, 10, atau 20 data per halaman
- ✅ Informasi summary (menampilkan X-Y dari Z data)
- ✅ Navigasi pagination dengan nomor halaman
- ✅ Badge "Filter Aktif" ketika ada filter yang diterapkan
- ✅ Pesan empty state yang informatif
- ✅ Desain konsisten dengan styling hover dan animasi

## Penggunaan

### Syntax Dasar
```blade
<x-filterable-table 
    title="Judul Halaman"
    icon="bi-icon-name"
    :route="route('route.name')"
    :items="$paginatedData"
    :categories="$categories"
    searchPlaceholder="Placeholder untuk search box"
    :columns="[
        ['label' => 'Nama Kolom', 'icon' => 'bi-icon', 'class' => 'text-center'],
        // ... kolom lainnya
    ]"
>
    @forelse($items as $item)
    <tr>
        <td>{{ $item->field }}</td>
        <!-- ... kolom lainnya -->
    </tr>
    @empty
    <tr><td colspan="X" class="text-center text-muted py-5">
        <!-- Empty state content -->
    </td></tr>
    @endforelse
</x-filterable-table>
```

### Properties

| Property | Type | Required | Default | Deskripsi |
|----------|------|----------|---------|-----------|
| `title` | string | No | `''` | Judul halaman yang ditampilkan di atas filter |
| `icon` | string | No | `'bi-table'` | Icon Bootstrap untuk judul |
| `route` | string | Yes | - | Route untuk form filter (biasanya route index) |
| `items` | Collection | Yes | - | Data pagination dari controller |
| `columns` | array | Yes | - | Array definisi kolom tabel |
| `categories` | Collection | No | `[]` | Koleksi kategori untuk dropdown filter |
| `emptyMessage` | string | No | `'Tidak ada data.'` | Pesan ketika data kosong |
| `showFilters` | boolean | No | `true` | Tampilkan/sembunyikan section filter |
| `showSearch` | boolean | No | `true` | Tampilkan/sembunyikan search box |
| `showCategory` | boolean | No | `true` | Tampilkan/sembunyikan filter kategori |
| `showDateRange` | boolean | No | `true` | Tampilkan/sembunyikan filter tanggal |
| `searchPlaceholder` | string | No | `'Cari data...'` | Placeholder untuk input search |

### Format Columns
```php
[
    'label' => 'Nama Kolom',     // Required
    'icon' => 'bi-icon-name',     // Optional - icon Bootstrap Icons
    'class' => 'text-center'      // Optional - CSS class untuk kolom
]
```

## Contoh Implementasi

### 1. Submissions Index (Staff)
```blade
<x-filterable-table 
    :route="route('submissions.index')"
    :items="$submissions"
    :categories="$categories"
    searchPlaceholder="No. Pengajuan"
    :columns="[
        ['label' => 'No. Pengajuan', 'icon' => 'bi-hash'],
        ['label' => 'Kategori', 'icon' => 'bi-tag'],
        ['label' => 'Nilai', 'icon' => 'bi-cash-stack'],
        ['label' => 'Status', 'icon' => 'bi-hourglass-split'],
        ['label' => 'Aksi', 'icon' => 'bi-gear', 'class' => 'text-center'],
    ]"
>
    <!-- Table rows content -->
</x-filterable-table>
```

### 2. Finance Waiting Payment
```blade
<x-filterable-table 
    title="Waiting Payment"
    icon="bi-clock-history"
    :route="route('finance.waiting')"
    :items="$submissions"
    :categories="$categories"
    searchPlaceholder="No. Pengajuan / Nama Pengaju"
    :columns="[
        ['label' => 'No. Pengajuan', 'icon' => 'bi-hash'],
        ['label' => 'Pengaju', 'icon' => 'bi-person'],
        ['label' => 'Kategori', 'icon' => 'bi-tag'],
        ['label' => 'Nilai', 'icon' => 'bi-cash-stack'],
        ['label' => 'Aksi', 'icon' => 'bi-gear', 'class' => 'text-center'],
    ]"
>
    <!-- Table rows content -->
</x-filterable-table>
```

### 3. Finance Payment History
```blade
<x-filterable-table 
    title="Payment History"
    icon="bi-receipt"
    :route="route('finance.history')"
    :items="$payments"
    :categories="$categories"
    searchPlaceholder="No. Pembayaran / No. Pengajuan / Nama"
    :columns="[
        ['label' => 'No. Pembayaran', 'icon' => 'bi-hash'],
        ['label' => 'No. Pengajuan', 'icon' => 'bi-file-earmark'],
        ['label' => 'Status', 'icon' => 'bi-hourglass-split'],
        ['label' => 'Tanggal Bayar', 'icon' => 'bi-calendar-event'],
    ]"
>
    <!-- Table rows content -->
</x-filterable-table>
```

## Controller Setup

Semua controller harus menangani parameter filter dan pagination:

```php
public function index(): View
{
    // Ambil parameter filter dan pagination
    $perPage = request('per_page', 10);
    $search = request('search');
    $category = request('category');
    $startDate = request('start_date');
    $endDate = request('end_date');

    // Validasi perPage
    if (!in_array($perPage, [5, 10, 20])) {
        $perPage = 10;
    }

    // Query dengan filter
    $query = Model::query();

    // Filter pencarian
    if ($search) {
        $query->where('field', 'like', "%{$search}%");
    }

    // Filter kategori
    if ($category) {
        $query->where('category_id', $category);
    }

    // Filter tanggal
    if ($startDate) {
        $query->whereDate('date_field', '>=', $startDate);
    }

    if ($endDate) {
        $query->whereDate('date_field', '<=', $endDate);
    }

    // Pagination dengan append query string
    $items = $query->paginate($perPage)->appends(request()->query());

    // Ambil kategori untuk filter
    $categories = Category::orderBy('name')->get();

    return view('view.name', compact('items', 'categories'));
}
```

## Parameter Query String

Component ini menggunakan parameter query string berikut:
- `search`: String pencarian
- `category`: ID kategori yang dipilih
- `start_date`: Tanggal mulai (format: Y-m-d)
- `end_date`: Tanggal akhir (format: Y-m-d)
- `per_page`: Jumlah data per halaman (5, 10, atau 20)
- `page`: Nomor halaman saat ini

## Styling

Component sudah include styling untuk:
- Hover effect pada baris tabel
- Styling pagination Bootstrap 5
- Focus state untuk form controls
- Responsive table dengan scrollbar
- Custom styling untuk table header

Semua styling di-push ke stack `@push('styles')` sehingga tidak konflik dengan styling lainnya.

## Halaman yang Menggunakan Component

1. ✅ **Submissions Index** (`/submissions`)
   - Controller: `SubmissionController@index`
   - Filter: search (no. pengajuan), category, date range

2. ✅ **Finance Waiting Payment** (`/finance/waiting`)
   - Controller: `FinanceController@waitingPayment`
   - Filter: search (no. pengajuan / nama), category, date range

3. ✅ **Finance Payment History** (`/finance/history`)
   - Controller: `FinanceController@history`
   - Filter: search (no. pembayaran / no. pengajuan / nama), category, date range

4. ✅ **Approvals Index** (`/approvals`)
   - Controller: `ApprovalController@index`
   - Filter: search (no. pengajuan / nama), category, date range

## Halaman yang TIDAK Menggunakan Component

- ❌ **Kelola Budget** (`/finance/budgets/manage`)
  - Alasan: Memiliki desain tabel khusus dengan progress bars dan edit functionality

## Notes

- Empty state message dapat dikustomisasi dalam slot content
- Component mendukung tampilan dengan/tanpa title
- Filter section dapat dinonaktifkan dengan `showFilters="false"`
- Pagination otomatis muncul jika data lebih dari 1 halaman
- Summary info otomatis tampil jika menggunakan pagination Laravel
