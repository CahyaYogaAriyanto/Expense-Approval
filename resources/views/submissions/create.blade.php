@extends('layouts.app')
@section('title', 'Buat Pengajuan')

@push('styles')
<style>
    .file-drop-area {
        border: 2px dashed #dee2e6; border-radius: 8px; padding: 24px;
        text-align: center; cursor: pointer; transition: border-color .2s, background .2s;
    }
    .file-drop-area:hover, .file-drop-area.drag-over { border-color: #0d6efd; background: #f0f6ff; }
    .file-item { display: flex; align-items: center; gap: 8px; padding: 6px 10px;
                 background: #f8f9fa; border-radius: 6px; margin-bottom: 6px; }
    .file-item .file-name { flex: 1; font-size: .85rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .file-item .remove-file { cursor: pointer; color: #dc3545; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('submissions.index') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Buat Pengajuan Baru</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('submissions.store') }}" enctype="multipart/form-data" id="submissionForm">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                           value="{{ old('amount') }}" min="1" step="1" placeholder="0" required>
                </div>
                @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4" placeholder="Jelaskan keperluan pengajuan..." required>{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Multi-file Upload --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Lampiran <span class="text-muted small fw-normal">(maks. 5 file, @5MB, format: PDF/JPG/PNG)</span>
                </label>
                <div class="file-drop-area" id="dropArea" onclick="document.getElementById('fileInput').click()">
                    <i class="bi bi-cloud-upload fs-3 text-muted mb-2 d-block"></i>
                    <p class="mb-0 text-muted small">Klik atau drag & drop file ke sini</p>
                    <p class="text-muted" style="font-size:.75rem;">PDF, JPG, JPEG, PNG &bull; Maks 5 MB per file &bull; Maks 5 file</p>
                </div>
                <input type="file" id="fileInput" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png"
                       class="d-none @error('attachments') is-invalid @enderror @error('attachments.*') is-invalid @enderror">

                <div id="fileList" class="mt-2"></div>

                @error('attachments')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
                @error('attachments.*')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Simpan sebagai Draft
                </button>
                <a href="{{ route('submissions.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const dropArea  = document.getElementById('dropArea');
    const fileInput = document.getElementById('fileInput');
    const fileList  = document.getElementById('fileList');
    let   selectedFiles = [];

    // Drag & drop events
    ['dragenter','dragover'].forEach(e => dropArea.addEventListener(e, ev => { ev.preventDefault(); dropArea.classList.add('drag-over'); }));
    ['dragleave','drop'].forEach(e => dropArea.addEventListener(e, ev => { ev.preventDefault(); dropArea.classList.remove('drag-over'); }));
    dropArea.addEventListener('drop', ev => addFiles(ev.dataTransfer.files));
    fileInput.addEventListener('change', () => addFiles(fileInput.files));

    function addFiles(newFiles) {
        Array.from(newFiles).forEach(f => {
            if (selectedFiles.length >= 5) { alert('Maksimal 5 file.'); return; }
            if (f.size > 5 * 1024 * 1024)  { alert(`File "${f.name}" melebihi 5 MB.`); return; }
            selectedFiles.push(f);
        });
        renderList();
        syncInput();
    }

    function renderList() {
        fileList.innerHTML = '';
        selectedFiles.forEach((f, i) => {
            const icon = f.type.includes('pdf') ? 'bi-file-earmark-pdf text-danger' : 'bi-file-earmark-image text-primary';
            const size = f.size >= 1048576 ? (f.size/1048576).toFixed(2)+' MB' : (f.size/1024).toFixed(0)+' KB';
            const item = document.createElement('div');
            item.className = 'file-item';
            item.innerHTML = `<i class="bi ${icon} fs-5"></i>
                <span class="file-name">${f.name}</span>
                <span class="text-muted small me-2">${size}</span>
                <i class="bi bi-x-circle-fill remove-file" onclick="removeFile(${i})"></i>`;
            fileList.appendChild(item);
        });
    }

    function syncInput() {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;
    }

    window.removeFile = function(i) {
        selectedFiles.splice(i, 1);
        renderList();
        syncInput();
    };
})();
</script>
@endpush
