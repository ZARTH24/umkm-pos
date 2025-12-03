@extends('layouts.admin')

@section('title', 'Edit Satuan')
@section('description', 'Perbarui data satuan pengukuran')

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
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1), 0 4px 16px rgba(139, 92, 246, 0.15);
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

    .form-input:focus + .form-label {
        border-left-color: #8b5cf6;
        padding-left: 0.75rem;
        color: #7c3aed;
    }

    .btn-primary {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 16px rgba(139, 92, 246, 0.3);
        position: relative;
        overflow: hidden;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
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
</style>

<div class="max-w-2xl mx-auto fade-in-smooth">
    <!-- Header -->
    <div class="mb-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl mb-4 shadow-lg">
            <i class="fas fa-edit text-2xl text-white"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Satuan</h1>
        <p class="text-gray-600 text-lg">Perbarui data satuan pengukuran</p>
    </div>

    <!-- Form -->
    <div class="glass-card">
        <form action="{{ route('satuan.update', $item->id) }}" method="POST" id="unitForm">
            @csrf
            @method('PUT')

            <div class="form-group" style="animation-delay: 0.2s">
                <label for="nama_satuan" class="form-label">
                    <i class="fas fa-ruler mr-2"></i>Nama Satuan *
                </label>
                <input type="text"
                       id="nama_satuan"
                       name="nama_satuan"
                       value="{{ old('nama_satuan', $item->nama_satuan) }}"
                       class="form-input w-full"
                       placeholder="Contoh: pcs, kg, liter, meter, etc"
                       required
                       autofocus>
                @error('nama_satuan')
                    <p class="error-message">{{ $message }}</p>
                @enderror
                
                <!-- Info -->
                <div class="mt-2 text-sm text-gray-500 flex items-center gap-2">
                    <i class="fas fa-info-circle text-purple-500"></i>
                    <span>Terakhir diupdate: {{ $item->updated_at->diffForHumans() }}</span>
                </div>
            </div>

            <!-- Current Info -->
            <div class="form-group mt-6 p-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl border border-purple-200" style="animation-delay: 0.4s">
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
                @if($item->produks_count > 0)
                <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-center gap-2 text-yellow-800">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span class="text-sm font-medium">
                            Satuan ini digunakan oleh {{ $item->produks_count }} produk
                        </span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-end space-y-4 sm:space-y-0 sm:space-x-4 mt-8 pt-6 border-t border-gray-200 border-opacity-50">
                <a href="{{ route('satuan.index') }}"
                   class="btn-secondary text-center transition-all duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit"
                        class="btn-primary transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Update Satuan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form submission animation
        const form = document.getElementById('unitForm');
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memperbarui...';
            submitBtn.disabled = true;
        });
        
        // Auto-focus input
        document.getElementById('nama_satuan').focus();
    });
</script>
@endsection