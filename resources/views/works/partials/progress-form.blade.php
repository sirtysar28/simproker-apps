{{-- Form update progress dengan GPS + foto (mobile friendly) --}}
<form method="POST" action="{{ route('works.progress', $work) }}" enctype="multipart/form-data" class="bg-light rounded-3 p-3 mb-3">
    @csrf
    <div class="text-xs fw-600 text-muted mb-2">UPDATE PROGRESS SAAT INI: {{ $work->progress }}%</div>
    <div class="row g-2">
        <div class="col-12">
            <label class="form-label small fw-600">Progress Baru (%)</label>
            <div class="d-flex align-items-center gap-2">
                <input type="range" min="{{ $work->status->value === 'ditolak' ? 0 : $work->progress }}" max="100" value="{{ max($work->progress, 0) }}"
                       class="form-range flex-grow-1" id="progressRange" name="progress"
                       oninput="document.getElementById('progressValue').textContent=this.value+'%'"
                       {{ $work->status->value === 'menunggu_verifikasi' ? 'disabled' : '' }}>
                <span id="progressValue" class="fw-bold text-primary" style="min-width:48px">{{ $work->progress }}%</span>
            </div>
        </div>
        <div class="col-12">
            <label class="form-label small fw-600">Catatan</label>
            <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="cth: Instalasi kabel utama selesai, saat ini testing koneksi"></textarea>
        </div>
        <div class="col-md-5">
            <label class="form-label small fw-600">Foto (opsional)</label>
            <input type="file" name="photo" class="form-control form-control-sm" accept="image/*" onchange="spPreviewImage(this, 'progressPreview')">
            <img id="progressPreview" src="" class="img-fluid rounded mt-2" style="display:none; max-height: 140px;">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-600">Kategori Foto</label>
            <select name="photo_category" class="form-select form-select-sm">
                <option value="BEFORE">Sebelum (Before)</option>
                <option value="PROGRESS" selected>Proses</option>
                <option value="AFTER">Setelah (After)</option>
                <option value="OTHER">Lainnya</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-600">Lokasi GPS</label>
            <button type="button" onclick="spGetLocation(this, 'pLat', 'pLng', 'pAcc', 'pGpsBox')" class="btn btn-outline-primary btn-sm w-100">
                <i class="bi bi-crosshair me-1"></i>Ambil
            </button>
        </div>
        <input type="hidden" name="latitude" id="pLat">
        <input type="hidden" name="longitude" id="pLng">
        <input type="hidden" name="accuracy" id="pAcc">
        <div class="col-12">
            <div class="gps-box" id="pGpsBox"><i class="bi bi-geo text-muted"></i> Lokasi GPS belum diambil (opsional, direkomendasikan)</div>
        </div>
        <div class="col-12 text-end">
            <button class="btn btn-primary btn-sm" {{ $work->status->value === 'menunggu_verifikasi' ? 'disabled' : '' }}>
                <i class="bi bi-save me-1"></i>SIMPAN UPDATE
            </button>
        </div>
    </div>
</form>
