@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pesanan - Meja</h1>
        <div>
            <a href="{{ route('meja.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Meja
            </a>
            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-receipt me-2"></i>Lihat Transaksi
            </a>
        </div>
    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show alert-professional" role="alert">
        <div class="d-flex align-items-center">
            <div class="alert-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="alert-content">
                <h6 class="alert-title">Sukses!</h6>
                <p class="alert-message mb-0">{{ session('success') }}</p>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show alert-professional" role="alert">
        <div class="d-flex align-items-center">
            <div class="alert-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="alert-content">
                <h6 class="alert-title">Error!</h6>
                <p class="alert-message mb-0">{{ session('error') }}</p>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    <div class="row" id="meja-container">
        @foreach($mejas as $meja)
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <div class="card meja-card h-100 shadow-sm border-{{ $meja->status == 'tersedia' ? 'success' : 'warning' }}">
                <div class="card-header bg-{{ $meja->status == 'tersedia' ? 'success' : 'warning' }} text-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-table me-2"></i>{{ $meja->nomor_meja }}
                    </h5>
                    <span class="badge bg-white text-{{ $meja->status == 'tersedia' ? 'success' : 'warning' }} fs-6">
                        {{ $meja->status == 'tersedia' ? 'Kosong' : 'Terpakai' }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">
                            <i class="fas fa-users me-1"></i>
                            Kapasitas: {{ $meja->kapasitas }} orang
                        </span>
                    </div>

                    @if($meja->status == 'terpakai')
                    <div class="pesanan-aktif">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="fas fa-clipboard-list me-2"></i>Pesanan Aktif
                        </h6>
                        <div class="pesanan-list mb-3" style="max-height: 200px; overflow-y: auto;">
                            @foreach($meja->pesanan_aktif as $index => $pesanan)
                            <div class="pesanan-item border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-semibold">{{ $pesanan['nama_menu'] }}</h6>
                                        <small class="text-muted">{{ $pesanan['quantity'] }} x Rp {{ number_format($pesanan['harga_satuan'], 0, ',', '.') }}</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-primary mb-1">Rp {{ number_format($pesanan['subtotal'], 0, ',', '.') }}</div>
                                        <button class="btn btn-sm btn-outline-danger hapus-pesanan"
                                                data-meja-id="{{ $meja->id }}"
                                                data-index="{{ $index }}"
                                                data-pesanan-nama="{{ $pesanan['nama_menu'] }}"
                                                title="Hapus pesanan">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="total-section bg-light p-3 rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-dark">Total:</strong>
                                <strong class="text-success fs-5">Rp {{ number_format($meja->total_sementara, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-table fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Meja tersedia</p>
                    </div>
                    @endif
                </div>
                <div class="card-footer bg-white border-top-0 pt-3">
                    @if($meja->status == 'tersedia')
                    <button class="btn btn-success w-100 py-2 fw-semibold"
                            data-bs-toggle="modal"
                            data-bs-target="#pesanModal"
                            data-meja-id="{{ $meja->id }}"
                            data-meja-nomor="{{ $meja->nomor_meja }}">
                        <i class="fas fa-utensils me-2"></i>Pesan Sekarang
                    </button>
                    <button class="btn btn-outline-danger btn-sm w-100 mt-2 hapus-meja"
                            data-meja-id="{{ $meja->id }}"
                            data-meja-nomor="{{ $meja->nomor_meja }}">
                        <i class="fas fa-trash me-1"></i>Hapus Meja
                    </button>
                    @else
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#tambahPesananModal"
                                data-meja-id="{{ $meja->id }}">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Pesanan
                        </button>
                        <div class="btn-group">
                            <button class="btn btn-info"
                                    data-bs-toggle="modal"
                                    data-bs-target="#pindahModal"
                                    data-meja-id="{{ $meja->id }}"
                                    data-meja-nomor="{{ $meja->nomor_meja }}">
                                <i class="fas fa-exchange-alt me-2"></i>Pindah
                            </button>
                            <button class="btn btn-success bayar-meja"
                                    data-meja-id="{{ $meja->id }}"
                                    data-meja-nomor="{{ $meja->nomor_meja }}"
                                    data-total="{{ $meja->total_sementara }}">
                                <i class="fas fa-cash-register me-2"></i>Bayar
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Modal Pesan -->
<div class="modal fade" id="pesanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-utensils me-2"></i>
                    Pesan Meja <span id="modal-meja-nomor" class="fw-bold"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-pesan">
                    <input type="hidden" id="meja-id-pesan" name="meja_id">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Menu</label>
                                <select class="form-select form-select-lg" id="menu-select-pesan" name="menu_id" required>
                                    <option value="">-- Pilih Menu --</option>
                                    @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}" data-harga="{{ $menu->harga }}">
                                        {{ $menu->nama_menu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Quantity</label>
                                <input type="number" class="form-control form-control-lg" name="quantity" value="1" min="1" required>
                            </div>
                        </div>
                    </div>
                    <div class="selected-menu-info bg-light p-3 rounded d-none" id="menu-info">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Menu:</strong> <span id="menu-nama"></span>
                            </div>
                            <div class="col-md-3">
                                <strong>Harga:</strong> <span id="menu-harga"></span>
                            </div>
                            <div class="col-md-3">
                                <strong>Subtotal:</strong> <span id="menu-subtotal" class="text-success fw-bold"></span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-primary" id="btn-pesan">
                    <i class="fas fa-check me-2"></i>Konfirmasi Pesanan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Pesanan -->
<div class="modal fade" id="tambahPesananModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>
                    Tambah Pesanan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-tambah-pesanan">
                    <input type="hidden" id="meja-id-tambah" name="meja_id">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Menu</label>
                                <select class="form-select form-select-lg" id="menu-select-tambah" name="menu_id" required>
                                    <option value="">-- Pilih Menu --</option>
                                    @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}" data-harga="{{ $menu->harga }}">
                                        {{ $menu->nama_menu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Quantity</label>
                                <input type="number" class="form-control form-control-lg" name="quantity" value="1" min="1" required>
                            </div>
                        </div>
                    </div>
                    <div class="selected-menu-info bg-light p-3 rounded d-none" id="menu-info-tambah">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Menu:</strong> <span id="menu-nama-tambah"></span>
                            </div>
                            <div class="col-md-3">
                                <strong>Harga:</strong> <span id="menu-harga-tambah"></span>
                            </div>
                            <div class="col-md-3">
                                <strong>Subtotal:</strong> <span id="menu-subtotal-tambah" class="text-success fw-bold"></span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-warning" id="btn-tambah-pesanan">
                    <i class="fas fa-plus me-2"></i>Tambah Pesanan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pindah Meja -->
<div class="modal fade" id="pindahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exchange-alt me-2"></i>
                    Pindah Meja <span id="modal-pindah-dari" class="fw-bold"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-pindah">
                    <input type="hidden" id="meja-id-pindah" name="meja_id">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Pindah ke Meja</label>
                        <select class="form-select form-select-lg" id="meja-tujuan-select" name="meja_tujuan_id" required>
                            <option value="">-- Pilih Meja Tujuan --</option>
                            @foreach($mejas->where('status', 'tersedia') as $mejaTujuan)
                            <option value="{{ $mejaTujuan->id }}">Meja {{ $mejaTujuan->nomor_meja }} (Kapasitas: {{ $mejaTujuan->kapasitas }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Semua pesanan akan dipindahkan ke meja tujuan.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-info" id="btn-pindah">
                    <i class="fas fa-exchange-alt me-2"></i>Konfirmasi Pindah
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Pesanan -->
<div class="modal fade" id="konfirmasiHapusPesananModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-trash me-2"></i>
                    Konfirmasi Hapus Pesanan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus pesanan <strong id="pesanan-nama-hapus"></strong>?</p>
                <p class="text-muted">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" id="btn-konfirmasi-hapus-pesanan">
                    <i class="fas fa-trash me-2"></i>Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Meja -->
<div class="modal fade" id="konfirmasiHapusMejaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-trash me-2"></i>
                    Konfirmasi Hapus Meja
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus <strong id="meja-nomor-hapus"></strong>?</p>
                <p class="text-muted">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" id="btn-konfirmasi-hapus-meja">
                    <i class="fas fa-trash me-2"></i>Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Bayar -->
<div class="modal fade" id="konfirmasiBayarModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-cash-register me-2"></i>
                    Konfirmasi Pembayaran
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Proses pembayaran untuk <strong id="meja-nomor-bayar"></strong>?</p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Total yang harus dibayar: <strong id="total-bayar" class="text-success"></strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-success" id="btn-konfirmasi-bayar">
                    <i class="fas fa-check me-2"></i>Konfirmasi Bayar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Sukses -->
<div class="modal fade" id="suksesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>
                    Sukses!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                <h5 id="sukses-message"></h5>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success w-100" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.meja-card {
    transition: all 0.3s ease;
    border: 1px solid #e3e6f0;
}
.meja-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
}
.pesanan-list::-webkit-scrollbar {
    width: 6px;
}
.pesanan-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
.pesanan-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}
.pesanan-list::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
.total-section {
    border-left: 4px solid #28a745;
}

.alert-professional {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
}

.alert-icon {
    font-size: 1.5rem;
    margin-right: 1rem;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
}

.alert-success .alert-icon {
    background: rgba(25,135,84,0.1);
    color: #198754;
}

.alert-danger .alert-icon {
    background: rgba(220,53,69,0.1);
    color: #dc3545;
}

.alert-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
    font-size: 1.1rem;
}

.alert-message {
    font-size: 0.95rem;
    opacity: 0.9;
}

.alert-professional .btn-close {
    padding: 0.75rem;
    background-size: 0.8rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variabel untuk menyimpan data sementara
    let currentMejaId = null;
    let currentIndex = null;
    let currentPesananNama = null;

    // Fungsi untuk menghitung subtotal
    function calculateSubtotal(selectElement, quantityInput, infoElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        if (selectedOption.value) {
            const harga = selectedOption.getAttribute('data-harga');
            const quantity = quantityInput.value;
            const subtotal = harga * quantity;

            document.getElementById('menu-nama' + infoElement).textContent = selectedOption.text.split(' - ')[0];
            document.getElementById('menu-harga' + infoElement).textContent = 'Rp ' + parseInt(harga).toLocaleString('id-ID');
            document.getElementById('menu-subtotal' + infoElement).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('menu-info' + infoElement).classList.remove('d-none');
        } else {
            document.getElementById('menu-info' + infoElement).classList.add('d-none');
        }
    }

    // Event listeners untuk modal pesan
    const pesanModal = document.getElementById('pesanModal');
    pesanModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const mejaId = button.getAttribute('data-meja-id');
        const mejaNomor = button.getAttribute('data-meja-nomor');

        document.getElementById('modal-meja-nomor').textContent = mejaNomor;
        document.getElementById('meja-id-pesan').value = mejaId;
    });

    // Event listeners untuk modal tambah pesanan
    const tambahModal = document.getElementById('tambahPesananModal');
    tambahModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const mejaId = button.getAttribute('data-meja-id');
        document.getElementById('meja-id-tambah').value = mejaId;
    });

    // Event listeners untuk modal pindah
    const pindahModal = document.getElementById('pindahModal');
    pindahModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const mejaId = button.getAttribute('data-meja-id');
        const mejaNomor = button.getAttribute('data-meja-nomor');

        document.getElementById('modal-pindah-dari').textContent = mejaNomor;
        document.getElementById('meja-id-pindah').value = mejaId;
    });

    // Real-time calculation untuk modal pesan
    document.getElementById('menu-select-pesan').addEventListener('change', function() {
        calculateSubtotal(this, document.querySelector('#form-pesan input[name="quantity"]'), '');
    });
    document.querySelector('#form-pesan input[name="quantity"]').addEventListener('input', function() {
        calculateSubtotal(document.getElementById('menu-select-pesan'), this, '');
    });

    // Real-time calculation untuk modal tambah pesanan
    document.getElementById('menu-select-tambah').addEventListener('change', function() {
        calculateSubtotal(this, document.querySelector('#form-tambah-pesanan input[name="quantity"]'), '-tambah');
    });
    document.querySelector('#form-tambah-pesanan input[name="quantity"]').addEventListener('input', function() {
        calculateSubtotal(document.getElementById('menu-select-tambah'), this, '-tambah');
    });

    // Hapus Pesanan
    document.querySelectorAll('.hapus-pesanan').forEach(button => {
        button.addEventListener('click', function() {
            currentMejaId = this.getAttribute('data-meja-id');
            currentIndex = this.getAttribute('data-index');
            currentPesananNama = this.getAttribute('data-pesanan-nama');

            document.getElementById('pesanan-nama-hapus').textContent = currentPesananNama;
            const modal = new bootstrap.Modal(document.getElementById('konfirmasiHapusPesananModal'));
            modal.show();
        });
    });

    // Konfirmasi Hapus Pesanan
    document.getElementById('btn-konfirmasi-hapus-pesanan').addEventListener('click', function() {
        fetch(`/meja/${currentMejaId}/hapus-pesanan/${currentIndex}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('konfirmasiHapusPesananModal')).hide();
                document.getElementById('sukses-message').textContent = 'Pesanan berhasil dihapus!';
                const suksesModal = new bootstrap.Modal(document.getElementById('suksesModal'));
                suksesModal.show();
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        });
    });

    // Hapus Meja
    document.querySelectorAll('.hapus-meja').forEach(button => {
        button.addEventListener('click', function() {
            const mejaId = this.getAttribute('data-meja-id');
            const mejaNomor = this.getAttribute('data-meja-nomor');

            document.getElementById('meja-nomor-hapus').textContent = 'Meja ' + mejaNomor;

            // Set data untuk konfirmasi
            document.getElementById('btn-konfirmasi-hapus-meja').setAttribute('data-meja-id', mejaId);

            const modal = new bootstrap.Modal(document.getElementById('konfirmasiHapusMejaModal'));
            modal.show();
        });
    });

    // Konfirmasi Hapus Meja
    document.getElementById('btn-konfirmasi-hapus-meja').addEventListener('click', function() {
        const mejaId = this.getAttribute('data-meja-id');

        fetch(`/meja/${mejaId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            }
        })
        .then(response => {
            if (response.ok) {
                bootstrap.Modal.getInstance(document.getElementById('konfirmasiHapusMejaModal')).hide();
                document.getElementById('sukses-message').textContent = 'Meja berhasil dihapus!';
                const suksesModal = new bootstrap.Modal(document.getElementById('suksesModal'));
                suksesModal.show();
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        });
    });

    // Bayar Meja
    document.querySelectorAll('.bayar-meja').forEach(button => {
        button.addEventListener('click', function() {
            const mejaId = this.getAttribute('data-meja-id');
            const mejaNomor = this.getAttribute('data-meja-nomor');
            const total = this.getAttribute('data-total');

            document.getElementById('meja-nomor-bayar').textContent = 'Meja ' + mejaNomor;
            document.getElementById('total-bayar').textContent = 'Rp ' + parseInt(total).toLocaleString('id-ID');

            // Set data untuk konfirmasi
            document.getElementById('btn-konfirmasi-bayar').setAttribute('data-meja-id', mejaId);

            const modal = new bootstrap.Modal(document.getElementById('konfirmasiBayarModal'));
            modal.show();
        });
    });

    // Konfirmasi Bayar
    document.getElementById('btn-konfirmasi-bayar').addEventListener('click', function() {
        const mejaId = this.getAttribute('data-meja-id');

        fetch(`/meja/${mejaId}/proses-pembayaran`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('konfirmasiBayarModal')).hide();
                document.getElementById('sukses-message').textContent = 'Pembayaran berhasil diproses!';
                const suksesModal = new bootstrap.Modal(document.getElementById('suksesModal'));
                suksesModal.show();
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        });
    });

    // Sisanya tetap sama untuk fetch requests yang lain...
    document.getElementById('btn-pesan').addEventListener('click', function() {
        const form = document.getElementById('form-pesan');
        const formData = new FormData(form);
        const mejaId = document.getElementById('meja-id-pesan').value;

        fetch(`/meja/${mejaId}/tambah-pesanan`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                menu_id: formData.get('menu_id'),
                quantity: formData.get('quantity')
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('pesanModal')).hide();
                document.getElementById('sukses-message').textContent = 'Pesanan berhasil ditambahkan!';
                const suksesModal = new bootstrap.Modal(document.getElementById('suksesModal'));
                suksesModal.show();
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        });
    });

    document.getElementById('btn-tambah-pesanan').addEventListener('click', function() {
        const form = document.getElementById('form-tambah-pesanan');
        const formData = new FormData(form);
        const mejaId = document.getElementById('meja-id-tambah').value;

        fetch(`/meja/${mejaId}/tambah-pesanan`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                menu_id: formData.get('menu_id'),
                quantity: formData.get('quantity')
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('tambahPesananModal')).hide();
                document.getElementById('sukses-message').textContent = 'Pesanan berhasil ditambahkan!';
                const suksesModal = new bootstrap.Modal(document.getElementById('suksesModal'));
                suksesModal.show();
                setTimeout(() => {
                    location.reload();
                }, 1500);
            }
        });
    });

    document.getElementById('btn-pindah').addEventListener('click', function() {
        const form = document.getElementById('form-pindah');
        const formData = new FormData(form);
        const mejaId = document.getElementById('meja-id-pindah').value;

        fetch(`/meja/${mejaId}/pindah-meja`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                meja_tujuan_id: formData.get('meja_tujuan_id')
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('pindahModal')).hide();
                document.getElementById('sukses-message').textContent = 'Meja berhasil dipindahkan!';
                const suksesModal = new bootstrap.Modal(document.getElementById('suksesModal'));
                suksesModal.show();
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                alert(data.message);
            }
        });
    });
});
</script>
@endsection
