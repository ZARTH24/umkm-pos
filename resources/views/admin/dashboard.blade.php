@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<style>
    /* Animasi dasar */
    .fade-in-smooth {
        animation: fadeInSmooth .7s ease-out both;
    }
    
    @keyframes fadeInSmooth {
        from { opacity: 0; transform: translateY(8px); filter: blur(6px); }
        to   { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

    /* Card dengan efek glassmorphism */
    .glass-card {
        background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.8));
        backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 1.5rem;
        transition: all 0.4s cubic-bezier(0.2, 0.9, 0.3, 1);
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        border: 1px solid rgba(255,255,255,0.6);
        position: relative;
        overflow: hidden;
    }

    .glass-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.7s;
    }

    .glass-card:hover::before {
        left: 100%;
    }

    .glass-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    }

    /* Badge dengan animasi mengambang */
    .float-badge {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(2,6,23,0.08);
        transition: all 0.4s ease;
        animation: floatSlow 5s ease-in-out infinite;
        position: relative;
        overflow: hidden;
    }

    .float-badge::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
        transform: scale(0);
        transition: transform 0.5s ease;
    }

    .float-badge:hover::after {
        transform: scale(1);
    }

    .float-badge:hover {
        animation-play-state: paused;
        transform: scale(1.1) rotate(5deg);
    }

    @keyframes floatSlow {
        0% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
        100% { transform: translateY(0); }
    }

    /* Animasi teks dan angka */
    .stat-number {
        font-weight: 700;
        font-size: 1.8rem;
        color: #111827;
        position: relative;
        display: inline-block;
    }

    .stat-number::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        transition: width 0.5s ease;
    }

    .glass-card:hover .stat-number::after {
        width: 100%;
    }

    /* Tombol aksi dengan efek partikel */
    .action-btn {
        border-radius: 12px;
        padding: 0.7rem 1.2rem;
        display: inline-flex;
        gap: 0.6rem;
        align-items: center;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.7s;
    }

    .action-btn:hover::before {
        left: 100%;
    }

    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    /* Tabel modern dengan efek hover */
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead th {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        padding: 1rem 1.25rem;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        border-bottom: 2px solid #e2e8f0;
        position: relative;
        overflow: hidden;
    }

    .modern-table thead th::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        transition: width 0.3s ease;
    }

    .modern-table thead th:hover::after {
        width: 100%;
    }

    .modern-table tbody tr {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .modern-table tbody tr::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    .modern-table tbody tr:hover::before {
        transform: scaleY(1);
    }

    .modern-table tbody tr:hover {
        background: rgba(59,130,246,0.04);
        transform: translateX(4px);
    }

    .modern-table tbody td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    /* Dot aktivitas dengan animasi */
    .activity-dot {
        width: 10px;
        height: 10px;
        border-radius: 999px;
        position: relative;
    }

    .activity-dot::after {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        border-radius: 999px;
        animation: pulseDot 2s infinite;
    }

    @keyframes pulseDot {
        0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); }
        70% { box-shadow: 0 0 0 6px rgba(59, 130, 246, 0); }
        100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
    }

    /* Scroll area dengan efek gradien */
    .card-scroll {
        max-height: 340px;
        overflow: auto;
        position: relative;
    }

    .card-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .card-scroll::-webkit-scrollbar-track {
        background: rgba(241,245,249,0.5);
        border-radius: 10px;
    }

    .card-scroll::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        border-radius: 10px;
    }

    /* Efek pulse untuk penjualan hari ini */
    .pulse {
        position: relative;
    }

    .pulse::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 20px;
        box-shadow: 0 0 0 0 rgba(99,102,241,0.2);
        animation: pulseAnim 2.4s infinite;
        z-index: -1;
    }

    @keyframes pulseAnim {
        0% { box-shadow: 0 0 0 0 rgba(99,102,241,0.2); }
        70% { box-shadow: 0 0 0 15px rgba(99,102,241,0); }
        100% { box-shadow: 0 0 0 0 rgba(99,102,241,0); }
    }

    /* Animasi untuk elemen yang muncul berurutan */
    .stagger-item {
        opacity: 0;
        transform: translateY(10px);
    }

    /* Typography */
    .muted { color: #6b7280; }

    /* Loading animation */
    .loading-bar {
        height: 3px;
        width: 0;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        position: absolute;
        top: 0;
        left: 0;
        border-radius: 20px 20px 0 0;
        animation: loading 1.5s ease-in-out forwards;
    }

    @keyframes loading {
        0% { width: 0; }
        100% { width: 100%; }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .float-badge { 
            width: 50px; 
            height: 50px; 
        }
        .stat-number { 
            font-size: 1.4rem; 
        }
        .glass-card {
            padding: 1rem;
        }
    }
</style>

<div class="space-y-6 fade-in-smooth">
    <!-- Loading bar animasi -->
    <div class="loading-bar"></div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="statsGrid">
        <!-- Total Produk -->
        <div class="glass-card flex items-center gap-4 stagger-item">
            <div class="float-badge bg-blue-100 text-blue-600">
                <i class="fas fa-box text-2xl"></i>
            </div>
            <div>
                <div class="muted text-sm">Total Produk</div>
                <div class="stat-number">{{ \App\Models\Produk::count() }}</div>
                <div class="text-xs muted mt-1">Produk terdaftar</div>
            </div>
        </div>

        <!-- Total Stok -->
        <div class="glass-card flex items-center gap-4 stagger-item">
            <div class="float-badge bg-green-100 text-green-600">
                <i class="fas fa-layer-group text-2xl"></i>
            </div>
            <div>
                <div class="muted text-sm">Total Stok</div>
                <div class="stat-number">{{ \App\Models\Produk::sum('stok') }}</div>
                <div class="text-xs muted mt-1">Jumlah unit tersedia</div>
            </div>
        </div>

        <!-- Penjualan Hari Ini -->
        <div class="glass-card flex items-center gap-4 pulse stagger-item">
            <div class="float-badge bg-yellow-100 text-yellow-600">
                <i class="fas fa-shopping-cart text-2xl"></i>
            </div>
            <div>
                <div class="muted text-sm">Penjualan Hari Ini</div>
                <div class="stat-number">Rp {{ number_format(\App\Models\TransaksiPenjualan::whereDate('created_at', today())->sum('total'), 0, ',', '.') }}</div>
                <div class="text-xs muted mt-1">Per hari ini</div>
            </div>
        </div>

        <!-- Total Supplier -->
        <div class="glass-card flex items-center gap-4 stagger-item">
            <div class="float-badge bg-purple-100 text-purple-600">
                <i class="fas fa-truck text-2xl"></i>
            </div>
            <div>
                <div class="muted text-sm">Total Supplier</div>
                <div class="stat-number">{{ \App\Models\Supplier::count() }}</div>
                <div class="text-xs muted mt-1">Mitra pemasok</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions + Activities -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Quick Actions Card -->
        <div class="glass-card stagger-item">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
                <div class="flex items-center gap-2">
                    <a href="{{ route('penjualan.create') }}" class="action-btn bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <i class="fas fa-cash-register"></i>
                        <span class="text-sm">Jual Cepat</span>
                    </a>
                    <a href="{{ route('pembelian.create') }}" class="action-btn bg-gradient-to-r from-green-600 to-emerald-500 text-white">
                        <i class="fas fa-cart-plus"></i>
                        <span class="text-sm">Beli Stok</span>
                    </a>
                </div>
            </div>

            <p class="muted text-sm mb-3">Akses cepat untuk transaksi utama.</p>

            <!-- small KPIs row -->
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3 rounded-lg bg-white/60 border border-gray-100 text-center stagger-item">
                    <div class="muted text-xs">Produk Habis</div>
                    <div class="font-semibold text-lg text-red-600">
                        {{ \App\Models\Produk::where('stok', '<=', 0)->count() }}
                    </div>
                </div>
                <div class="p-3 rounded-lg bg-white/60 border border-gray-100 text-center stagger-item">
                    <div class="muted text-xs">Stok Menipis (&le;5)</div>
                    <div class="font-semibold text-lg text-yellow-600">
                        {{ \App\Models\Produk::where('stok', '<=', 5)->count() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Card -->
        <div class="glass-card stagger-item">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terbaru</h3>
                <div class="muted text-sm">Live feed</div>
            </div>

            <div class="card-scroll space-y-3">
                @php
                    $recentSales = \App\Models\TransaksiPenjualan::with('user')->latest()->take(8)->get();
                    $recentPurch = \App\Models\TransaksiPembelian::with('supplier')->latest()->take(8)->get();
                @endphp

                @foreach($recentSales as $s)
                    <div class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="activity-dot bg-blue-500"></div>
                            <div>
                                <div class="text-sm font-medium text-gray-800">Penjualan #{{ $s->id }}</div>
                                <div class="text-xs muted">{{ $s->user->name ?? 'User' }} • {{ $s->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-semibold text-green-600">Rp {{ number_format($s->total,0,',','.') }}</div>
                    </div>
                @endforeach

                @foreach($recentPurch as $p)
                    <div class="flex items-center justify-between p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="activity-dot bg-green-400"></div>
                            <div>
                                <div class="text-sm font-medium text-gray-800">Pembelian #{{ $p->id }}</div>
                                <div class="text-xs muted">{{ $p->supplier->nama_supplier ?? 'Supplier' }} • {{ $p->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-semibold text-blue-600">Rp {{ number_format($p->total,0,',','.') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Tables area: Products + Sales -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Products Table -->
        <div class="glass-card stagger-item">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Produk Terbaru</h3>
                <div class="muted text-sm">{{ \App\Models\Produk::count() }} item</div>
            </div>

            <div class="overflow-x-auto">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="text-left">Kode</th>
                            <th class="text-left">Nama</th>
                            <th class="text-left">Kategori</th>
                            <th class="text-left">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Produk::with('kategori')->latest()->take(8)->get() as $pr)
                        <tr>
                            <td class="text-sm font-mono text-blue-600">{{ $pr->kode_barang ?? '-' }}</td>
                            <td class="text-sm font-medium text-gray-900">{{ $pr->nama_produk }}</td>
                            <td class="text-sm text-gray-600">{{ $pr->kategori->nama_kategori ?? '-' }}</td>
                            <td class="text-sm font-semibold {{ $pr->stok <= 5 ? 'text-red-600' : 'text-gray-900' }}">{{ $pr->stok }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sales Table -->
        <div class="glass-card stagger-item">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Penjualan Terakhir</h3>
                <div class="muted text-sm">{{ \App\Models\TransaksiPenjualan::count() }} transaksi</div>
            </div>

            <div class="overflow-x-auto">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th class="text-left">ID</th>
                            <th class="text-left">Kasir</th>
                            <th class="text-left">Total</th>
                            <th class="text-left">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\TransaksiPenjualan::with('user')->latest()->take(8)->get() as $t)
                        <tr>
                            <td class="text-sm text-gray-700">#{{ $t->id }}</td>
                            <td class="text-sm text-gray-900">{{ $t->user->name ?? 'User' }}</td>
                            <td class="text-sm font-semibold text-green-600">Rp {{ number_format($t->total,0,',','.') }}</td>
                            <td class="text-sm muted">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Animasi untuk elemen yang muncul berurutan
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi loading bar
        const loadingBar = document.querySelector('.loading-bar');
        if (loadingBar) {
            loadingBar.style.width = '100%';
        }

        // Animasi stagger untuk elemen
        const staggerItems = document.querySelectorAll('.stagger-item');
        staggerItems.forEach((item, index) => {
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
                item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            }, 200 + (index * 100));
        });

        // Add interactive effects to cards
        const glassCards = document.querySelectorAll('.glass-card');
        glassCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Add click effects to action buttons
        const actionBtns = document.querySelectorAll('.action-btn');
        actionBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Add ripple effect
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple-effect');
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Add CSS for ripple effect
        const style = document.createElement('style');
        style.textContent = `
            .ripple-effect {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple-animation 0.6s linear;
            }
            
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    });
</script>
@endsection