@extends('layouts.app')
@section('title', 'Edit Pengajuan')

@push('styles')
<style>
    .file-drop-area {
        border: 2px dashed #dee2e6; border-radius: 8px; padding: 20px;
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
    <a href="{{ route('submissions.show', $submission) }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0"><i class="bi bi-pencil me-2 text-primary"></i>Edit Pengajuan</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('submissions.update', $submission) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">No. Pengajuan</label>
                <input type="text" class="form-control bg-light" value="{{ $submission->submission_number }}" disabled>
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
                           value="{{ old('amount', $submission->amount) }}" min="1" step="1" required>
                </div>
                @error('amount')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4" required>{{ old('description', $submission->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Existing Attachments --}}
            @if($submission->attachments->count())
            <div class="mb-3">
                <label class="form-label fw-semibold">Lampiran Tersimpan</label>
                @foreach($submission->attachments as $att)
                <div class="file-item">
                    <i class="bi {{ str_contains($att->mime_type, 'pdf') ? 'bi-file-earmark-pdf text-danger' : 'bi-file-earmark-image text-primary' }} fs-5"></i>
                    <span class="file-name">{{ $att->original_name }}</span>
                    <span class="text-muted small me-2">{{ $att->file_size_human }}</span>
                    <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2 me-1">
                        <i class="bi bi-eye"></i>
                    </a>
                    <form method="POST"
                          action="{{ route('submissions.attachments.delete', [$submission, $att]) }}"
                          onsubmit="return confirm('Hapus lampiran ini?')"
                          style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Add New Files --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Tambah Lampiran
                    <span class="text-muted small fw-normal">(maks. 5 file total, PDF/JPG/PNG, @5MB)</span>
                </label>
                <div class="file-drop-area" id="dropArea" onclick="document.getElementById('fileInput').click()">
                    <i class="bi bi-cloud-upload fs-3 text-muted mb-2 d-block"></i>
                    <p class="mb-0 text-muted small">Klik atau drag & drop file ke sini</p>
                </div>
                <input type="file" id="fileInput" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="d-none">
                <div id="fileList" class="mt-2"></div>
                @error('attachments.*')
                <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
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

@push('scripts')
<script>
(function () {
    const dropArea  = document.getElementById('dropArea');
    const fileInput = document.getElementById('fileInput');
    const fileList  = document.getElementById('fileList');
    let   selectedFiles = [];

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
        renderList(); syncInput();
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
        renderList(); syncInput();
    };
})();
</script>
@endpush
