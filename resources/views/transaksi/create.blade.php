{{-- @extends('layouts.app')
@section('content')
<div class="container">
    <h1>Transaksi Baru</h1>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf
        <input type="hidden" name="jenis" value="pendapatan">

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Pilih Menu</h5>
                    </div>
                    <div class="card-body">
                        <div id="items-container">
                            <div class="item-row mb-3 border-bottom pb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Menu</label>
                                        <select class="form-control menu-select" name="items[0][menu_id]" required>
                                            <option value="">Pilih Menu</option>
                                            @foreach($menus as $menu)
                                            <option value="{{ $menu->id }}" data-harga="{{ $menu->harga }}">
                                                {{ $menu->nama_menu }} - Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Quantity</label>
                                        <input type="number" class="form-control quantity-input" name="items[0][quantity]" min="1" value="1" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Harga</label>
                                        <input type="text" class="form-control harga-display" readonly>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-danger btn-sm remove-item">×</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary" id="add-item">+ Tambah Item</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Ringkasan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Keterangan (opsional)</label>
                            <input type="text" class="form-control" name="keterangan" placeholder="Contoh: Pesanan meja 1">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">Simpan Transaksi</button>
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <h5>Total: <span id="total-harga" class="text-success">Rp 0</span></h5>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemCounter = 1;

    // Tambah item
    document.getElementById('add-item').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const newItem = document.querySelector('.item-row').cloneNode(true);

        // Update input names
        const inputs = newItem.querySelectorAll('input, select');
        inputs.forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace('[0]', `[${itemCounter}]`));
            }
        });

        // Clear values
        newItem.querySelector('select').value = '';
        newItem.querySelector('input[type="number"]').value = '1';
        newItem.querySelector('.harga-display').value = '';

        container.appendChild(newItem);
        itemCounter++;
        updateTotal();
    });

    // Hapus item
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            if (document.querySelectorAll('.item-row').length > 1) {
                e.target.closest('.item-row').remove();
                updateTotal();
            }
        }
    });

    // Update harga ketika menu dipilih
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('menu-select')) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga');
            const hargaDisplay = e.target.closest('.item-row').querySelector('.harga-display');
            hargaDisplay.value = harga ? 'Rp ' + parseInt(harga).toLocaleString('id-ID') : '';
            updateTotal();
        }
    });

    // Update total ketika quantity berubah
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            updateTotal();
        }
    });

    // Fungsi update total
    function updateTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.menu-select');
            const quantityInput = row.querySelector('.quantity-input');
            const selectedOption = select.options[select.selectedIndex];

            if (selectedOption && selectedOption.value !== '') {
                const harga = parseInt(selectedOption.getAttribute('data-harga'));
                const quantity = parseInt(quantityInput.value) || 0;
                total += harga * quantity;
            }
        });

        document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Initial update
    updateTotal();
});
</script>
@endsection --}}
