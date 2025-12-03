@extends('layouts.admin')

@section('title', 'Tambah Supplier')
@section('description', 'Tambah mitra pemasok baru untuk kelancaran bisnis')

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

    /* Glassmorphism card */
    .glass-card {
        background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.8));
        backdrop-filter: blur(15px);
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
    .form-input, .form-textarea {
        background: rgba(255,255,255,0.8);
        border: 2px solid rgba(226, 232, 240, 0.8);
        border-radius: 12px;
        padding: 0.875rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        resize: vertical;
    }

    .form-input:focus, .form-textarea:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1), 0 4px 16px rgba(5, 150, 105, 0.15);
        transform: translateY(-2px);
        background: rgba(255,255,255,0.95);
    }

    .form-input:hover, .form-textarea:hover {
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
    .form-textarea:focus + .form-label {
        border-left-color: #059669;
        padding-left: 0.75rem;
        color: #065f46;
    }

    /* Tombol dengan animasi */
    .btn-primary {
        background: linear-gradient(135deg, #059669, #065f46);
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 16px rgba(5, 150, 105, 0.3);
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
        box-shadow: 0 8px 25px rgba(5, 150, 105, 0.4);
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

    /* Form group animation */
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

    /* Character counter */
    .char-counter {
        font-size: 0.75rem;
        color: #6b7280;
        text-align: right;
        margin-top: 0.25rem;
    }

    .char-counter.warning {
        color: #f59e0b;
    }

    .char-counter.danger {
        color: #dc2626;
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

<div class="max-w-2xl mx-auto fade-in-smooth">
    <!-- Header -->
    <div class="mb-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl mb-4 shadow-lg">
            <i class="fas fa-plus text-2xl text-white"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Supplier Baru</h1>
        <p class="text-gray-600 text-lg">Tambah mitra pemasok baru untuk kelancaran bisnis</p>
    </div>

    <!-- Form -->
    <div class="glass-card">
        <form action="{{ route('supplier.store') }}" method="POST" id="supplierForm">
            @csrf

            <div class="grid grid-cols-1 gap-6">
                <!-- Nama Supplier -->
                <div class="form-group" style="animation-delay: 0.1s">
                    <label for="nama_supplier" class="form-label">
                        <i class="fas fa-building mr-2"></i>Nama Supplier *
                    </label>
                    <input type="text" 
                           id="nama_supplier" 
                           name="nama_supplier" 
                           value="{{ old('nama_supplier') }}"
                           class="form-input w-full"
                           placeholder="Nama perusahaan atau individu"
                           required
                           autofocus>
                    @error('nama_supplier')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kontak -->
                <div class="form-group" style="animation-delay: 0.2s">
                    <label for="kontak" class="form-label">
                        <i class="fas fa-phone mr-2"></i>Kontak
                    </label>
                    <input type="text" 
                           id="kontak" 
                           name="kontak" 
                           value="{{ old('kontak') }}"
                           class="form-input w-full"
                           placeholder="Nomor telepon/HP/Email">
                    @error('kontak')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat -->
                <div class="form-group" style="animation-delay: 0.3s">
                    <label for="alamat" class="form-label">
                        <i class="fas fa-map-marker-alt mr-2"></i>Alamat
                    </label>
                    <textarea id="alamat" 
                              name="alamat" 
                              rows="3"
                              class="form-textarea w-full"
                              placeholder="Alamat lengkap supplier">{{ old('alamat') }}</textarea>
                    <div class="char-counter" id="alamatCounter">
                        <span id="alamatChars">0</span>/500 karakter
                    </div>
                    @error('alamat')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Catatan -->
                <div class="form-group" style="animation-delay: 0.4s">
                    <label for="catatan" class="form-label">
                        <i class="fas fa-sticky-note mr-2"></i>Catatan
                    </label>
                    <textarea id="catatan" 
                              name="catatan" 
                              rows="2"
                              class="form-textarea w-full"
                              placeholder="Catatan tambahan tentang supplier">{{ old('catatan') }}</textarea>
                    <div class="char-counter" id="catatanCounter">
                        <span id="catatanChars">0</span>/200 karakter
                    </div>
                    @error('catatan')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-end space-y-4 sm:space-y-0 sm:space-x-4 mt-8 pt-6 border-t border-gray-200 border-opacity-50">
                <a href="{{ route('supplier.index') }}" 
                   class="btn-secondary text-center transition-all duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit" 
                        class="btn-primary transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Supplier
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alamatTextarea = document.getElementById('alamat');
        const catatanTextarea = document.getElementById('catatan');
        const alamatCounter = document.getElementById('alamatCounter');
        const catatanCounter = document.getElementById('catatanCounter');
        const alamatChars = document.getElementById('alamatChars');
        const catatanChars = document.getElementById('catatanChars');

        // Character counter for alamat
        alamatTextarea.addEventListener('input', function() {
            const length = this.value.length;
            alamatChars.textContent = length;
            
            if (length > 450) {
                alamatCounter.classList.add('warning');
                alamatCounter.classList.remove('danger');
            } else if (length > 490) {
                alamatCounter.classList.remove('warning');
                alamatCounter.classList.add('danger');
            } else {
                alamatCounter.classList.remove('warning', 'danger');
            }
        });

        // Character counter for catatan
        catatanTextarea.addEventListener('input', function() {
            const length = this.value.length;
            catatanChars.textContent = length;
            
            if (length > 180) {
                catatanCounter.classList.add('warning');
                catatanCounter.classList.remove('danger');
            } else if (length > 190) {
                catatanCounter.classList.remove('warning');
                catatanCounter.classList.add('danger');
            } else {
                catatanCounter.classList.remove('warning', 'danger');
            }
        });

        // Initialize character counts
        alamatChars.textContent = alamatTextarea.value.length;
        catatanChars.textContent = catatanTextarea.value.length;

        // Form submission animation
        const form = document.getElementById('supplierForm');
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
            submitBtn.disabled = true;
        });
        
        // Auto-focus input
        document.getElementById('nama_supplier').focus();
    });
</script>
@endsection