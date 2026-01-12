@extends('layouts.admin')

@section('title', 'Tambah Penjualan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Penjualan</h1>
            <p class="text-gray-600">Isi transaksi baru</p>
        </div>
        <a href="{{ route('penjualan.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white py-2 px-4 rounded-lg flex items-center space-x-2 transition-colors">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Riwayat</span>
        </a>
    </div>

    <!-- Form Penjualan -->
    <form action="{{ route('penjualan.store') }}" method="POST" id="penjualanForm">
        @csrf

        <div class="mb-4">
            <label for="metode_pembayaran_id" class="block font-medium text-gray-700">Metode Pembayaran</label>
            <select name="metode_pembayaran_id" id="metode_pembayaran_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @foreach($metode as $m)
                    <option value="{{ $m->id }}">{{ $m->nama_metode }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <h2 class="font-medium text-gray-800 mb-2">Daftar Produk</h2>
            <div class="grid grid-cols-12 gap-2 items-center" id="itemsGrid">
                <div class="col-span-5">
                    <select name="items[0][produk_id]" class="produk-select w-full border-gray-300 rounded">
                        @foreach($produks as $p)
                            <option value="{{ $p->id }}" data-harga="{{ $p->harga_jual }}">{{ $p->nama_produk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <input type="number" name="items[0][jumlah]" value="1" min="1" class="jumlah-input w-full border-gray-300 rounded" />
                </div>
                <div class="col-span-2 text-right">
                    <span class="harga-cell">0</span>
                </div>
                <div class="col-span-2 text-right">
                    <span class="subtotal-cell">0</span>
                </div>
                <div class="col-span-1 flex space-x-1">
                    <button type="button" class="btn-add-item bg-green-500 text-white px-2 py-1 rounded">+</button>
                    <button type="button" class="btn-remove-item bg-red-500 text-white px-2 py-1 rounded">-</button>
                </div>
            </div>
        </div>

        <div class="mb-4 text-right font-bold text-lg">
            Total: Rp <span id="totalDisplay">0</span>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan Penjualan</button>
    </form>
</div>

<script>
let itemIndex = 1;

function updateRow(row) {
    const select = row.querySelector('.produk-select');
    const jumlahInput = row.querySelector('.jumlah-input');
    const hargaCell = row.querySelector('.harga-cell');
    const subtotalCell = row.querySelector('.subtotal-cell');

    const harga = parseFloat(select.selectedOptions[0].dataset.harga);
    const jumlah = parseInt(jumlahInput.value) || 0;
    const subtotal = harga * jumlah;

    hargaCell.textContent = harga.toLocaleString('id-ID');
    subtotalCell.textContent = subtotal.toLocaleString('id-ID');

    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('#itemsGrid').forEach(grid => {
        const subtotalCell = grid.querySelector('.subtotal-cell');
        total += parseFloat(subtotalCell.textContent.replace(/\./g, '')) || 0;
    });
    document.getElementById('totalDisplay').textContent = total.toLocaleString('id-ID');
}

function addNewItemRow() {
    const grid = document.querySelector('#itemsGrid');
    const newGrid = grid.cloneNode(true);

    // Update name attributes
    newGrid.querySelectorAll('select, input').forEach(el => {
        if(el.name.includes('[0]')) {
            el.name = el.name.replace('[0]', `[${itemIndex}]`);
            if(el.tagName === 'INPUT') el.value = 1;
            if(el.tagName === 'SELECT') el.selectedIndex = 0;
        }
    });

    grid.parentNode.appendChild(newGrid);
    itemIndex++;
    updateRow(newGrid);
}

// Remove row
document.addEventListener('click', function(e){
    if(e.target && e.target.matches('.btn-add-item')){
        addNewItemRow();
    }
    if(e.target && e.target.matches('.btn-remove-item')){
        const row = e.target.closest('#itemsGrid');
        if(document.querySelectorAll('#itemsGrid').length > 1){
            row.remove();
            updateTotal();
        }
    }
});

// Update subtotal saat perubahan produk atau jumlah
document.addEventListener('change', function(e){
    if(e.target && (e.target.matches('.produk-select') || e.target.matches('.jumlah-input'))){
        const row = e.target.closest('#itemsGrid');
        updateRow(row);
    }
});

// Initial update
document.querySelectorAll('#itemsGrid').forEach(row => updateRow(row));
</script>
@endsection
