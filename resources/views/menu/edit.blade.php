@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Edit Menu</h4>
                        <a href="{{ route('menu.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('menu.update', $menu->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_menu" class="form-label fw-bold">Nama Menu <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_menu') is-invalid @enderror"
                                           id="nama_menu" name="nama_menu"
                                           value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                                    @error('nama_menu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="harga" class="form-label fw-bold">Harga <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                               id="harga" name="harga" min="0"
                                               value="{{ old('harga', $menu->harga) }}" required>
                                        @error('harga')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="kategori" class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-control @error('kategori') is-invalid @enderror"
                                            id="kategori" name="kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($kategori as $kat)
                                        <option value="{{ $kat }}" {{ old('kategori', $menu->kategori) == $kat ? 'selected' : '' }}>
                                            {{ $kat }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('kategori')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                              id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="border rounded p-3 bg-light">
                                    <h5 class="fw-bold mb-3">
                                        <i class="fas fa-utensils me-2"></i>Bahan Baku
                                        <span class="text-danger">*</span>
                                    </h5>

                                    <div id="bahan-baku-container">
                                        @php
                                            $bahanCounter = 0;
                                        @endphp

                                        @if(old('bahan_baku'))
                                            @foreach(old('bahan_baku') as $index => $bahan)
                                            <div class="bahan-baku-item mb-3 border p-3 bg-white rounded">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <label class="form-label">Bahan</label>
                                                        <select class="form-control bahan-select @error('bahan_baku.'.$index.'.id') is-invalid @enderror"
                                                                name="bahan_baku[{{ $index }}][id]" required>
                                                            <option value="">Pilih Bahan</option>
                                                            @foreach($bahanBaku as $bahanOption)
                                                            <option value="{{ $bahanOption->id }}"
                                                                data-satuan="{{ $bahanOption->satuan }}"
                                                                {{ $bahan['id'] == $bahanOption->id ? 'selected' : '' }}>
                                                                {{ $bahanOption->nama_barang }} (Stok: {{ $bahanOption->stok }} {{ $bahanOption->satuan }})
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                        @error('bahan_baku.'.$index.'.id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="form-label">Jumlah</label>
                                                        <input type="number" class="form-control @error('bahan_baku.'.$index.'.jumlah') is-invalid @enderror"
                                                               name="bahan_baku[{{ $index }}][jumlah]"
                                                               step="0.1" min="0.1"
                                                               value="{{ $bahan['jumlah'] }}" required>
                                                        @error('bahan_baku.'.$index.'.jumlah')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-2">
                                                        <label class="form-label">Satuan</label>
                                                        <input type="text" class="form-control satuan-display" readonly
                                                               value="{{ $bahanBaku->firstWhere('id', $bahan['id'])->satuan ?? '' }}">
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-outline-danger btn-sm mt-2 remove-bahan">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </div>
                                            @php $bahanCounter++; @endphp
                                            @endforeach
                                        @else
                                            @foreach($menu->bahanBaku as $index => $bahan)
                                            <div class="bahan-baku-item mb-3 border p-3 bg-white rounded">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <label class="form-label">Bahan</label>
                                                        <select class="form-control bahan-select"
                                                                name="bahan_baku[{{ $index }}][id]" required>
                                                            <option value="">Pilih Bahan</option>
                                                            @foreach($bahanBaku as $bahanOption)
                                                            <option value="{{ $bahanOption->id }}"
                                                                data-satuan="{{ $bahanOption->satuan }}"
                                                                {{ $bahan->id == $bahanOption->id ? 'selected' : '' }}>
                                                                {{ $bahanOption->nama_barang }} (Stok: {{ $bahanOption->stok }} {{ $bahanOption->satuan }})
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="form-label">Jumlah</label>
                                                        <input type="number" class="form-control"
                                                               name="bahan_baku[{{ $index }}][jumlah]"
                                                               step="0.1" min="0.1"
                                                               value="{{ $bahan->pivot->jumlah }}" required>
                                                    </div>
                                                    <div class="col-2">
                                                        <label class="form-label">Satuan</label>
                                                        <input type="text" class="form-control satuan-display" readonly
                                                               value="{{ $bahan->pivot->satuan }}">
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-outline-danger btn-sm mt-2 remove-bahan">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </div>
                                            @php $bahanCounter++; @endphp
                                            @endforeach
                                        @endif
                                    </div>

                                    <button type="button" class="btn btn-outline-primary w-100" id="tambah-bahan">
                                        <i class="fas fa-plus me-1"></i> Tambah Bahan
                                    </button>

                                    @error('bahan_baku')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <div class="alert alert-info">
                                        <small>
                                            <i class="fas fa-info-circle me-1"></i>
                                            Pastikan semua bahan baku tersedia dengan stok yang mencukupi.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="text-muted small">Terakhir diupdate: {{ $menu->updated_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <div>
                                        <a href="{{ route('menu.index') }}" class="btn btn-secondary me-2">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-save me-1"></i> Update Menu
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let counter = {{ $bahanCounter }};

    // Tambah bahan baku
    document.getElementById('tambah-bahan').addEventListener('click', function() {
        const container = document.getElementById('bahan-baku-container');
        const newItem = document.querySelector('.bahan-baku-item').cloneNode(true);

        // Update input names
        const inputs = newItem.querySelectorAll('input, select');
        inputs.forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace(/\[\d+\]/, `[${counter}]`));
            }
        });

        // Clear values
        newItem.querySelector('select').value = '';
        newItem.querySelector('input[type="number"]').value = '';
        newItem.querySelector('.satuan-display').value = '';

        // Clear validation classes
        newItem.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        newItem.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

        container.appendChild(newItem);
        counter++;
    });

    // Hapus bahan baku
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-bahan') || e.target.closest('.remove-bahan')) {
            const removeBtn = e.target.classList.contains('remove-bahan') ? e.target : e.target.closest('.remove-bahan');
            const items = document.querySelectorAll('.bahan-baku-item');

            if (items.length > 1) {
                removeBtn.closest('.bahan-baku-item').remove();
            } else {
                alert('Minimal harus ada satu bahan baku');
            }
        }
    });

    // Update satuan ketika bahan dipilih
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('bahan-select')) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const satuan = selectedOption.getAttribute('data-satuan');
            const satuanDisplay = e.target.closest('.bahan-baku-item').querySelector('.satuan-display');
            if (satuanDisplay) {
                satuanDisplay.value = satuan || '';
            }
        }
    });

    // Initialize satuan for existing items
    document.querySelectorAll('.bahan-select').forEach(select => {
        const selectedOption = select.options[select.selectedIndex];
        if (selectedOption) {
            const satuan = selectedOption.getAttribute('data-satuan');
            const satuanDisplay = select.closest('.bahan-baku-item').querySelector('.satuan-display');
            if (satuanDisplay && !satuanDisplay.value) {
                satuanDisplay.value = satuan || '';
            }
        }
    });
});
</script>

<style>
.card {
    border: none;
}

.card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
}

.bahan-baku-item {
    transition: all 0.3s ease;
}

.bahan-baku-item:hover {
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.remove-bahan {
    transition: all 0.3s ease;
}

.form-label {
    font-weight: 500;
}
</style>
@endsection
