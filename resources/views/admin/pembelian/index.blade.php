@extends('layouts.admin')

@section('title', 'Riwayat Pembelian')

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
        background: linear-gradient(135deg, #059669 0%, #065f46 100%);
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
        background: linear-gradient(135deg, #059669, #065f46);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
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
        box-shadow: 0 8px 25px rgba(5, 150, 105, 0.6);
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
        background: rgba(5, 150, 105, 0.03);
        transform: translateX(4px);
    }

    .modern-table tbody td {
        padding: 16px 20px;
        vertical-align: middle;
    }

    .modern-table tbody td:last-child {
        text-align: center;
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
        text-decoration: none;
    }

    .btn-detail {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    /* IMPROVED STATS CARDS - LEBIH ESTETIK */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(255,255,255,0.85));
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid rgba(255,255,255,0.6);
        box-shadow: 
            0 8px 32px rgba(0,0,0,0.1),
            inset 0 1px 0 rgba(255,255,255,0.8);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        height: 100%;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--gradient-start), var(--gradient-end));
        transition: all 0.4s ease;
    }

    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 
            0 20px 40px rgba(0,0,0,0.15),
            inset 0 1px 0 rgba(255,255,255,0.8);
    }

    .stat-card:hover::before {
        height: 6px;
    }

    .stat-content {
        position: relative;
        z-index: 2;
    }

    .stat-main {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .stat-numbers {
        flex: 1;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #1f2937, #374151);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-icon-container {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        box-shadow: 0 8px 20px var(--icon-shadow);
        position: relative;
        overflow: hidden;
    }

    .stat-icon-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
        opacity: 0.9;
    }

    .stat-icon {
        position: relative;
        z-index: 2;
        color: white;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }

    .stat-trend {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 12px;
        background: rgba(255,255,255,0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.8);
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .trend-up { color: #10b981; }
    .trend-down { color: #ef4444; }
    .trend-neutral { color: #6b7280; }

    /* Specific card styles */
    .stat-card-primary {
        --gradient-start: #059669;
        --gradient-end: #065f46;
        --icon-shadow: rgba(5, 150, 105, 0.4);
    }

    .stat-card-danger {
        --gradient-start: #dc2626;
        --gradient-end: #b91c1c;
        --icon-shadow: rgba(220, 38, 38, 0.4);
    }

    .stat-card-info {
        --gradient-start: #3b82f6;
        --gradient-end: #1d4ed8;
        --icon-shadow: rgba(59, 130, 246, 0.4);
    }

    .stat-card-warning {
        --gradient-start: #8b5cf6;
        --gradient-end: #7c3aed;
        --icon-shadow: rgba(139, 92, 246, 0.4);
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    /* Header content alignment */
    .header-content {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Transaction badge */
    .transaction-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: linear-gradient(135deg, #059669, #065f46);
        color: white;
    }

    /* Amount styling */
    .amount-positive {
        color: #059669;
        font-weight: 700;
    }

    /* Supplier info */
    .supplier-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .supplier-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #059669, #065f46);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        flex-shrink: 0;
    }

    /* Date styling */
    .date-info {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .date-info i {
        color: #9ca3af;
        margin-right: 8px;
    }

    /* Modal styling */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 1rem;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        max-width: 800px;
        width: 100%;
        max-height: 90vh;
        overflow: hidden;
        transform: scale(0.95);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .modal-content.show {
        transform: scale(1);
        opacity: 1;
    }

    @media (min-width: 1024px) {
        .header-content {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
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
        
        .btn-anim {
            padding: 10px 16px;
            font-size: 0.9rem;
        }
        
        .header-content {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .supplier-icon {
            width: 32px;
            height: 32px;
            font-size: 0.8rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .stat-card {
            padding: 1.5rem;
        }

        .stat-value {
            font-size: 2rem;
        }

        .stat-icon-container {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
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
                            <i class="fas fa-shopping-cart text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold">Riwayat Pembelian</h1>
                            <p class="text-green-100 text-base lg:text-lg opacity-90 mt-1">
                                Kelola transaksi pembelian stok dari supplier
                            </p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('pembelian.create') }}" 
                   class="btn-anim self-start lg:self-center">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Pembelian</span>
                </a>
            </div>

            <!-- IMPROVED STATS CARDS - LEBIH ESTETIK -->
            <div class="stats-grid">
                <!-- Total Pembelian -->
                <div class="stat-card stat-card-primary">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                <div class="stat-value">{{ $pembelian->count() }}</div>
                                <div class="stat-label">Total Pembelian</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-shopping-cart stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-neutral">
                            <i class="fas fa-chart-line"></i>
                            <span>Semua transaksi</span>
                        </div>
                    </div>
                </div>

                <!-- Total Pengeluaran -->
                <div class="stat-card stat-card-danger">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                <div class="stat-value">
                                    @php
                                        $totalExpense = $pembelian->sum('total');
                                        if ($totalExpense >= 1000000) {
                                            echo number_format($totalExpense / 1000000, 1) . 'Jt';
                                        } else if ($totalExpense >= 1000) {
                                            echo number_format($totalExpense / 1000, 1) . 'Rb';
                                        } else {
                                            echo number_format($totalExpense);
                                        }
                                    @endphp
                                </div>
                                <div class="stat-label">Total Pengeluaran</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-money-bill-wave stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-down">
                            <i class="fas fa-arrow-down"></i>
                            <span>Bulan ini</span>
                        </div>
                    </div>
                </div>

                <!-- Rata-rata Transaksi -->
                <div class="stat-card stat-card-info">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                <div class="stat-value">
                                    @php
                                        $avgTransaction = $pembelian->avg('total') ?? 0;
                                        if ($avgTransaction >= 1000000) {
                                            echo number_format($avgTransaction / 1000000, 1) . 'Jt';
                                        } else if ($avgTransaction >= 1000) {
                                            echo number_format($avgTransaction / 1000, 1) . 'Rb';
                                        } else {
                                            echo number_format($avgTransaction);
                                        }
                                    @endphp
                                </div>
                                <div class="stat-label">Rata-rata</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-calculator stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-neutral">
                            <i class="fas fa-chart-bar"></i>
                            <span>Per transaksi</span>
                        </div>
                    </div>
                </div>

                <!-- Update Terakhir -->
                <div class="stat-card stat-card-warning">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                <div class="stat-value">
                                    {{ $pembelian->count() > 0 ? $pembelian->sortByDesc('created_at')->first()->created_at->format('d/m') : '-' }}
                                </div>
                                <div class="stat-label">Update Terakhir</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-clock stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-sync"></i>
                            <span>Transaksi terbaru</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="px-6 lg:px-8 py-6 bg-gray-50 border-b border-gray-200">
            <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center">
                <div class="search-container">
                    <input type="text" 
                           placeholder="Cari pembelian..." 
                           class="search-input w-full lg:w-80"
                           id="searchInput">
                    <div class="search-icon">
                        <i class="fas fa-search"></i>
                    </div>
                </div>

                <div class="flex gap-3 flex-wrap">
                    <select class="search-input w-auto" id="supplierFilter">
                        <option value="">Semua Supplier</option>
                        @foreach($suppliers ?? [] as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                        @endforeach
                    </select>
                    
                    <select class="search-input w-auto" id="dateFilter">
                        <option value="">Semua Tanggal</option>
                        <option value="today">Hari Ini</option>
                        <option value="week">Minggu Ini</option>
                        <option value="month">Bulan Ini</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="p-6 lg:p-8">
            <div class="table-container">
                <div class="overflow-x-auto">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th class="w-2/12">ID Transaksi</th>
                                <th class="w-4/12">Supplier</th>
                                <th class="w-2/12">Total</th>
                                <th class="w-2/12">Tanggal</th>
                                <th class="w-2/12 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembelian as $index => $item)
                            <tr class="fade-slide" style="animation-delay: {{ $index * 0.1 }}s">
                                <!-- KOLOM 1: ID Transaksi -->
                                <td>
                                    <div class="transaction-badge">
                                        <i class="fas fa-receipt"></i>
                                        #{{ $item->id }}
                                    </div>
                                </td>
                                
                                <!-- KOLOM 2: Supplier -->
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="supplier-icon">
                                            <i class="fas fa-truck"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">
                                                {{ $item->supplier->nama_supplier ?? '-' }}
                                            </div>
                                            @if($item->supplier->kontak ?? false)
                                                <div class="text-xs text-gray-500">
                                                    {{ $item->supplier->kontak }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- KOLOM 3: Total -->
                                <td class="text-right">
                                    <div class="amount-positive text-lg font-bold">
                                        Rp {{ number_format($item->total, 0, ',', '.') }}
                                    </div>
                                </td>
                                
                                <!-- KOLOM 4: Tanggal -->
                                <td class="text-gray-600">
                                    <div class="date-info">
                                        <div>
                                            <i class="fas fa-calendar"></i>
                                            {{ $item->created_at->format('d M Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $item->created_at->format('H:i') }}
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- KOLOM 5: Aksi -->
                                <td>
                                    <div class="flex justify-center">
                                        <button onclick="showDetail({{ $item->id }})" 
                                                class="action-btn btn-detail">
                                            <i class="fas fa-eye"></i>
                                            <span class="hidden sm:inline">Detail</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                            @if($pembelian->count() == 0)
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-shopping-cart"></i>
                                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada pembelian</h3>
                                        <p class="text-gray-500 mb-4">Belum ada transaksi pembelian yang tercatat.</p>
                                        <a href="{{ route('pembelian.create') }}" class="btn-anim">
                                            <i class="fas fa-plus"></i>
                                            Buat Pembelian Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Info Jumlah Data -->
            @if($pembelian->count() > 0)
            <div class="mt-4 text-sm text-gray-600">
                <div class="flex justify-between items-center">
                    <div>
                        Menampilkan <span class="font-semibold">{{ $pembelian->count() }}</span> transaksi pembelian
                    </div>
                    <div class="font-semibold text-green-600">
                        Total: Rp {{ number_format($pembelian->sum('total'), 0, ',', '.') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal -->
<div id="detailModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-receipt text-green-600"></i>
                Detail Pembelian
            </h3>
            <button onclick="closeDetail()" class="text-gray-500 hover:text-gray-700 text-2xl w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition">
                &times;
            </button>
        </div>

        <div id="modalContent" class="p-6 max-h-[60vh] overflow-y-auto">
            <!-- Content akan dimuat di sini -->
        </div>

        <div class="flex justify-end p-6 border-t border-gray-200">
            <button onclick="closeDetail()" class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-times"></i>
                <span>Tutup</span>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const supplierFilter = document.getElementById('supplierFilter');
    const dateFilter = document.getElementById('dateFilter');
    const purchaseRows = document.querySelectorAll('.purchase-row');
    
    function filterPurchases() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedSupplier = supplierFilter.value;
        const selectedDate = dateFilter.value;
        const today = new Date().toISOString().split('T')[0];
        
        purchaseRows.forEach(row => {
            const supplier = row.dataset.supplier;
            const date = row.dataset.date;
            
            const matchesSearch = supplier.includes(searchTerm);
            const matchesSupplier = !selectedSupplier || row.dataset.id === selectedSupplier;
            const matchesDate = !selectedDate || (
                selectedDate === 'today' && date === today ||
                selectedDate === 'week' && isThisWeek(new Date(date)) ||
                selectedDate === 'month' && date.startsWith(today.substring(0, 7))
            );
            
            if (matchesSearch && matchesSupplier && matchesDate) {
                row.style.display = '';
                row.style.animation = 'fadeSlide 0.5s ease-out forwards';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    function isThisWeek(date) {
        const today = new Date();
        const startOfWeek = new Date(today.setDate(today.getDate() - today.getDay()));
        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(endOfWeek.getDate() + 6);
        return date >= startOfWeek && date <= endOfWeek;
    }
    
    searchInput.addEventListener('input', filterPurchases);
    supplierFilter.addEventListener('change', filterPurchases);
    dateFilter.addEventListener('change', filterPurchases);

    // Animate stat cards on scroll
    const statCards = document.querySelectorAll('.stat-card');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 200);
            }
        });
    }, { threshold: 0.1 });

    statCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease-out';
        observer.observe(card);
    });
});

function showDetail(id) {
    fetch(`/pembelian/${id}/detail`)
        .then(res => res.text())
        .then(html => {
            document.getElementById('modalContent').innerHTML = html;
            
            const modal = document.getElementById('detailModal');
            const modalContent = modal.querySelector('.modal-content');
            
            modal.classList.add('active');
            
            setTimeout(() => {
                modalContent.classList.add('show');
            }, 10);
        })
        .catch(err => {
            console.error('Error fetching detail:', err);
            document.getElementById('modalContent').innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                    <p>Gagal memuat detail pembelian</p>
                </div>
            `;
            
            const modal = document.getElementById('detailModal');
            modal.classList.add('active');
            setTimeout(() => {
                modal.querySelector('.modal-content').classList.add('show');
            }, 10);
        });
}

function closeDetail() {
    const modal = document.getElementById('detailModal');
    const modalContent = modal.querySelector('.modal-content');
    
    modalContent.classList.remove('show');
    
    setTimeout(() => {
        modal.classList.remove('active');
    }, 300);
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('detailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDetail();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDetail();
        }
    });
});
</script>
@endsection