@extends('layouts.admin')

@section('title', 'Tambah Kategori')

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
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1), 0 4px 16px rgba(102, 126, 234, 0.15);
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

    .form-input:focus + .form-label {
        border-left-color: #667eea;
        padding-left: 0.75rem;
        color: #1e40af;
    }

    /* Tombol dengan animasi */
    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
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
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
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
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Kategori Baru</h1>
        <p class="text-gray-600 text-lg">Buat kategori baru untuk mengelompokkan produk</p>
    </div>

    <!-- Form -->
    <div class="glass-card">
        <form action="{{ route('kategori.store') }}" method="POST" id="categoryForm">
            @csrf

            <div class="form-group" style="animation-delay: 0.2s">
                <label for="nama_kategori" class="form-label">
                    <i class="fas fa-tag mr-2"></i>Nama Kategori *
                </label>
                <input type="text" 
                       id="nama_kategori" 
                       name="nama_kategori" 
                       value="{{ old('nama_kategori') }}"
                       class="form-input w-full"
                       placeholder="Contoh: Elektronik, Pakaian, Makanan"
                       required
                       autofocus>
                @error('nama_kategori')
                    <p class="error-message">{{ $message }}</p>
                @enderror
                
                <!-- Tips -->
                <div class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                    <i class="fas fa-lightbulb text-yellow-500"></i>
                    <span>Gunakan nama kategori yang jelas dan mudah dipahami</span>
                </div>
            </div>

            <!-- Preview -->
            <div id="categoryPreview" class="form-group mt-6 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 hidden" style="animation-delay: 0.4s">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-600 mb-1">Preview Kategori:</div>
                        <div id="previewName" class="text-lg font-semibold text-gray-800"></div>
                    </div>
                    <div class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                        <i class="fas fa-eye mr-1"></i> Preview
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-end space-y-4 sm:space-y-0 sm:space-x-4 mt-8 pt-6 border-t border-gray-200 border-opacity-50">
                <a href="{{ route('kategori.index') }}" 
                   class="btn-secondary text-center transition-all duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit" 
                        class="btn-primary transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const namaKategoriInput = document.getElementById('nama_kategori');
        const categoryPreview = document.getElementById('categoryPreview');
        const previewName = document.getElementById('previewName');
        
        // Real-time preview
        namaKategoriInput.addEventListener('input', function() {
            const value = this.value.trim();
            
            if (value) {
                previewName.textContent = value;
                categoryPreview.classList.remove('hidden');
                categoryPreview.style.animation = 'fadeInUp 0.5s ease-out';
            } else {
                categoryPreview.classList.add('hidden');
            }
        });
        
        // Form submission animation
        const form = document.getElementById('categoryForm');
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
            submitBtn.disabled = true;
        });
        
        // Auto-focus input
        namaKategoriInput.focus();
    });
</script>
@endsection