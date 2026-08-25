@extends('layouts.app')

@section('title', 'Edit Pekerjaan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Edit Pekerjaan</h1>
            <div class="work-number">{{ $work->work_number }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('works.show', $work) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye me-1"></i>Detail</a>
            <a href="{{ route('works.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>

    <form method="POST" action="{{ route('works.update', $work) }}">
        @csrf @method('PUT')
        @include('works.partials.form')
        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
            <a href="{{ route('works.show', $work) }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
