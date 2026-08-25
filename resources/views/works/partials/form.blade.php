<div class="card">
    <div class="card-header py-3"><i class="bi bi-card-checklist me-2 text-primary"></i>Informasi Pekerjaan</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label small fw-600">Judul Pekerjaan <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title', $work->title) }}" class="form-control" placeholder="cth: Perbaikan Jaringan Area A" required>
                @error('title')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-600">Prioritas <span class="text-danger">*</span></label>
                <select name="priority" class="form-select" required>
                    @foreach ($priorities as $value => $label)
                        <option value="{{ $value }}" {{ old('priority', $work->priority?->value) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label small fw-600">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Deskripsi detail pekerjaan...">{{ old('description', $work->description) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-600">Jenis Pekerjaan <span class="text-danger">*</span></label>
                <select name="work_type_id" class="form-select" required>
                    <option value="">- Pilih -</option>
                    @foreach ($workTypes as $t)
                        <option value="{{ $t->id }}" {{ old('work_type_id', $work->work_type_id) == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
                @error('work_type_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-600">Divisi <span class="text-danger">*</span></label>
                <select name="department_id" class="form-select" required>
                    <option value="">- Pilih -</option>
                    @foreach ($departments as $d)
                        <option value="{{ $d->id }}" {{ old('department_id', $work->department_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
                @error('department_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-600">Wilayah</label>
                <select name="region_id" class="form-select">
                    <option value="">- Pilih -</option>
                    @foreach ($regions as $r)
                        <option value="{{ $r->id }}" {{ old('region_id', $work->region_id) == $r->id ? 'selected' : '' }}>{{ $r->city }} ({{ $r->province }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-600">PIC / Pelaksana</label>
                <select name="pic_user_id" class="form-select">
                    <option value="">- Belum ditugaskan -</option>
                    @foreach ($pics as $p)
                        <option value="{{ $p->id }}" {{ old('pic_user_id', $work->pic_user_id) == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ $p->position ?? 'PIC' }})</option>
                    @endforeach
                </select>
                <div class="form-text small">Jika dipilih, pekerjaan otomatis berstatus <b>Ditugaskan</b> dan PIC menerima notifikasi.</div>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-600">Target Mulai</label>
                <input type="date" name="start_date" value="{{ old('start_date', $work->start_date?->format('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-600">Target Selesai</label>
                <input type="date" name="target_date" value="{{ old('target_date', $work->target_date?->format('Y-m-d')) }}" class="form-control">
                @error('target_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header py-3"><i class="bi bi-geo-alt me-2 text-primary"></i>Lokasi Pekerjaan</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-600">Nama Lokasi</label>
                <input type="text" name="location_name" value="{{ old('location_name', $work->location_name) }}" class="form-control" placeholder="cth: Gedung A Lt.3">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-600">Alamat Lengkap</label>
                <input type="text" name="address" value="{{ old('address', $work->address) }}" class="form-control" placeholder="Alamat lengkap lokasi pekerjaan">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-600">Latitude</label>
                <input type="number" step="any" name="latitude" value="{{ old('latitude', $work->latitude) }}" class="form-control" placeholder="-6.2416">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-600">Longitude</label>
                <input type="number" step="any" name="longitude" value="{{ old('longitude', $work->longitude) }}" class="form-control" placeholder="106.8009">
            </div>
            <div class="col-12">
                <div class="gps-box">
                    <i class="bi bi-info-circle text-primary"></i>
                    Koordinat lokasi digunakan untuk peta monitoring &amp; pembuktian keberadaan PIC di lokasi (check-in/out).
                    Isi latitude/longitude untuk menampilkan pekerjaan di peta.
                </div>
            </div>
        </div>
    </div>
</div>
