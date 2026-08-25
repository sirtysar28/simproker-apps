@extends('layouts.app')

@section('title', 'Buat Pekerjaan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Buat Pekerjaan Baru</h1>
            <div class="text-muted small">Nomor pekerjaan akan digenerate otomatis (SIMPROKER-YYYY-######)</div>
        </div>
        <a href="{{ route('works.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>

    <form method="POST" action="{{ route('works.store') }}">
        @csrf
        @include('works.partials.form')
        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Pekerjaan</button>
            <a href="{{ route('works.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
