<div class="overflow-x-auto">
    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th class="w-2/5">Produk</th>
                    <th class="w-1/6 text-center">Jumlah</th>
                    <th class="w-1/5">Harga Jual</th>
                    <th class="w-1/4">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $index => $detail)
                <tr class="fade-slide" style="animation-delay: {{ $index * 0.1 }}s">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-box text-purple-600"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-800">{{ $detail->produk->nama_produk ?? '-' }}</div>
                                <div class="text-sm text-gray-500">SKU: {{ $detail->produk->id ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold inline-flex items-center gap-1">
                            <i class="fas fa-layer-group text-xs"></i>
                            {{ $detail->jumlah }}
                        </span>
                    </td>
                    <td class="text-gray-700 font-medium">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-tag text-green-500 text-sm"></i>
                            Rp {{ number_format($detail->harga_jual,0,',','.') }}
                        </div>
                    </td>
                    <td class="text-purple-700 font-bold text-lg">
                        <div class="flex items-center gap-2 justify-end">
                            <i class="fas fa-calculator text-purple-500 text-sm"></i>
                            Rp {{ number_format($detail->subtotal,0,',','.') }}
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right font-semibold px-4 py-4 text-lg border-t border-gray-200">
                        <div class="flex items-center gap-2 justify-end">
                            <i class="fas fa-receipt text-purple-600"></i>
                            Total Pembayaran:
                        </div>
                    </td>
                    <td class="font-bold px-4 py-4 text-xl text-purple-700 border-t border-gray-200">
                        <div class="flex items-center gap-2 justify-end">
                            <i class="fas fa-wallet text-purple-500"></i>
                            Rp {{ number_format($transaksi->total,0,',','.') }}
                        </div>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<style>
    /* Animasi untuk detail penjualan */
    .fade-slide {
        animation: fadeSlide 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(15px);
    }
    
    @keyframes fadeSlide {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Table styling konsisten dengan halaman utama */
    .table-container {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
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

    .modern-table thead th:first-child {
        border-top-left-radius: 12px;
    }

    .modern-table thead th:last-child {
        border-top-right-radius: 12px;
        text-align: right;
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

    .modern-table tbody td:last-child {
        text-align: right;
    }

    /* Info tambahan tentang transaksi */
    .transaction-info {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e2e8f0;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .info-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .info-value {
        font-size: 0.95rem;
        font-weight: 600;
        color: #374151;
    }

    .badge-metode {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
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
        
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Tambahan: Informasi Transaksi -->
<div class="transaction-info fade-slide">
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">ID Transaksi</span>
            <span class="info-value">#{{ $transaksi->id }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Kasir</span>
            <span class="info-value">{{ $transaksi->user->name ?? 'System' }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Metode Pembayaran</span>
            <span class="badge-metode">
                <i class="fas fa-credit-card"></i>
                {{ $transaksi->metode_pembayaran->nama_metode ?? '-' }}
            </span>
        </div>
        <div class="info-item">
            <span class="info-label">Tanggal Transaksi</span>
            <span class="info-value">{{ $transaksi->created_at->format('d M Y H:i') }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Total Item</span>
            <span class="info-value">{{ $transaksi->details->count() }} produk</span>
        </div>
    </div>
</div>