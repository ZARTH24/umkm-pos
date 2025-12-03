@extends('layouts.admin')

@section('title', 'Daftar Produk')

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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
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
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    }

    /* Search bar styling */
    .search-container {
        position: relative;
        max-width: 400px;
    }

    .search-input {
        background: rgba(255,255,255,0.9);
        border: 2px solid rgba(102, 126, 234, 0.2);
        border-radius: 12px;
        padding: 12px 45px 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .search-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1), 0 4px 20px rgba(102, 126, 234, 0.15);
        transform: translateY(-2px);
    }

    .search-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #667eea;
        transition: transform 0.3s ease;
    }

    .search-input:focus + .search-icon {
        transform: translateY(-50%) scale(1.1);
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
        background: rgba(102, 126, 234, 0.03);
        transform: translateX(4px);
    }

    .modern-table tbody td {
        padding: 16px 20px;
        vertical-align: middle;
    }

    .modern-table tbody td:last-child {
        text-align: center;
    }

    /* Status badges */
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        transition: all 0.3s ease;
    }

    .status-active {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
    }

    .status-inactive {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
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

    .btn-edit {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    /* Stock indicator */
    .stock-indicator {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s ease;
    }

    .stock-low {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        animation: pulse 2s infinite;
    }

    .stock-out {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        animation: shake 0.5s ease-in-out;
    }

    .stock-good {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-2px); }
        75% { transform: translateX(2px); }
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
    .stat-card-total {
        --gradient-start: #667eea;
        --gradient-end: #764ba2;
        --icon-shadow: rgba(102, 126, 234, 0.4);
    }

    .stat-card-warning {
        --gradient-start: #f59e0b;
        --gradient-end: #d97706;
        --icon-shadow: rgba(245, 158, 11, 0.4);
    }

    .stat-card-danger {
        --gradient-start: #ef4444;
        --gradient-end: #dc2626;
        --icon-shadow: rgba(239, 68, 68, 0.4);
    }

    .stat-card-success {
        --gradient-start: #10b981;
        --gradient-end: #059669;
        --icon-shadow: rgba(16, 185, 129, 0.4);
    }

    /* Header content alignment */
    .header-content {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Product icon styling */
    .product-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        flex-shrink: 0;
    }

    /* Category badge */
    .category-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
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
        
        .product-icon {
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
                            <i class="fas fa-box text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold">Daftar Produk</h1>
                            <p class="text-blue-100 text-base lg:text-lg opacity-90 mt-1">
                                Kelola semua produk dalam sistem inventory Anda
                            </p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('produk.create') }}" 
                   class="btn-anim self-start lg:self-center">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Produk</span>
                </a>
            </div>

            <!-- IMPROVED STATS CARDS - LEBIH ESTETIK -->
            <div class="stats-grid">
                <!-- Total Produk -->
                <div class="stat-card stat-card-total">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                <div class="stat-value">{{ $produks->count() }}</div>
                                <div class="stat-label">Total Produk</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-boxes stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-chart-line"></i>
                            <span>Semua terdaftar</span>
                        </div>
                    </div>
                </div>

                <!-- Stok Baik -->
                <div class="stat-card stat-card-success">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                @php
                                    $goodStock = $produks->where('stok', '>', 5)->count();
                                @endphp
                                <div class="stat-value">{{ $goodStock }}</div>
                                <div class="stat-label">Stok Baik</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-check-circle stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>Stok aman</span>
                        </div>
                    </div>
                </div>

                <!-- Stok Rendah -->
                <div class="stat-card stat-card-warning">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                @php
                                    $lowStock = $produks->where('stok', '<=', 5)->where('stok', '>', 0)->count();
                                @endphp
                                <div class="stat-value">{{ $lowStock }}</div>
                                <div class="stat-label">Stok Rendah</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-exclamation-triangle stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-down">
                            <i class="fas fa-arrow-down"></i>
                            <span>Perlu restock</span>
                        </div>
                    </div>
                </div>

                <!-- Stok Habis -->
                <div class="stat-card stat-card-danger">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                @php
                                    $outOfStock = $produks->where('stok', 0)->count();
                                @endphp
                                <div class="stat-value">{{ $outOfStock }}</div>
                                <div class="stat-label">Stok Habis</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-times-circle stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-down">
                            <i class="fas fa-exclamation"></i>
                            <span>Perhatian khusus</span>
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
                           placeholder="Cari produk..." 
                           class="search-input w-full lg:w-80"
                           id="searchInput">
                    <div class="search-icon">
                        <i class="fas fa-search"></i>
                    </div>
                </div>

                <div class="flex gap-3 flex-wrap">
                    <select class="search-input w-auto" id="categoryFilter">
                        <option value="">Semua Kategori</option>
                        <!-- Kategori akan diisi via JavaScript -->
                    </select>
                    
                    <select class="search-input w-auto" id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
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
                                <th class="w-2/12">Kode</th>
                                <th class="w-3/12">Nama Produk</th>
                                <th class="w-2/12">Kategori</th>
                                <th class="w-1/12">Satuan</th>
                                <th class="w-2/12">Harga Jual</th>
                                <th class="w-1/12">Stok</th>
                                <th class="w-1/12">Status</th>
                                <th class="w-2/12 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produks as $index => $produk)
                            <tr class="fade-slide product-row" 
                                data-name="{{ strtolower($produk->nama_produk) }}"
                                data-category="{{ strtolower($produk->kategori->nama_kategori ?? '') }}"
                                data-status="{{ $produk->status }}"
                                style="animation-delay: {{ $index * 0.1 }}s">
                                <!-- KOLOM 1: Kode -->
                                <td class="font-mono font-bold text-blue-600">
                                    {{ $produk->kode_barang }}
                                </td>
                                
                                <!-- KOLOM 2: Nama Produk -->
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="product-icon">
                                            <i class="fas fa-box"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $produk->nama_produk }}</div>
                                            @if($produk->deskripsi)
                                                <div class="text-xs text-gray-500 mt-1">{{ Str::limit($produk->deskripsi, 50) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- KOLOM 3: Kategori -->
                                <td>
                                    <span class="category-badge">
                                        <i class="fas fa-tag"></i>
                                        {{ $produk->kategori->nama_kategori ?? '-' }}
                                    </span>
                                </td>
                                
                                <!-- KOLOM 4: Satuan -->
                                <td class="text-gray-600">
                                    {{ $produk->satuan->nama_satuan ?? '-' }}
                                </td>
                                
                                <!-- KOLOM 5: Harga Jual -->
                                <td class="text-right font-bold text-green-600">
                                    Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                                </td>
                                
                                <!-- KOLOM 6: Stok -->
                                <td class="text-center">
                                    @php
                                        $stockClass = 'stock-good';
                                        if($produk->stok == 0) {
                                            $stockClass = 'stock-out';
                                        } elseif($produk->stok <= 5) {
                                            $stockClass = 'stock-low';
                                        }
                                    @endphp
                                    <span class="stock-indicator {{ $stockClass }}">
                                        {{ $produk->stok }}
                                    </span>
                                </td>
                                
                                <!-- KOLOM 7: Status -->
                                <td class="text-center">
                                    <span class="status-badge {{ $produk->status == 'aktif' ? 'status-active' : 'status-inactive' }}">
                                        {{ $produk->status }}
                                    </span>
                                </td>
                                
                                <!-- KOLOM 8: Aksi -->
                                <td>
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('produk.edit', $produk->id) }}" 
                                           class="action-btn btn-edit">
                                            <i class="fas fa-edit"></i>
                                            <span class="hidden sm:inline">Edit</span>
                                        </a>
                                        
                                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="action-btn btn-delete"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                <i class="fas fa-trash"></i>
                                                <span class="hidden sm:inline">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                            @if($produks->count() == 0)
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fas fa-box-open"></i>
                                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada produk</h3>
                                        <p class="text-gray-500 mb-4">Belum ada produk yang terdaftar dalam sistem.</p>
                                        <a href="{{ route('produk.create') }}" class="btn-anim">
                                            <i class="fas fa-plus"></i>
                                            Tambah Produk Pertama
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
            @if($produks->count() > 0)
            <div class="mt-4 text-sm text-gray-600">
                Menampilkan <span class="font-semibold">{{ $produks->count() }}</span> produk
            </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const statusFilter = document.getElementById('statusFilter');
    const productRows = document.querySelectorAll('.product-row');
    
    // Extract unique categories from table
    const categories = new Set();
    productRows.forEach(row => {
        const category = row.dataset.category;
        if (category && category !== '-') {
            categories.add(category);
        }
    });
    
    // Populate category filter
    categories.forEach(category => {
        const option = document.createElement('option');
        option.value = category;
        option.textContent = category.charAt(0).toUpperCase() + category.slice(1);
        categoryFilter.appendChild(option);
    });
    
    function filterProducts() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedCategory = categoryFilter.value;
        const selectedStatus = statusFilter.value;
        
        productRows.forEach(row => {
            const name = row.dataset.name;
            const category = row.dataset.category;
            const status = row.dataset.status;
            
            const matchesSearch = name.includes(searchTerm);
            const matchesCategory = !selectedCategory || category === selectedCategory;
            const matchesStatus = !selectedStatus || status === selectedStatus;
            
            if (matchesSearch && matchesCategory && matchesStatus) {
                row.style.display = '';
                row.style.animation = 'fadeSlide 0.5s ease-out forwards';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    searchInput.addEventListener('input', filterProducts);
    categoryFilter.addEventListener('change', filterProducts);
    statusFilter.addEventListener('change', filterProducts);
    
    // Add loading animation to action buttons
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';
                submitBtn.disabled = true;
            }
        });
    });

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
</script>
@endsection