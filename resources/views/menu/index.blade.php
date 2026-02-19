@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Daftar Menu</h1>
    <a href="{{ route('menu.create') }}" class="btn btn-primary">Tambah Menu Baru</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    @foreach ($menus as $menu)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="card-title">{{ $menu->nama_menu }}</h5>
                    <span class="badge bg-{{ $menu->tersedia ? 'success' : 'danger' }}">
                        {{ $menu->tersedia ? 'Tersedia' : 'Tidak Tersedia' }}
                    </span>
                </div>
                <h6 class="card-subtitle mb-2 text-muted">{{ $menu->kategori }}</h6>
                <p class="card-text text-muted">{{ $menu->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                <p class="h5 text-success fw-bold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>

                @if($menu->bahanBaku->count() > 0)
                <div class="mt-3">
                    <h6 class="fw-bold mb-2">Bahan Baku:</h6>
                    <div class="bg-light p-2 rounded">
                        @foreach ($menu->bahanBaku as $bahan)
                        <div class="small text-muted">
                            • {{ $bahan->nama_barang }}: {{ $bahan->pivot->jumlah }} {{ $bahan->pivot->satuan }}
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer bg-transparent">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group" role="group">
                        <a href="{{ route('menu.show', $menu->id) }}" class="btn btn-outline-info btn-sm" title="Lihat">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-outline-warning btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm" title="Hapus"
                                data-bs-toggle="modal" data-bs-target="#deleteModal{{ $menu->id }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>

                    <form action="{{ route('menu.toggle-tersedia', $menu->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-{{ $menu->tersedia ? 'outline-warning' : 'outline-success' }} btn-sm">
                            <i class="fas {{ $menu->tersedia ? 'fa-times' : 'fa-check' }} me-1"></i>
                            {{ $menu->tersedia ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal{{ $menu->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $menu->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel{{ $menu->id }}">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-danger rounded-circle p-2 me-3">
                            <i class="fas fa-exclamation-triangle text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Apakah Anda yakin ingin menghapus menu ini?</h6>
                            <p class="text-muted mb-0"><strong>{{ $menu->nama_menu }}</strong> - Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <p class="text-danger small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{ $menus->links() }}

<!-- Add Bootstrap Icons CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
.card {
    transition: transform 0.2s ease-in-out;
    border: 1px solid #e9ecef;
}

.card:hover {
    transform: translateY(-2px);
}

.btn-group .btn {
    border-radius: 0.375rem !important;
    margin-right: 2px;
}

.btn-group .btn:first-child {
    border-top-left-radius: 0.375rem !important;
    border-bottom-left-radius: 0.375rem !important;
}

.btn-group .btn:last-child {
    border-top-right-radius: 0.375rem !important;
    border-bottom-right-radius: 0.375rem !important;
    margin-right: 0;
}

.badge {
    font-size: 0.75em;
}
</style>
@endsection
