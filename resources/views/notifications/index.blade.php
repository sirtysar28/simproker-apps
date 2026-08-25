@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="page-title mb-0">Notifikasi</h1>
            <div class="text-muted small">{{ $notifications->total() }} notifikasi</div>
        </div>
        <form method="POST" action="{{ route('notifications.mark-all-read') }}">
            @csrf
            <button class="btn btn-outline-primary btn-sm"><i class="bi bi-check2-all me-1"></i>Tandai semua dibaca</button>
        </form>
    </div>

    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($notifications as $n)
                <a href="{{ route('notifications.read', $n->id) }}" class="list-group-item list-group-item-action {{ is_null($n->read_at) ? 'notification-item unread' : '' }}">
                    <div class="d-flex gap-3 align-items-start py-1">
                        <div class="fs-4 text-{{ $n->data['color'] ?? 'primary' }}">
                            <i class="bi {{ $n->data['icon'] ?? 'bi-bell' }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-600">{{ $n->data['title'] ?? 'Notifikasi' }}</span>
                                <small class="text-muted text-nowrap">{{ $n->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="small text-muted">{{ $n->data['message'] ?? '' }}</div>
                        </div>
                        @if (is_null($n->read_at))
                            <span class="badge bg-primary rounded-circle p-1 mt-1"><span class="visually-hidden">baru</span></span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="list-group-item text-center text-muted py-5">
                    <i class="bi bi-bell-slash d-block fs-1 mb-2"></i>
                    Tidak ada notifikasi
                </div>
            @endforelse
        </div>
        @if ($notifications->hasPages())
            <div class="card-footer bg-white py-2">{{ $notifications->links() }}</div>
        @endif
    </div>
@endsection
