@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Daftar Stok Barang</h1>
    <a href="{{ route('stokbarang.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle me-1"></i>Tambah Stok Barang
    </a>
</div>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center">
        <i class="fas fa-check-circle me-2"></i>
        <div>
            <strong>Sukses!</strong> {{ session('success') }}
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <div>
            <strong>Error!</strong> {{ session('error') }}
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center">
        <i class="fas fa-exclamation-circle me-2"></i>
        <div>
            <strong>Terjadi Kesalahan!</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th width="60">#</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th width="120">Stok</th>
                <th width="120">Satuan</th>
                <th width="150" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stokBarangs as $item)
            <tr>
                <td>{{ ($stokBarangs->currentPage() - 1) * $stokBarangs->perPage() + $loop->iteration }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>
                    <span class="badge bg-secondary">{{ $item->kategori }}</span>
                </td>
                <td>
                    <span class="badge @if($item->stok > 10) bg-success @elseif($item->stok > 0) bg-warning @else bg-danger @endif">
                        {{ $item->stok }}
                    </span>
                </td>
                <td>{{ $item->satuan }}</td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('stokbarang.edit', $item->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                Konfirmasi Hapus
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-trash-alt text-danger fa-2x"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">Hapus Barang?</h6>
                                    <p class="mb-0 text-muted">Anda akan menghapus barang: <strong>"{{ $item->nama_barang }}"</strong></p>
                                    <p class="mb-0 text-muted">Tindakan ini tidak dapat dibatalkan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i>Batal
                            </button>
                            <form action="{{ route('stokbarang.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash me-1"></i>Ya, Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>

{{ $stokBarangs->links() }}

<style>
.alert {
    border: none;
    border-left: 4px solid;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.alert-success {
    border-left-color: #198754;
    background: linear-gradient(135deg, #d1f2eb 0%, #e8f8f5 100%);
}

.alert-danger {
    border-left-color: #dc3545;
    background: linear-gradient(135deg, #fadbd8 0%, #fdedec 100%);
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.025);
}

.btn-group .btn {
    border-radius: 4px;
    margin: 0 2px;
}

.badge {
    font-size: 0.85em;
    padding: 0.35em 0.65em;
}

.modal-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
}

.modal-content {
    border: none;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
</style>
@endsection
