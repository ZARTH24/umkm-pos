@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<style>
    /* Animasi dasar */
    .fade-in-smooth {
        animation: fadeInSmooth .8s ease-out both;
    }
    
    @keyframes fadeInSmooth {
        from { opacity: 0; transform: translateY(12px); filter: blur(8px); }
        to   { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

    /* Card dengan efek glassmorphism */
    .glass-card {
        background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.8));
        backdrop-filter: blur(15px) saturate(1.3);
        border-radius: 20px;
        padding: 2rem;
        transition: all 0.4s cubic-bezier(0.2, 0.9, 0.3, 1);
        box-shadow: 0 12px 32px rgba(8,15,30,0.08);
        border: 1px solid rgba(255,255,255,0.7);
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
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
        transition: left 0.8s;
    }

    .glass-card:hover::before {
        left: 100%;
    }

    /* Input fields dengan animasi */
    .form-input {
        background: rgba(255,255,255,0.8);
        border: 2px solid rgba(226, 232, 240, 0.8);
        border-radius: 12px;
        padding: 0.875rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .form-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1), 0 4px 16px rgba(59, 130, 246, 0.15);
        transform: translateY(-2px);
        background: rgba(255,255,255,0.95);
    }

    .form-input:hover {
        border-color: #cbd5e1;
        transform: translateY(-1px);
    }

    /* Label dengan animasi */
    .form-label {
        display: block;
        font-weight: 600;
        font-size: 0.9rem;
        color: #374151;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
        position: relative;
        padding-left: 0.5rem;
        border-left: 3px solid transparent;
    }

    .form-input:focus + .form-label,
    .form-select:focus + .form-label {
        border-left-color: #3b82f6;
        padding-left: 0.75rem;
        color: #1e40af;
    }

    /* Select styling */
    .form-select {
        background: rgba(255,255,255,0.8);
        border: 2px solid rgba(226, 232, 240, 0.8);
        border-radius: 12px;
        padding: 0.875rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.75rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
    }

    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1), 0 4px 16px rgba(59, 130, 246, 0.15);
        transform: translateY(-2px);
        background-color: rgba(255,255,255,0.95);
    }

    /* Tombol dengan animasi */
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 16px rgba(59, 130, 246, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.6s;
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
    }

    .btn-secondary {
        background: rgba(255,255,255,0.9);
        color: #374151;
        border: 2px solid #e5e7eb;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-secondary:hover {
        background: rgba(249, 250, 251, 0.9);
        border-color: #d1d5db;
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }

    /* Profit indicator */
    .profit-indicator {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        margin-top: 1rem;
        animation: slideInUp 0.5s ease-out;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Error styling */
    .error-message {
        background: linear-gradient(135deg, #fef2f2, #fecaca);
        color: #dc2626;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        margin-top: 0.5rem;
        border-left: 3px solid #dc2626;
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    /* Stagger animation untuk form groups */
    .form-group {
        opacity: 0;
        transform: translateY(10px);
        animation: fadeInUp 0.6s ease-out forwards;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .glass-card {
            padding: 1.5rem;
            margin: 0 -1rem;
            border-radius: 16px;
        }
    }
</style>

<div class="max-w-5xl mx-auto fade-in-smooth">
    <!-- Header -->
    <div class="mb-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl mb-4 shadow-lg">
            <i class="fas fa-box text-2xl text-white"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Produk Baru</h1>
        <p class="text-gray-600 text-lg">Isi form berikut untuk menambah produk baru ke dalam sistem</p>
    </div>

    <!-- Form -->
    <div class="glass-card">
        <form action="{{ route('produk.store') }}" method="POST" id="productForm">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Kode Barang -->
                <div class="form-group" style="animation-delay: 0.1s">
                    <label for="kode_barang" class="form-label">
                        <i class="fas fa-barcode mr-2"></i>Kode Barang *
                    </label>
                    <input type="text" 
                           id="kode_barang" 
                           name="kode_barang" 
                           value="{{ old('kode_barang') }}"
                           class="form-input w-full"
                           placeholder="PRD001"
                           required>
                    @error('kode_barang')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Produk -->
                <div class="form-group" style="animation-delay: 0.2s">
                    <label for="nama_produk" class="form-label">
                        <i class="fas fa-tag mr-2"></i>Nama Produk *
                    </label>
                    <input type="text" 
                           id="nama_produk" 
                           name="nama_produk" 
                           value="{{ old('nama_produk') }}"
                           class="form-input w-full"
                           placeholder="Nama produk"
                           required>
                    @error('nama_produk')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div class="form-group" style="animation-delay: 0.3s">
                    <label for="kategori_id" class="form-label">
                        <i class="fas fa-folder mr-2"></i>Kategori *
                    </label>
                    <select id="kategori_id" 
                            name="kategori_id"
                            class="form-select w-full"
                            required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Satuan -->
                <div class="form-group" style="animation-delay: 0.4s">
                    <label for="satuan_id" class="form-label">
                        <i class="fas fa-weight-hanging mr-2"></i>Satuan *
                    </label>
                    <select id="satuan_id" 
                            name="satuan_id"
                            class="form-select w-full"
                            required>
                        <option value="">Pilih Satuan</option>
                        @foreach($satuans as $satuan)
                            <option value="{{ $satuan->id }}" {{ old('satuan_id') == $satuan->id ? 'selected' : '' }}>
                                {{ $satuan->nama_satuan }}
                            </option>
                        @endforeach
                    </select>
                    @error('satuan_id')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga Modal -->
                <div class="form-group" style="animation-delay: 0.5s">
                    <label for="harga_modal" class="form-label">
                        <i class="fas fa-money-bill-wave mr-2"></i>Harga Modal *
                    </label>
                    <input type="number" 
                           id="harga_modal" 
                           name="harga_modal" 
                           value="{{ old('harga_modal') }}"
                           class="form-input w-full"
                           placeholder="0"
                           min="0"
                           required>
                    @error('harga_modal')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga Jual -->
                <div class="form-group" style="animation-delay: 0.6s">
                    <label for="harga_jual" class="form-label">
                        <i class="fas fa-tags mr-2"></i>Harga Jual *
                    </label>
                    <input type="number" 
                           id="harga_jual" 
                           name="harga_jual" 
                           value="{{ old('harga_jual') }}"
                           class="form-input w-full"
                           placeholder="0"
                           min="0"
                           required>
                    @error('harga_jual')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok -->
                <div class="form-group" style="animation-delay: 0.7s">
                    <label for="stok" class="form-label">
                        <i class="fas fa-boxes mr-2"></i>Stok Awal *
                    </label>
                    <input type="number" 
                           id="stok" 
                           name="stok" 
                           value="{{ old('stok', 0) }}"
                           class="form-input w-full"
                           placeholder="0"
                           min="0"
                           required>
                    @error('stok')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="form-group" style="animation-delay: 0.8s">
                    <label for="status" class="form-label">
                        <i class="fas fa-toggle-on mr-2"></i>Status
                    </label>
                    <select id="status" 
                            name="status"
                            class="form-select w-full">
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="form-group mt-8" style="animation-delay: 0.9s">
                <label for="deskripsi" class="form-label">
                    <i class="fas fa-align-left mr-2"></i>Deskripsi
                </label>
                <textarea id="deskripsi" 
                          name="deskripsi" 
                          rows="4"
                          class="form-input w-full resize-none"
                          placeholder="Deskripsi produk (opsional)">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <!-- Profit Indicator -->
            <div id="profitIndicator" class="profit-indicator hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-semibold">Analisis Keuntungan</div>
                        <div id="profitDetails" class="text-sm opacity-90"></div>
                    </div>
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-end space-y-4 sm:space-y-0 sm:space-x-4 mt-10 pt-8 border-t border-gray-200 border-opacity-50">
                <a href="{{ route('produk.index') }}" 
                   class="btn-secondary text-center transition-all duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit" 
                        class="btn-primary transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hargaModal = document.getElementById('harga_modal');
        const hargaJual = document.getElementById('harga_jual');
        const profitIndicator = document.getElementById('profitIndicator');
        const profitDetails = document.getElementById('profitDetails');

        function calculateProfit() {
            const modal = parseInt(hargaModal.value) || 0;
            const jual = parseInt(hargaJual.value) || 0;
            
            if (modal > 0 && jual > 0) {
                const profit = jual - modal;
                const margin = ((profit / modal) * 100).toFixed(2);
                
                if (profit > 0) {
                    profitDetails.innerHTML = `
                        Keuntungan: <strong>Rp ${profit.toLocaleString()}</strong> | 
                        Margin: <strong>${margin}%</strong>
                    `;
                    profitIndicator.classList.remove('hidden');
                } else if (profit < 0) {
                    profitDetails.innerHTML = `
                        <span class="text-yellow-200">Warning: Harga jual lebih rendah dari harga modal</span>
                    `;
                    profitIndicator.style.background = 'linear-gradient(135deg, #f59e0b, #d97706)';
                    profitIndicator.classList.remove('hidden');
                } else {
                    profitIndicator.classList.add('hidden');
                }
            } else {
                profitIndicator.classList.add('hidden');
            }
        }

        hargaModal.addEventListener('input', calculateProfit);
        hargaJual.addEventListener('input', calculateProfit);

        // Auto generate product code if empty
        const kodeBarangInput = document.getElementById('kode_barang');
        const namaProdukInput = document.getElementById('nama_produk');
        
        namaProdukInput.addEventListener('blur', function() {
            if (!kodeBarangInput.value) {
                const nama = namaProdukInput.value.trim();
                if (nama) {
                    const code = 'PRD' + Math.random().toString(36).substr(2, 6).toUpperCase();
                    kodeBarangInput.value = code;
                    
                    // Add animation effect
                    kodeBarangInput.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        kodeBarangInput.style.transform = 'scale(1)';
                    }, 300);
                }
            }
        });

        // Form submission animation
        const form = document.getElementById('productForm');
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
            submitBtn.disabled = true;
        });
    });
</script>
@endsection