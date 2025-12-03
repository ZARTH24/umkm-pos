@extends('layouts.admin')

@section('title', 'Edit Supplier')
@section('description', 'Perbarui data mitra pemasok')

@section('content')
<style>
    /* Gunakan style yang sama dengan form tambah */
    .fade-in-smooth {
        animation: fadeInSmooth .8s ease-out both;
    }
    
    @keyframes fadeInSmooth {
        from { opacity: 0; transform: translateY(12px); filter: blur(8px); }
        to   { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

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

    .error-message {
        background: linear-gradient(135deg, #fef2f2, #fecaca);
        color: #dc2626;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        margin-top: 0.5rem;
        border-left: 3px solid #dc2626;
        animation: shake 0.5s ease-in-out;
    }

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

    .char-counter {
        font-size: 0.75rem;
        color: #6b7280;
        text-align: right;
        margin-top: 0.25rem;
    }
</style>

<div class="max-w-2xl mx-auto fade-in-smooth">
    <!-- Header -->
    <div class="mb-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl mb-4 shadow-lg">
            <i class="fas fa-edit text-2xl text-white"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Supplier</h1>
        <p class="text-gray-600 text-lg">Perbarui data mitra pemasok</p>
    </div>

    <!-- Form -->
    <div class="glass-card">
        <form action="{{ route('supplier.update', $item->id) }}" method="POST" id="supplierForm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <!-- Nama Supplier -->
                <div class="form-group" style="animation-delay: 0.1s">
                    <label for="nama_supplier" class="form-label">
                        <i class="fas fa-building mr-2"></i>Nama Supplier *
                    </label>
                    <input type="text"
                           id="nama_supplier"
                           name="nama_supplier"
                           value="{{ old('nama_supplier', $item->nama_supplier) }}"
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
                           value="{{ old('kontak', $item->kontak) }}"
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
                              placeholder="Alamat lengkap supplier">{{ old('alamat', $item->alamat) }}</textarea>
                    <div class="char-counter">
                        <span id="alamatChars">{{ strlen(old('alamat', $item->alamat)) }}</span>/500 karakter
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
                              placeholder="Catatan tambahan tentang supplier">{{ old('catatan', $item->catatan) }}</textarea>
                    <div class="char-counter">
                        <span id="catatanChars">{{ strlen(old('catatan', $item->catatan)) }}</span>/200 karakter
                    </div>
                    @error('catatan')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Current Info -->
            <div class="form-group mt-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200" style="animation-delay: 0.5s">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-gray-600 mb-1">Dibuat Pada:</div>
                        <div class="font-semibold text-gray-800">{{ $item->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <div>
                        <div class="text-gray-600 mb-1">Diupdate Pada:</div>
                        <div class="font-semibold text-gray-800">{{ $item->updated_at->format('d M Y H:i') }}</div>
                    </div>
                </div>
                @if($item->pembelians_count > 0)
                <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex items-center gap-2 text-blue-800">
                        <i class="fas fa-info-circle"></i>
                        <span class="text-sm font-medium">
                            Supplier ini memiliki {{ $item->pembelians_count }} riwayat pembelian
                        </span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-end space-y-4 sm:space-y-0 sm:space-x-4 mt-8 pt-6 border-t border-gray-200 border-opacity-50">
                <a href="{{ route('supplier.index') }}"
                   class="btn-secondary text-center transition-all duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit"
                        class="btn-primary transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Update Supplier
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alamatTextarea = document.getElementById('alamat');
        const catatanTextarea = document.getElementById('catatan');
        const alamatChars = document.getElementById('alamatChars');
        const catatanChars = document.getElementById('catatanChars');

        // Character counter for alamat
        alamatTextarea.addEventListener('input', function() {
            alamatChars.textContent = this.value.length;
        });

        // Character counter for catatan
        catatanTextarea.addEventListener('input', function() {
            catatanChars.textContent = this.value.length;
        });

        // Form submission animation
        const form = document.getElementById('supplierForm');
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memperbarui...';
            submitBtn.disabled = true;
        });
        
        // Auto-focus input
        document.getElementById('nama_supplier').focus();
    });
</script>
@endsection