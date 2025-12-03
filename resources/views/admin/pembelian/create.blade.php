@extends('layouts.admin')

@section('title', 'Tambah Pembelian')

@section('content')
<style>
    /* Animasi dasar */
    .fade-slide {
        animation: fadeSlide 0.8s ease-out forwards;
        opacity: 0;
        transform: translateY(20px);
    }
    
    @keyframes fadeSlide {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Glassmorphism card */
    .glass-card {
        background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.8));
        backdrop-filter: blur(20px);
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.5);
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    /* Header gradient */
    .header-gradient {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        position: relative;
        overflow: hidden;
    }

    .header-gradient::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.8s;
    }

    .header-gradient:hover::before {
        left: 100%;
    }

    /* Animated button */
    .btn-anim {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-anim::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.6s;
    }

    .btn-anim:hover::before {
        left: 100%;
    }

    .btn-anim:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.6);
    }

    /* Secondary button */
    .btn-secondary {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(107, 114, 128, 0.4);
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-secondary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.6s;
    }

    .btn-secondary:hover::before {
        left: 100%;
    }

    .btn-secondary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(107, 114, 128, 0.6);
        color: white;
    }

    /* Form styling */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }

    .form-input, .form-select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid rgba(16, 185, 129, 0.2);
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: rgba(255,255,255,0.9);
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .form-input:focus, .form-select:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1), 0 4px 20px rgba(16, 185, 129, 0.15);
        transform: translateY(-2px);
        outline: none;
    }

    /* Table styling */
    .table-container {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table thead {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    .modern-table thead th {
        padding: 16px 20px;
        font-weight: 700;
        font-size: 0.8rem;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e2e8f0;
        text-align: left;
    }

    .modern-table thead th:last-child {
        text-align: center;
    }

    .modern-table tbody tr {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-bottom: 1px solid #f1f5f9;
    }

    .modern-table tbody tr:hover {
        background: rgba(16, 185, 129, 0.03);
        transform: translateX(4px);
    }

    .modern-table tbody td {
        padding: 16px 20px;
        vertical-align: middle;
    }

    .modern-table tbody td:last-child {
        text-align: center;
    }

    /* Input dalam tabel */
    .table-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }

    .table-input:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
        outline: none;
    }

    /* Action buttons */
    .action-btn {
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-remove {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    /* Total amount display */
    .total-display {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 1.5rem 2rem;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
        transition: all 0.3s ease;
        max-width: 300px;
        margin-left: auto;
    }

    .total-display:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(16, 185, 129, 0.4);
    }

    /* Form actions */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e5e7eb;
    }

    /* Header content alignment */
    .header-content {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    @media (min-width: 1024px) {
        .header-content {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
    }

    /* Table section header */
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .modern-table {
            font-size: 0.8rem;
        }
        
        .modern-table thead th,
        .modern-table tbody td {
            padding: 12px 8px;
        }
        
        .action-btn {
            padding: 6px 12px;
            font-size: 0.7rem;
        }
        
        .btn-anim, .btn-secondary {
            padding: 10px 16px;
            font-size: 0.9rem;
        }
        
        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .total-display {
            max-width: 100%;
            margin-left: 0;
        }
    }
</style>

<div class="fade-slide">
    <!-- Main Card -->
    <div class="glass-card">
        <!-- Header -->
        <div class="header-gradient px-6 py-8 lg:px-8 lg:py-10">
            <div class="header-content">
                <div class="text-white flex-1">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-cart-plus text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold">Tambah Pembelian</h1>
                            <p class="text-green-100 text-base lg:text-lg opacity-90 mt-1">
                                Tambah transaksi pembelian stok baru ke sistem
                            </p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('pembelian.index') }}" 
                   class="btn-secondary self-start lg:self-center">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <!-- STATS CARDS DIHAPUS DARI SINI -->
        </div>

        <!-- Form Content -->
        <div class="p-6 lg:p-8">
            <form action="{{ route('pembelian.store') }}" method="POST" id="pembelianForm">
                @csrf

                <!-- Supplier Selection -->
                <div class="form-group">
                    <label for="supplier_id" class="form-label">
                        <i class="fas fa-truck mr-2 text-green-600"></i>
                        Supplier *
                    </label>
                    <select id="supplier_id" name="supplier_id" class="form-select" required>
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Products Section -->
                <div class="form-group">
                    <div class="table-header">
                        <h3 class="text-lg lg:text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-boxes text-green-600"></i>
                            Daftar Produk
                        </h3>
                        <button type="button" onclick="addProductRow()" class="btn-anim">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Produk</span>
                        </button>
                    </div>

                    <div class="table-container">
                        <div class="overflow-x-auto">
                            <table class="modern-table" id="productsTable">
                                <thead>
                                    <tr>
                                        <th class="w-2/5">Produk</th>
                                        <th class="w-1/6 text-center">Jumlah</th>
                                        <th class="w-1/5">Harga Modal</th>
                                        <th class="w-1/6">Subtotal</th>
                                        <th class="w-1/6 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="productsBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Total Amount -->
                <div class="flex justify-end mt-6">
                    <div class="total-display">
                        <div class="text-base lg:text-lg font-semibold mb-2">Total Pembelian</div>
                        <div class="text-2xl lg:text-3xl font-bold">Rp <span id="totalAmount">0</span></div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('pembelian.index') }}" class="btn-secondary">
                        <i class="fas fa-times"></i>
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="btn-anim">
                        <i class="fas fa-save"></i>
                        <span>Simpan Pembelian</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let produkList = [
@foreach($produks as $produk)
{ id: {{ $produk->id }}, nama_produk: "{{ addslashes($produk->nama_produk) }}", harga_modal: {{ $produk->harga_modal }}, stok: {{ $produk->stok }} }@if(!$loop->last),@endif
@endforeach
];

let productCount = 0;

function addProductRow(productId = '', jumlah = 1, hargaModal = 0) {
    productCount++;
    const row = document.createElement('tr');
    row.id = `productRow${productCount}`;
    row.className = 'fade-slide';

    let optionsHtml = '<option value="">Pilih Produk</option>';
    produkList.forEach(produk => {
        const selected = productId == produk.id ? 'selected' : '';
        optionsHtml += `<option value="${produk.id}" data-harga="${produk.harga_modal}" ${selected}>${produk.nama_produk} (Stok: ${produk.stok})</option>`;
    });

    row.innerHTML = `
        <td>
            <select name="produk_id[]" class="form-select product-select" onchange="updateHargaModal(this, ${productCount})" required>
                ${optionsHtml}
            </select>
        </td>
        <td>
            <input type="number" name="jumlah[]" value="${jumlah}" min="1" class="table-input text-center quantity" onchange="calculateSubtotal(${productCount})" required>
        </td>
        <td>
            <input type="number" name="harga_modal[]" value="${hargaModal}" min="0" class="table-input price" onchange="calculateSubtotal(${productCount})" required>
        </td>
        <td>
            <span class="subtotal font-medium text-green-700 text-lg" id="subtotal${productCount}">0</span>
        </td>
        <td>
            <button type="button" onclick="removeProductRow(${productCount})" class="action-btn btn-remove">
                <i class="fas fa-trash"></i>
                <span class="hidden sm:inline">Hapus</span>
            </button>
        </td>
    `;
    document.getElementById('productsBody').appendChild(row);

    if (productId) updateHargaModal(row.querySelector('.product-select'), productCount);
    calculateTotal();
}

function updateHargaModal(select, rowId) {
    const harga = select.options[select.selectedIndex].getAttribute('data-harga');
    if (harga) {
        document.querySelector(`#productRow${rowId} .price`).value = harga;
        calculateSubtotal(rowId);
    }
}

function calculateSubtotal(rowId) {
    const qty = parseInt(document.querySelector(`#productRow${rowId} .quantity`).value) || 0;
    const price = parseFloat(document.querySelector(`#productRow${rowId} .price`).value) || 0;
    const subtotal = qty * price;
    document.getElementById(`subtotal${rowId}`).textContent = subtotal.toLocaleString();
    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal').forEach(s => {
        const value = parseInt(s.textContent.replace(/,/g, '')) || 0;
        total += value;
    });
    document.getElementById('totalAmount').textContent = total.toLocaleString();
}

function removeProductRow(rowId) {
    const rows = document.querySelectorAll('#productsBody tr');
    if (rows.length > 1) {
        document.getElementById(`productRow${rowId}`).remove();
        calculateTotal();
    } else {
        // Show notification instead of alert
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-red-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 fade-slide flex items-center gap-2';
        notification.innerHTML = '<i class="fas fa-exclamation-triangle"></i><span>Minimal harus ada satu produk</span>';
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
}

// Add first row on page load
document.addEventListener('DOMContentLoaded', () => {
    addProductRow();
    
    // Add loading animation to form submission
    document.getElementById('pembelianForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Menyimpan...</span>';
            submitBtn.disabled = true;
        }
    });
});
</script>
@endsection