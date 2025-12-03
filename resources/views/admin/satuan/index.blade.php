@extends('layouts.admin')

@section('title', 'Manajemen Satuan')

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

    /* IMPROVED STATS CARDS - SAMA SEPERTI KATEGORI */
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
        --gradient-start: #667eea;
        --gradient-end: #764ba2;
        --icon-shadow: rgba(102, 126, 234, 0.4);
    }

    .stat-card-success {
        --gradient-start: #10b981;
        --gradient-end: #059669;
        --icon-shadow: rgba(16, 185, 129, 0.4);
    }

    .stat-card-warning {
        --gradient-start: #f59e0b;
        --gradient-end: #d97706;
        --icon-shadow: rgba(245, 158, 11, 0.4);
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

    /* Unit icon styling */
    .unit-icon {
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

    /* Date info styling */
    .date-info {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .date-info i {
        color: #9ca3af;
        margin-right: 8px;
    }

    /* Usage indicator */
    .usage-indicator {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: all 0.3s ease;
    }

    .usage-high {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .usage-medium {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .usage-low {
        background: linear-gradient(135deg, #6b7280, #4b5563);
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
        
        .unit-icon {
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
                            <i class="fas fa-weight-hanging text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold">Manajemen Satuan</h1>
                            <p class="text-blue-100 text-base lg:text-lg opacity-90 mt-1">
                                Kelola satuan pengukuran untuk konsistensi data produk
                            </p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('satuan.create') }}" 
                   class="btn-anim self-start lg:self-center">
                    <i class="fas fa-plus"></i>
                    <span>Tambah Satuan</span>
                </a>
            </div>

            <!-- IMPROVED STATS CARDS - SAMA SEPERTI KATEGORI -->
            <div class="stats-grid">
                <!-- Total Satuan -->
                <div class="stat-card stat-card-primary">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                <div class="stat-value">{{ $items->count() }}</div>
                                <div class="stat-label">Total Satuan</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-weight-hanging stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>Semua aktif</span>
                        </div>
                    </div>
                </div>

                <!-- Satuan Baru -->
                <div class="stat-card stat-card-success">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                <div class="stat-value">
                                    {{ $items->where('created_at', '>=', now()->subDays(7))->count() }}
                                </div>
                                <div class="stat-label">Satuan Baru</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-plus stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-chart-line"></i>
                            <span>7 hari terakhir</span>
                        </div>
                    </div>
                </div>

                <!-- Update Terakhir -->
                <div class="stat-card stat-card-warning">
                    <div class="stat-content">
                        <div class="stat-main">
                            <div class="stat-numbers">
                                <div class="stat-value">
                                    @if($items->count() > 0)
                                        {{ $items->sortByDesc('updated_at')->first()->updated_at->format('d/m') }}
                                    @else
                                        -
                                    @endif
                                </div>
                                <div class="stat-label">Update Terakhir</div>
                            </div>
                            <div class="stat-icon-container">
                                <i class="fas fa-clock stat-icon"></i>
                            </div>
                        </div>
                        <div class="stat-trend trend-neutral">
                            <i class="fas fa-sync"></i>
                            <span>Perubahan terbaru</span>
                        </div>
                    </div>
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
                                <th class="w-4/12">Nama Satuan</th>
                                <th class="w-2/12">Jumlah Produk</th>
                                <th class="w-3/12">Dibuat</th>
                                <th class="w-3/12">Diperbarui</th>
                                <th class="w-2/12 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $index => $item)
                            <tr class="fade-slide" style="animation-delay: {{ $index * 0.1 }}s">
                                <!-- KOLOM 1: Nama Satuan -->
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="unit-icon">
                                            <i class="fas fa-ruler"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $item->nama_satuan }}</div>
                                            @if($item->produks_count ?? 0 > 0)
                                            <div class="text-xs text-gray-500 mt-1">
                                                Digunakan oleh {{ $item->produks_count ?? 0 }} produk
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- KOLOM 2: Jumlah Produk -->
                                <td class="text-center">
                                    @php
                                        $productCount = $item->produks_count ?? 0;
                                        $usageClass = 'usage-low';
                                        if ($productCount > 10) {
                                            $usageClass = 'usage-high';
                                        } elseif ($productCount > 5) {
                                            $usageClass = 'usage-medium';
                                        }
                                    @endphp
                                    <span class="usage-indicator {{ $usageClass }}">
                                        {{ $productCount }}
                                    </span>
                                </td>
                                
                                <!-- KOLOM 3: Dibuat -->
                                <td class="text-gray-600">
                                    <div class="date-info">
                                        <div>
                                            <i class="fas fa-calendar-plus"></i>
                                            {{ $item->created_at->format('d M Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $item->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- KOLOM 4: Diperbarui -->
                                <td class="text-gray-600">
                                    <div class="date-info">
                                        <div>
                                            <i class="fas fa-history"></i>
                                            {{ $item->updated_at->format('d M Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $item->updated_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- KOLOM 5: Aksi -->
                                <td>
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('satuan.edit', $item->id) }}" 
                                           class="action-btn btn-edit">
                                            <i class="fas fa-edit"></i>
                                            <span class="hidden sm:inline">Edit</span>
                                        </a>
                                        
                                        <form action="{{ route('satuan.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="action-btn btn-delete"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus satuan {{ $item->nama_satuan }}?')">
                                                <i class="fas fa-trash"></i>
                                                <span class="hidden sm:inline">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                            @if($items->count() == 0)
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-weight-hanging"></i>
                                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Tidak ada satuan</h3>
                                        <p class="text-gray-500 mb-4">Belum ada satuan yang terdaftar dalam sistem.</p>
                                        <a href="{{ route('satuan.create') }}" class="btn-anim">
                                            <i class="fas fa-plus"></i>
                                            Tambah Satuan Pertama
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
            @if($items->count() > 0)
            <div class="mt-4 text-sm text-gray-600">
                Menampilkan <span class="font-semibold">{{ $items->count() }}</span> satuan
            </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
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
});
</script>
@endsection