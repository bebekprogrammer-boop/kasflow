@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Tambah Menu Baru</h1>
    <form action="{{ route('menu.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="nama_menu" class="form-label">Nama Menu</label>
                    <input type="text" class="form-control" id="nama_menu" name="nama_menu" required>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select class="form-control" id="kategori" name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategori as $kat)
                        <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                </div>
            </div>

            <div class="col-md-6">
                <h4>Bahan Baku</h4>
                <div id="bahan-baku-container">
                    <div class="bahan-baku-item mb-3 border p-3">
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label">Bahan</label>
                                <select class="form-control bahan-select" name="bahan_baku[0][id]" required>
                                    <option value="">Pilih Bahan</option>
                                    @foreach($bahanBaku as $bahan)
                                    <option value="{{ $bahan->id }}" data-satuan="{{ $bahan->satuan }}">
                                        {{ $bahan->nama_barang }} (Stok: {{ $bahan->stok }} {{ $bahan->satuan }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-4">
                                <label class="form-label">Jumlah</label>
                                <input type="number" class="form-control" name="bahan_baku[0][jumlah]" step="0.1" min="0.1" required>
                            </div>
                            <div class="col-2">
                                <label class="form-label">Satuan</label>
                                <input type="text" class="form-control satuan-display" readonly>
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm mt-2 remove-bahan">Hapus</button>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary" id="tambah-bahan">+ Tambah Bahan</button>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Simpan Menu</button>
            <a href="{{ route('menu.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let counter = 1;

    // Tambah bahan baku
    document.getElementById('tambah-bahan').addEventListener('click', function() {
        const container = document.getElementById('bahan-baku-container');
        const newItem = document.querySelector('.bahan-baku-item').cloneNode(true);

        // Update input names
        const inputs = newItem.querySelectorAll('input, select');
        inputs.forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace('[0]', `[${counter}]`));
            }
        });

        // Clear values
        newItem.querySelector('select').value = '';
        newItem.querySelector('input[type="number"]').value = '';
        newItem.querySelector('.satuan-display').value = '';

        container.appendChild(newItem);
        counter++;
    });

    // Hapus bahan baku
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-bahan')) {
            if (document.querySelectorAll('.bahan-baku-item').length > 1) {
                e.target.closest('.bahan-baku-item').remove();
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
            satuanDisplay.value = satuan || '';
        }
    });
});
</script>
@endsection
