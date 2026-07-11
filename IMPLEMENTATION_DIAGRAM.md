# Implementation Diagram - Filterable Table Component

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                   FILTERABLE TABLE COMPONENT                    │
│            (resources/views/components/                         │
│                  filterable-table.blade.php)                    │
└─────────────────────────────────────────────────────────────────┘
                              │
                              │ Used by
                              ▼
        ┌─────────────────────────────────────────────┐
        │         PAGES USING COMPONENT               │
        └─────────────────────────────────────────────┘
                     │         │         │
        ┌────────────┼─────────┼─────────┼────────────┐
        ▼            ▼         ▼         ▼            ▼
    ┌────────┐  ┌─────────┐ ┌──────┐  ┌──────┐  ┌────────┐
    │ Staff  │  │ Finance │ │Finance│ │ SPV/  │  │(Future)│
    │Submis- │  │Waiting  │ │Payment│ │Manager│  │ Pages  │
    │sions   │  │Payment  │ │History│ │ Dir    │  │        │
    │        │  │         │ │       │ │Approval│ │        │
    └────────┘  └─────────┘ └───────┘ └───────┘  └────────┘
```

---

## Component Features Flow

```
┌──────────────────────────────────────────────────────────────┐
│                      USER INTERACTION                        │
└──────────────────────────────────────────────────────────────┘
                              │
        ┌─────────────────────┼─────────────────────┐
        ▼                     ▼                     ▼
    ┌────────┐          ┌──────────┐          ┌─────────┐
    │ Filter │          │ Category │          │  Date   │
    │ Search │          │   Drop-  │          │  Range  │
    │  Box   │          │   down   │          │  Picker │
    └────────┘          └──────────┘          └─────────┘
        │                     │                     │
        └─────────────────────┼─────────────────────┘
                              ▼
                      ┌──────────────┐
                      │ Submit Form  │
                      │  (GET with   │
                      │   params)    │
                      └──────────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │   CONTROLLER     │
                    │  - Validate      │
                    │  - Query Filter  │
                    │  - Paginate      │
                    └──────────────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │  FILTERED DATA   │
                    │   + Pagination   │
                    └──────────────────┘
                              │
                              ▼
                    ┌──────────────────┐
                    │ RENDER COMPONENT │
                    │   with Results   │
                    └──────────────────┘
```

---

## Data Flow per Page

### 1. Staff Submissions (`/submissions`)

```
User Input → SubmissionController@index → Filter & Paginate
    ↓
Search: submission_number
Category: category_id
Date: created_at (start_date to end_date)
Per Page: 5, 10, 20
    ↓
Return: $submissions (paginated), $categories
    ↓
Component: submissions/index.blade.php
    ↓
Display: 7 columns with filters
```

### 2. Finance Waiting Payment (`/finance/waiting`)

```
User Input → FinanceController@waitingPayment → Filter & Paginate
    ↓
Search: submission_number OR user.name
Category: category_id
Date: submitted_at (start_date to end_date)
Status: FIXED (STATUS_WAITING_FINANCE)
Per Page: 5, 10, 20
    ↓
Return: $submissions (paginated), $categories
    ↓
Component: finance/waiting.blade.php
    ↓
Display: 6 columns with filters
```

### 3. Finance Payment History (`/finance/history`)

```
User Input → FinanceController@history → Filter & Paginate
    ↓
Search: payment_number OR submission_number OR user.name
Category: submission.category_id
Date: payment_date (start_date to end_date)
Per Page: 5, 10, 20
    ↓
Return: $payments (paginated), $categories
    ↓
Component: finance/history.blade.php
    ↓
Display: 8 columns with filters
```

---

## Component Props Structure

```
<x-filterable-table
    title="String"              ← Page Title (optional)
    icon="bi-icon-name"         ← Bootstrap Icon
    :route="route('...')"       ← Form Action Route
    :items="$collection"        ← Paginated Data
    :categories="$categories"   ← Category Collection
    searchPlaceholder="..."     ← Search Input Hint
    :columns="[                 ← Column Definitions
        [
            'label' => 'Column Name',
            'icon' => 'bi-icon',      (optional)
            'class' => 'text-center'  (optional)
        ],
        ...
    ]"
    showFilters="true|false"    ← Toggle Filter Section (default: true)
    showSearch="true|false"     ← Toggle Search Box (default: true)
    showCategory="true|false"   ← Toggle Category Filter (default: true)
    showDateRange="true|false"  ← Toggle Date Filters (default: true)
>
    <!-- Table Body Content (slot) -->
    @forelse($items as $item)
        <tr>
            <td>{{ $item->field }}</td>
            ...
        </tr>
    @empty
        <tr><td colspan="X">Empty state</td></tr>
    @endforelse
</x-filterable-table>
```

---

## Query String Parameters

```
URL: /route?param1=value1&param2=value2...

┌─────────────────┬──────────────────┬───────────────────────────┐
│   Parameter     │      Type        │      Description          │
├─────────────────┼──────────────────┼───────────────────────────┤
│ search          │ string           │ Search query              │
│ category        │ integer          │ Category ID               │
│ start_date      │ date (Y-m-d)     │ Filter from date          │
│ end_date        │ date (Y-m-d)     │ Filter to date            │
│ per_page        │ integer (5,10,20)│ Items per page            │
│ page            │ integer          │ Current page number       │
└─────────────────┴──────────────────┴───────────────────────────┘
```

---

## Filter Logic Flow

```
                    ┌──────────────────┐
                    │   START QUERY    │
                    │ Query::query()   │
                    └──────────────────┘
                            │
                            ▼
                    ┌──────────────────┐
                    │  Base Filters    │
                    │  (role, status)  │
                    └──────────────────┘
                            │
              ┌─────────────┼─────────────┐
              ▼             ▼             ▼
        ┌──────────┐  ┌─────────┐  ┌──────────┐
        │  Search  │  │Category │  │   Date   │
        │  Filter  │  │ Filter  │  │  Range   │
        │ (LIKE)   │  │ (=)     │  │  Filter  │
        └──────────┘  └─────────┘  └──────────┘
              │             │             │
              └─────────────┼─────────────┘
                            ▼
                    ┌──────────────────┐
                    │   ORDER BY       │
                    │   (latest)       │
                    └──────────────────┘
                            │
                            ▼
                    ┌──────────────────┐
                    │    PAGINATE      │
                    │  (per_page)      │
                    └──────────────────┘
                            │
                            ▼
                    ┌──────────────────┐
                    │ APPEND QUERIES   │
                    │ (maintain state) │
                    └──────────────────┘
                            │
                            ▼
                    ┌──────────────────┐
                    │   RETURN DATA    │
                    └──────────────────┘
```

---

## Visual Component Layout

```
┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃  📊 PAGE TITLE                          [ACTION BTN]  ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛

┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃  🔍 FILTER SECTION                                     ┃
┃  ┌────────────┐ ┌──────┐ ┌────────┐ ┌────────┐ ┌───┐ ┃
┃  │ 🔍 Search  │ │📁Cat │ │📅Start │ │📅 End  │ │Per│ ┃
┃  └────────────┘ └──────┘ └────────┘ └────────┘ └───┘ ┃
┃  [Apply Filter] [Reset] [ℹ Filter Aktif]             ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛

ℹ️ Menampilkan 1-10 dari 45 data    📅 Periode: 01/01/2026 - 31/01/2026

┏━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃  TABLE HEADER                                          ┃
┠────────────────────────────────────────────────────────┨
┃  Data Row 1                                            ┃
┃  Data Row 2                                            ┃
┃  ...                                                   ┃
┃  Data Row N                                            ┃
┠────────────────────────────────────────────────────────┨
┃  📄 Halaman 1 dari 5        [◀] [1] [2] [3] [...] [▶]┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┛
```

---

## File Structure

```
expense-approval-system/
│
├── app/
│   └── Http/
│       └── Controllers/
│           ├── SubmissionController.php    ← ✅ Updated
│           └── FinanceController.php       ← ✅ Updated
│
├── resources/
│   └── views/
│       ├── components/
│       │   └── filterable-table.blade.php  ← ✅ NEW
│       │
│       ├── submissions/
│       │   └── index.blade.php             ← ✅ Updated
│       │
│       └── finance/
│           ├── waiting.blade.php           ← ✅ Updated
│           └── history.blade.php           ← ✅ Updated
│
└── Documentation/
    ├── COMPONENT_USAGE.md                  ← ✅ NEW
    ├── CHANGES_SUMMARY.md                  ← ✅ NEW
    └── IMPLEMENTATION_DIAGRAM.md           ← ✅ NEW (this file)
```

---

## Benefits of This Implementation

```
┌─────────────────────────────────────────┐
│          BEFORE                         │
├─────────────────────────────────────────┤
│ ❌ Inconsistent table designs           │
│ ❌ No filtering capabilities            │
│ ❌ Basic pagination only                │
│ ❌ Code duplication across pages        │
│ ❌ Hard to maintain                     │
│ ❌ Poor user experience                 │
└─────────────────────────────────────────┘
                  │
                  │  Implementation
                  ▼
┌─────────────────────────────────────────┐
│           AFTER                         │
├─────────────────────────────────────────┤
│ ✅ Consistent design across all pages   │
│ ✅ Advanced filtering (search, cat, date│
│ ✅ Flexible pagination (5/10/20)        │
│ ✅ Reusable component (DRY principle)   │
│ ✅ Easy to maintain & extend            │
│ ✅ Enhanced user experience             │
│ ✅ Professional look & feel             │
└─────────────────────────────────────────┘
```

---

## Testing Scenarios

### ✅ Filter Testing
```
1. Search only          → ✅ Returns matching results
2. Category only        → ✅ Returns filtered by category
3. Date range only      → ✅ Returns within date range
4. Combined filters     → ✅ Returns intersection of filters
5. No results           → ✅ Shows appropriate empty state
6. Reset filters        → ✅ Clears all filters and reloads
```

### ✅ Pagination Testing
```
1. Change per_page      → ✅ Maintains filter state
2. Navigate pages       → ✅ Maintains filter state
3. Last page            → ✅ Shows correct item count
4. Single page          → ✅ Hides pagination navigation
```

### ✅ UI Testing
```
1. Filter active badge  → ✅ Shows when filters applied
2. Empty states         → ✅ Different messages for filtered vs no data
3. Hover effects        → ✅ Smooth transitions on rows
4. Responsive           → ✅ Works on mobile/tablet/desktop
```

---

## Future Enhancement Opportunities

```
Priority Level: ⭐⭐⭐ (High) / ⭐⭐ (Medium) / ⭐ (Low)

┌────────────────────────────────┬──────────┬──────────────────┐
│ Enhancement                    │ Priority │ Complexity       │
├────────────────────────────────┼──────────┼──────────────────┤
│ Export to Excel/PDF            │ ⭐⭐⭐    │ Medium           │
│ Column sorting (click header)  │ ⭐⭐⭐    │ Medium           │
│ Advanced filters (status,      │ ⭐⭐      │ Low-Medium       │
│   amount range)                │          │                  │
│ Bulk actions (select multiple) │ ⭐⭐      │ High             │
│ Save filter preferences        │ ⭐       │ Medium           │
│ Quick filter buttons           │ ⭐       │ Low              │
│   (Today, This Week, etc.)     │          │                  │
│ Column visibility toggle       │ ⭐       │ Medium           │
└────────────────────────────────┴──────────┴──────────────────┘
```

---

## Conclusion

This implementation successfully standardizes all data table designs across the application while providing:
- ✅ Reusable, maintainable component
- ✅ Consistent user experience
- ✅ Advanced filtering capabilities
- ✅ Flexible pagination
- ✅ Professional appearance
- ✅ Easy to extend for future pages

**Status**: ✅ COMPLETE and READY for PRODUCTION
