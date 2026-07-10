@extends('layouts.app')
@section('title', 'Edit Pengajuan')
@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('submissions.show', $submission) }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0"><i class="bi bi-pencil me-2 text-primary"></i>Edit Pengajuan</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('submissions.update', $submission) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">No. Pengajuan</label>
                <input type="text" class="form-control" value="{{ $submission->submission_number }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (old('category_id', $submission->category_id)) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }} {{ $cat->is_po_product ? '(PO Produk)' : '' }}
                    </option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nilai Pengajuan (Rp) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                           value="{{ old('amount', $submission->amount) }}" min="1" step="0.01" required>
                </div>
                @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4" required>{{ old('description', $submission->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Lampiran</label>
                @if($submission->attachment)
                <div class="mb-2">
                    <span class="text-muted small">File saat ini: </span>
                    <a href="{{ Storage::url($submission->attachment) }}" target="_blank" class="small">
                        <i class="bi bi-paperclip"></i> Lihat Lampiran
                    </a>
                </div>
                @endif
                <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror"
                       accept=".pdf,.jpg,.jpeg,.png">
                <div class="form-text">Biarkan kosong jika tidak ingin mengganti lampiran. Format: PDF, JPG, JPEG, PNG. Maks 5 MB.</div>
                @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                </button>
                <a href="{{ route('submissions.show', $submission) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
