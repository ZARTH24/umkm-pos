@extends('layouts.admin')

@section('title', 'Tambah Penjualan')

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
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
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
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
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
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.6);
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
        border: 2px solid rgba(139, 92, 246, 0.2);
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: rgba(255,255,255,0.9);
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .form-input:focus, .form-select:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1), 0 4px 20px rgba(139, 92, 246, 0.15);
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

    .modern-table tbody tr {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-bottom: 1px solid #f1f5f9;
    }

    .modern-table tbody tr:hover {
        background: rgba(139, 92, 246, 0.03);
    }

    .modern-table tbody td {
        padding: 16px 20px;
        vertical-align: middle;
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
        border-color: #8b5cf6;
        box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.1);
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

    .btn-add {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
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
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
        padding: 1.5rem 2rem;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(139, 92, 246, 0.3);
        transition: all 0.3s ease;
        max-width: 300px;
        margin-left: auto;
    }

    .total-display:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(139, 92, 246, 0.4);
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

    /* Products grid */
    .products-grid {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .product-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto;
        gap: 1rem;
        align-items: center;
        padding: 1rem;
        background: rgba(255,255,255,0.5);
        border-radius: 12px;
        border: 1px solid rgba(139, 92, 246, 0.1);
        transition: all 0.3s ease;
    }

    .product-row:hover {
        background: rgba(139, 92, 246, 0.03);
        border-color: rgba(139, 92, 246, 0.2);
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

    /* Section header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .product-row {
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }
        
        .action-btn {
            padding: 6px 12px;
            font-size: 0.7rem;
        }
        
        .btn-anim, .btn-secondary {
            padding: 10px 16px;
            font-size: 0.9rem;
        }
        
        .total-display {
            max-width: 100%;
            margin-left: 0;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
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
                            <i class="fas fa-cash-register text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold">Tambah Penjualan</h1>
                            <p class="text-purple-100 text-base lg:text-lg opacity-90 mt-1">
                                Isi transaksi penjualan baru
                            </p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('penjualan.index') }}" 
                   class="btn-secondary self-start lg:self-center">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Riwayat</span>
                </a>
            </div>
        </div>

        <!-- Form Content -->
        <div class="p-6 lg:p-8">
            <form action="{{ route('penjualan.store') }}" method="POST" id="penjualanForm">
                @csrf

                <!-- Metode Pembayaran -->
                <div class="form-group">
                    <label for="metode_pembayaran_id" class="form-label flex items-center gap-2">
                        <i class="fas fa-credit-card text-purple-600"></i>
                        Metode Pembayaran *
                    </label>
                    <select name="metode_pembayaran_id" id="metode_pembayaran_id" class="form-select" required>
                        @foreach($metode as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_metode }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Products Section -->
                <div class="form-group">
                    <div class="section-header">
                        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-boxes text-purple-600"></i>
                            Daftar Produk
                        </h2>
                        <button type="button" onclick="addNewItemRow()" class="btn-anim">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Produk</span>
                        </button>
                    </div>

                    <div class="products-grid" id="productsContainer">
                        <!-- Product rows will be added here dynamically -->
                    </div>
                </div>

                <!-- Total Amount -->
                <div class="flex justify-end mt-6">
                    <div class="total-display">
                        <div class="text-base lg:text-lg font-semibold mb-2">Total Penjualan</div>
                        <div class="text-2xl lg:text-3xl font-bold">Rp <span id="totalDisplay">0</span></div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('penjualan.index') }}" class="btn-secondary">
                        <i class="fas fa-times"></i>
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="btn-anim">
                        <i class="fas fa-save"></i>
                        <span>Simpan Penjualan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let produkList = [
    @foreach($produks as $p)
    { 
        id: {{ $p->id }}, 
        nama_produk: "{{ addslashes($p->nama_produk) }}", 
        harga_jual: {{ $p->harga_jual }},
        stok: {{ $p->stok }}
    }@if(!$loop->last),@endif
    @endforeach
];

let itemIndex = 0;

function createProductRow(index) {
    const row = document.createElement('div');
    row.className = 'product-row fade-slide';
    row.innerHTML = `
        <div>
            <select name="items[${index}][produk_id]" class="form-select produk-select" onchange="updateRow(this)" required>
                <option value="">Pilih Produk</option>
                ${produkList.map(produk => 
                    `<option value="${produk.id}" data-harga="${produk.harga_jual}">
                        ${produk.nama_produk} (Stok: ${produk.stok})
                    </option>`
                ).join('')}
            </select>
        </div>
        <div>
            <input type="number" name="items[${index}][jumlah]" value="1" min="1" 
                   class="form-input text-center jumlah-input" onchange="updateRow(this)" required>
        </div>
        <div class="text-right">
            <span class="harga-cell text-gray-600 font-medium">0</span>
        </div>
        <div class="text-right">
            <span class="subtotal-cell text-purple-700 font-bold text-lg">0</span>
        </div>
        <div class="flex gap-2">
            <button type="button" onclick="addNewItemRow()" class="action-btn btn-add">
                <i class="fas fa-plus"></i>
            </button>
            <button type="button" onclick="removeItemRow(this)" class="action-btn btn-remove">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    `;
    return row;
}

function updateRow(element) {
    const row = element.closest('.product-row');
    const select = row.querySelector('.produk-select');
    const jumlahInput = row.querySelector('.jumlah-input');
    const hargaCell = row.querySelector('.harga-cell');
    const subtotalCell = row.querySelector('.subtotal-cell');

    const selectedOption = select.selectedOptions[0];
    if (selectedOption && selectedOption.value) {
        const harga = parseFloat(selectedOption.dataset.harga) || 0;
        const jumlah = parseInt(jumlahInput.value) || 0;
        const subtotal = harga * jumlah;

        hargaCell.textContent = harga.toLocaleString('id-ID');
        subtotalCell.textContent = subtotal.toLocaleString('id-ID');
    } else {
        hargaCell.textContent = '0';
        subtotalCell.textContent = '0';
    }

    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal-cell').forEach(cell => {
        const value = parseInt(cell.textContent.replace(/\./g, '')) || 0;
        total += value;
    });
    document.getElementById('totalDisplay').textContent = total.toLocaleString('id-ID');
}

function addNewItemRow() {
    itemIndex++;
    const newRow = createProductRow(itemIndex);
    document.getElementById('productsContainer').appendChild(newRow);
    
    // Trigger animation
    setTimeout(() => {
        newRow.style.opacity = '1';
        newRow.style.transform = 'translateY(0)';
    }, 10);
}

function removeItemRow(button) {
    const rows = document.querySelectorAll('.product-row');
    if (rows.length > 1) {
        const row = button.closest('.product-row');
        row.style.opacity = '0';
        row.style.transform = 'translateY(-10px)';
        setTimeout(() => {
            row.remove();
            updateTotal();
        }, 300);
    } else {
        showNotification('Minimal harus ada satu produk', 'error');
    }
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 fade-slide ${
        type === 'error' ? 'bg-red-600 text-white' : 'bg-blue-600 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center gap-2">
            <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Initialize first row
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('productsContainer');
    const firstRow = createProductRow(0);
    container.appendChild(firstRow);
    
    // Add loading animation to form submission
    document.getElementById('penjualanForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Menyimpan...</span>';
            submitBtn.disabled = true;
        }
    });
});
</script>
@endsection