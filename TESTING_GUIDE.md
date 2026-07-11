# Testing Guide - Filterable Table Component

## Pre-Testing Setup

### 1. Clear All Caches
```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### 2. Verify Component Exists
```bash
dir resources\views\components\filterable-table.blade.php
```

### 3. Start Development Server
```bash
php artisan serve
```

---

## Testing Checklist

### ✅ Page 1: Staff Submissions (`/submissions`)

#### Access Test
- [ ] Navigate to `/submissions`
- [ ] Page loads without errors
- [ ] Title shows "Pengajuan Saya"
- [ ] "Buat Pengajuan" button is visible

#### Filter Section Test
- [ ] Filter card is visible
- [ ] Search box shows placeholder "No. Pengajuan"
- [ ] Category dropdown shows all categories
- [ ] Start Date input is present
- [ ] End Date input is present
- [ ] Per Page dropdown shows 5, 10, 20 options
- [ ] "Terapkan Filter" button is visible
- [ ] "Reset" button is visible

#### Search Functionality
- [ ] Enter submission number → Click "Terapkan Filter"
- [ ] Results show only matching submission numbers
- [ ] "Filter Aktif" badge appears
- [ ] Click "Reset" → All data shown again

#### Category Filter
- [ ] Select a category → Submit
- [ ] Results show only selected category
- [ ] "Filter Aktif" badge appears
- [ ] Pagination maintains category selection when changing pages

#### Date Range Filter
- [ ] Set start_date only → Results filtered from that date
- [ ] Set end_date only → Results filtered up to that date
- [ ] Set both dates → Results within date range
- [ ] Date summary shows: "Periode: DD/MM/YYYY s/d DD/MM/YYYY"

#### Combined Filters
- [ ] Apply search + category + date range
- [ ] All filters work together (intersection)
- [ ] "Filter Aktif" badge shows
- [ ] Reset clears all filters

#### Pagination Test
- [ ] Change per_page to 5 → Shows 5 items
- [ ] Change per_page to 10 → Shows 10 items
- [ ] Change per_page to 20 → Shows 20 items
- [ ] Per page change preserves active filters
- [ ] Navigate to page 2 → Filters maintained
- [ ] Page info shows: "Halaman X dari Y"
- [ ] Summary shows: "Menampilkan X-Y dari Z data"

#### Table Display
- [ ] All 7 columns are visible:
  - [ ] No. Pengajuan (blue, semibold)
  - [ ] Kategori (badge)
  - [ ] Nilai (green, formatted)
  - [ ] Status (colored badge)
  - [ ] Tanggal Buat (with time)
  - [ ] Tanggal Submit (with time or dash)
  - [ ] Aksi (Detail + Edit button for drafts)

#### Empty States
- [ ] Apply filter with no results
- [ ] Shows "Tidak ada data yang sesuai dengan filter"
- [ ] Shows "Reset Filter" button
- [ ] If no data at all: "Belum ada pengajuan"

#### UI/UX
- [ ] Hover on table rows → Background changes smoothly
- [ ] Icons display correctly throughout
- [ ] Responsive on mobile/tablet
- [ ] No console errors

---

### ✅ Page 2: Finance Waiting Payment (`/finance/waiting`)

#### Access Test
- [ ] Login as Finance user
- [ ] Navigate to `/finance/waiting`
- [ ] Page loads without errors
- [ ] Title shows "Waiting Payment"

#### Filter Section Test
- [ ] Filter card is visible
- [ ] Search box shows placeholder "No. Pengajuan / Nama Pengaju"
- [ ] Category dropdown shows all categories
- [ ] Date filters present
- [ ] Per Page dropdown present

#### Search Functionality
- [ ] Search by submission number → Works
- [ ] Search by pengaju name → Works
- [ ] Partial search works (LIKE query)

#### Category & Date Filters
- [ ] Category filter works
- [ ] Date range filters work (based on submitted_at)
- [ ] Combined filters work

#### Pagination Test
- [ ] Per page selection works (5, 10, 20)
- [ ] Filters maintained when changing pages
- [ ] Page navigation works

#### Table Display
- [ ] All 6 columns are visible:
  - [ ] No. Pengajuan (blue, semibold)
  - [ ] Pengaju (with circular icon avatar)
  - [ ] Kategori (badge)
  - [ ] Nilai (green, formatted)
  - [ ] Tanggal Submit (with time)
  - [ ] Aksi ("Proses" button)

#### Empty States
- [ ] Filter with no results shows appropriate message
- [ ] No data shows: "Tidak ada pengajuan yang menunggu pembayaran"

#### UI/UX
- [ ] User avatars display correctly
- [ ] Hover effects work
- [ ] Responsive design
- [ ] No errors

---

### ✅ Page 3: Finance Payment History (`/finance/history`)

#### Access Test
- [ ] Login as Finance user
- [ ] Navigate to `/finance/history`
- [ ] Page loads without errors
- [ ] Title shows "Payment History"

#### Filter Section Test
- [ ] Filter card is visible
- [ ] Search box shows placeholder "No. Pembayaran / No. Pengajuan / Nama"
- [ ] Category dropdown shows all categories
- [ ] Date filters present
- [ ] Per Page dropdown present

#### Search Functionality
- [ ] Search by payment_number → Works
- [ ] Search by submission_number → Works
- [ ] Search by user name → Works
- [ ] Partial search works

#### Category & Date Filters
- [ ] Category filter works (via submission relationship)
- [ ] Date range filters work (based on payment_date)
- [ ] Combined filters work

#### Pagination Test
- [ ] Per page selection works
- [ ] Filters maintained when changing pages
- [ ] Page navigation works

#### Table Display
- [ ] All 8 columns are visible:
  - [ ] No. Pembayaran (blue, semibold)
  - [ ] No. Pengajuan (semibold)
  - [ ] Pengaju (with circular icon avatar)
  - [ ] Kategori (badge)
  - [ ] Jumlah (green for Paid, red for Rejected)
  - [ ] Status (badge with icon - check or x)
  - [ ] Diproses oleh (with circular icon avatar)
  - [ ] Tanggal Bayar (with time)

#### Color Coding
- [ ] Paid status: Green badge, green amount
- [ ] Rejected status: Red badge, red amount
- [ ] Icons in badges (check-circle, x-circle)

#### Empty States
- [ ] Filter with no results shows appropriate message
- [ ] No data shows: "Belum ada riwayat pembayaran"

#### UI/UX
- [ ] User avatars display correctly (2 types: pengaju and finance)
- [ ] Status badges with icons display correctly
- [ ] Hover effects work
- [ ] Responsive design
- [ ] No errors

---

## Performance Testing

### Load Time
- [ ] All pages load in < 2 seconds
- [ ] Filter submission is instant
- [ ] Pagination navigation is smooth

### Query Efficiency
- [ ] Check Laravel Debugbar for query count
- [ ] No N+1 query problems
- [ ] Eager loading works correctly

### Browser Compatibility
- [ ] Chrome ✅
- [ ] Firefox ✅
- [ ] Edge ✅
- [ ] Safari ✅

---

## Regression Testing

### Ensure Existing Features Still Work
- [ ] Create new submission → Works
- [ ] Edit draft submission → Works
- [ ] Submit submission → Works
- [ ] View submission details → Works
- [ ] Approval flow → Works
- [ ] Finance process payment → Works
- [ ] Budget management → Works (NOT using component)

---

## Edge Cases

### Empty Data
- [ ] No submissions at all → Shows proper empty state
- [ ] No categories → Category filter not shown (handled gracefully)
- [ ] Single page of data → Pagination hidden

### Filter Edge Cases
- [ ] Invalid per_page value → Defaults to 10
- [ ] Invalid date format → Handled gracefully
- [ ] Future dates → No results shown
- [ ] end_date before start_date → User responsibility

### Pagination Edge Cases
- [ ] Last page with partial data → Shows correctly
- [ ] Navigate beyond last page → Laravel handles
- [ ] Per page change on last page → Adjusts correctly

### Search Edge Cases
- [ ] Special characters in search → Works
- [ ] Empty search → Shows all results
- [ ] Very long search string → Truncated appropriately
- [ ] Case sensitivity → Case-insensitive (LIKE)

---

## Security Testing

### Authorization
- [ ] Staff cannot access Finance pages
- [ ] Finance cannot edit submissions
- [ ] Each role sees only their data

### Input Validation
- [ ] SQL injection attempts → Prevented (Eloquent)
- [ ] XSS attempts in search → Escaped properly
- [ ] CSRF protection → Works on all forms

---

## Mobile Responsiveness

### Phone (< 768px)
- [ ] Filter inputs stack vertically
- [ ] Table scrolls horizontally
- [ ] Buttons are touch-friendly
- [ ] Text is readable

### Tablet (768px - 1024px)
- [ ] Layout adjusts appropriately
- [ ] All features accessible
- [ ] Good use of space

### Desktop (> 1024px)
- [ ] Optimal layout
- [ ] All features visible
- [ ] Professional appearance

---

## Accessibility Testing

### Keyboard Navigation
- [ ] Can tab through all form inputs
- [ ] Can submit form with Enter key
- [ ] Can use keyboard for pagination

### Screen Reader
- [ ] Icons have appropriate labels
- [ ] Form labels are associated correctly
- [ ] Empty states are announced

### Color Contrast
- [ ] Text is readable on all backgrounds
- [ ] Status badges have sufficient contrast
- [ ] Links are distinguishable

---

## Final Verification

### Code Quality
- [ ] No PHP errors
- [ ] No JavaScript console errors
- [ ] No browser warnings
- [ ] Laravel Debugbar shows green

### Documentation
- [ ] COMPONENT_USAGE.md is accurate
- [ ] CHANGES_SUMMARY.md is complete
- [ ] IMPLEMENTATION_DIAGRAM.md is helpful
- [ ] Code comments are clear

### Git Status
- [ ] All changes committed
- [ ] Commit messages are descriptive
- [ ] No sensitive data committed
- [ ] Branch is ready for merge/review

---

## Known Issues / Limitations

### Current Limitations
- ❌ No export functionality (future enhancement)
- ❌ No column sorting by header click (future enhancement)
- ❌ No saved filter preferences (future enhancement)
- ❌ No bulk actions (future enhancement)

### Not Bugs (Expected Behavior)
- ✅ Budget management page uses different design (by design)
- ✅ Approval page already had filters (reference design)
- ✅ Date filters are inclusive (expected)
- ✅ Search is case-insensitive (expected)

---

## Test Results Summary

Date: ___________
Tester: ___________

| Page | Pass | Fail | Notes |
|------|------|------|-------|
| Submissions Index | ☐ | ☐ | |
| Finance Waiting | ☐ | ☐ | |
| Finance History | ☐ | ☐ | |

### Overall Status: ☐ PASS  ☐ FAIL

### Issues Found:
1. ___________________________________________
2. ___________________________________________
3. ___________________________________________

### Recommendations:
1. ___________________________________________
2. ___________________________________________
3. ___________________________________________

---

## Approval Sign-off

- [ ] Developer: _____________ Date: _______
- [ ] QA Tester: _____________ Date: _______
- [ ] Project Manager: _____________ Date: _______

**Status**: ☐ READY FOR PRODUCTION  ☐ NEEDS REVISION
