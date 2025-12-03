<!-- Modal Detail -->
<div id="detailModal" class="modal-overlay">
    <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-receipt text-purple-600 text-lg"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Detail Penjualan</h3>
                    <p class="text-sm text-gray-500">Informasi lengkap transaksi penjualan</p>
                </div>
            </div>
            <button onclick="closeDetail()" class="modal-close-btn">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div id="modalContent" class="modal-body">
            <!-- Content will be loaded here -->
            <div class="text-center py-12">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto mb-4"></div>
                <p class="text-gray-500">Memuat detail penjualan...</p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
            <button onclick="closeDetail()" class="btn-secondary">
                <i class="fas fa-times mr-2"></i>
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
    /* Modal Styling */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 1rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .modal-overlay.active {
        display: flex;
        opacity: 1;
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        max-width: 900px;
        width: 100%;
        max-height: 90vh;
        overflow: hidden;
        transform: scale(0.9) translateY(-20px);
        opacity: 0;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modal-overlay.active .modal-content {
        transform: scale(1) translateY(0);
        opacity: 1;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #e5e7eb;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    }

    .modal-close-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        transition: all 0.3s ease;
        border: none;
        background: transparent;
        cursor: pointer;
    }

    .modal-close-btn:hover {
        background: rgba(139, 92, 246, 0.1);
        color: #8b5cf6;
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 0;
        max-height: 60vh;
        overflow-y: auto;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        padding: 1.5rem 2rem;
        border-top: 1px solid #e5e7eb;
        background: #f9fafb;
    }

    /* Button Styling */
    .btn-secondary {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(107, 114, 128, 0.4);
    }

    /* Scrollbar Styling */
    .modal-body::-webkit-scrollbar {
        width: 6px;
    }

    .modal-body::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .modal-body::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    .modal-body::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Loading Animation */
    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .animate-spin {
        animation: spin 1s linear infinite;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .modal-content {
            margin: 1rem;
            max-height: 95vh;
        }

        .modal-header {
            padding: 1rem 1.5rem;
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        .modal-header > div {
            width: 100%;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
        }

        .modal-body {
            max-height: 70vh;
        }
    }

    @media (max-width: 480px) {
        .modal-overlay {
            padding: 0.5rem;
        }

        .modal-content {
            border-radius: 16px;
        }

        .modal-header {
            padding: 1rem;
        }

        .modal-footer {
            padding: 1rem;
        }
    }
</style>

<script>
// Modal Functions
function showDetail(id) {
    const modal = document.getElementById('detailModal');
    const modalContent = document.getElementById('modalContent');
    
    // Show loading state
    modalContent.innerHTML = `
        <div class="text-center py-12">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-600 mx-auto mb-4"></div>
            <p class="text-gray-500">Memuat detail penjualan...</p>
        </div>
    `;
    
    // Show modal with animation
    modal.classList.add('active');
    
    // Fetch data
    fetch(`/penjualan/${id}/detail`)
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.text();
        })
        .then(html => {
            // Add fade-in animation to new content
            modalContent.innerHTML = html;
            const elements = modalContent.querySelectorAll('.fade-slide');
            elements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1}s`;
            });
        })
        .catch(error => {
            console.error('Error:', error);
            modalContent.innerHTML = `
                <div class="text-center py-12 fade-slide">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl text-red-500"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-2">Gagal Memuat Data</h4>
                    <p class="text-gray-500 mb-4">Terjadi kesalahan saat memuat detail penjualan.</p>
                    <button onclick="showDetail(${id})" class="btn-anim inline-flex items-center gap-2">
                        <i class="fas fa-redo"></i>
                        Coba Lagi
                    </button>
                </div>
            `;
        });
}

function closeDetail() {
    const modal = document.getElementById('detailModal');
    const modalContent = modal.querySelector('.modal-content');
    
    // Add closing animation
    modalContent.style.transform = 'scale(0.9) translateY(-20px)';
    modalContent.style.opacity = '0';
    
    // Hide modal after animation
    setTimeout(() => {
        modal.classList.remove('active');
        modalContent.style.transform = '';
        modalContent.style.opacity = '';
    }, 300);
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('detailModal');
    
    // Close modal on overlay click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeDetail();
        }
    });

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeDetail();
        }
    });

    // Prevent body scroll when modal is open
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'class') {
                if (modal.classList.contains('active')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
        });
    });

    observer.observe(modal, { attributes: true });
});

// Button styling for retry button
const style = document.createElement('style');
style.textContent = `
    .btn-anim {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    
    .btn-anim:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
    }
    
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
`;
document.head.appendChild(style);
</script>