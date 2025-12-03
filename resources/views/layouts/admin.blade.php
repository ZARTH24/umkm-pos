<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM POS - @yield('title')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .sidebar-glow {
            background: linear-gradient(180deg, #1e3a8a, #1e40af, #1e3a8a);
            box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.3);
        }
        .hover-glow:hover {
            box-shadow: 0 0 15px rgba(96,165,250,0.7);
            transform: translateX(5px);
        }
        .animate-fade-in {
            animation: fadeIn .6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Animasi Logo */
        .logo-container {
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .logo-icon {
            transition: all 0.5s ease;
            filter: drop-shadow(0 0 8px rgba(173, 216, 230, 0.7));
        }
        
        .logo-text {
            transition: all 0.3s ease;
            text-shadow: 0 0 10px rgba(173, 216, 230, 0.5);
        }
        
        .logo-container:hover .logo-icon {
            transform: rotate(15deg) scale(1.1);
            filter: drop-shadow(0 0 12px rgba(173, 216, 230, 0.9));
        }
        
        .logo-container:hover .logo-text {
            text-shadow: 0 0 15px rgba(173, 216, 230, 0.8);
            transform: scale(1.05);
        }
        
        .logo-pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
                filter: drop-shadow(0 0 8px rgba(173, 216, 230, 0.7));
            }
            50% {
                transform: scale(1.05);
                filter: drop-shadow(0 0 12px rgba(173, 216, 230, 0.9));
            }
            100% {
                transform: scale(1);
                filter: drop-shadow(0 0 8px rgba(173, 216, 230, 0.7));
            }
        }
        
        .logo-sparkle {
            position: absolute;
            width: 6px;
            height: 6px;
            background-color: white;
            border-radius: 50%;
            opacity: 0;
            pointer-events: none;
        }
        
        /* Modal untuk logo interaktif */
        .logo-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .logo-modal-content {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 0 30px rgba(96, 165, 250, 0.8);
            max-width: 500px;
            text-align: center;
            color: white;
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 1.5rem;
            cursor: pointer;
            color: #93c5fd;
            transition: all 0.3s ease;
        }
        
        .close-modal:hover {
            transform: scale(1.2);
            color: white;
        }
        
        .logo-animation-area {
            width: 200px;
            height: 200px;
            margin: 0 auto 1rem;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .animated-logo {
            font-size: 5rem;
            color: #93c5fd;
            animation: logoFloat 3s ease-in-out infinite;
        }
        
        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-10px) rotate(5deg);
            }
        }
        
        .color-change {
            animation: colorShift 4s infinite alternate;
        }
        
        @keyframes colorShift {
            0% {
                color: #93c5fd;
            }
            25% {
                color: #60a5fa;
            }
            50% {
                color: #3b82f6;
            }
            75% {
                color: #2563eb;
            }
            100% {
                color: #1d4ed8;
            }
        }

        /* Smooth transitions untuk sidebar */
        .sidebar-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .sidebar-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.6s;
        }

        .sidebar-item:hover::before {
            left: 100%;
        }

        /* Header animasi */
        .header-glow {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        /* Main content area */
        .main-content {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: calc(100vh - 80px);
        }

        /* User Profile Animations */
        .user-profile-container {
            position: relative;
        }

        .user-avatar {
            position: relative;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .user-avatar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .user-avatar:hover::before {
            left: 100%;
        }

        .user-avatar:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .user-avatar-pulse {
            animation: avatarPulse 3s ease-in-out infinite;
        }

        @keyframes avatarPulse {
            0%, 100% {
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            }
            50% {
                box-shadow: 0 4px 25px rgba(102, 126, 234, 0.8), 0 0 30px rgba(102, 126, 234, 0.4);
            }
        }

        .user-info {
            position: relative;
            padding-right: 1rem;
        }

        .user-name {
            font-weight: 600;
            color: #374151;
            transition: all 0.3s ease;
        }

        .user-role {
            font-size: 0.75rem;
            color: #6b7280;
            transition: all 0.3s ease;
        }

        .user-profile-container:hover .user-name {
            color: #2563eb;
            transform: translateX(2px);
        }

        .user-profile-container:hover .user-role {
            color: #4b5563;
        }

        /* Online Status Indicator */
        .online-status {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            background: linear-gradient(135deg, #10b981, #059669);
            border: 2px solid white;
            border-radius: 50%;
            animation: statusPulse 2s infinite;
        }

        @keyframes statusPulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            50% {
                transform: scale(1.1);
                box-shadow: 0 0 0 4px rgba(16, 185, 129, 0);
            }
        }

        /* Floating particles effect */
        .floating-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255,255,255,0.8);
            border-radius: 50%;
            pointer-events: none;
        }

        /* Page Title dengan Animasi */
        .page-title-container {
            position: relative;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            transition: width 0.5s ease;
            border-radius: 2px;
        }

        .page-title-container:hover .page-title::after {
            width: 100%;
        }

        .page-description {
            font-size: 0.9rem;
            color: #6b7280;
            margin-top: 0.25rem;
            opacity: 0;
            transform: translateY(-10px);
            animation: slideDown 0.6s ease-out 0.3s forwards;
        }

        @keyframes slideDown {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Title variations based on page */
        .dashboard-title {
            background: linear-gradient(135deg, #059669, #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .products-title {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .categories-title {
            background: linear-gradient(135deg, #7c3aed, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sales-title {
            background: linear-gradient(135deg, #ea580c, #f97316);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .purchase-title {
            background: linear-gradient(135deg, #0d9488, #14b8a6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 text-white sidebar-glow backdrop-blur-xl">
            <div class="p-5 border-b border-blue-900/40 flex items-center space-x-3 logo-container" id="logoContainer">
                <i class="fas fa-cash-register text-3xl text-blue-200 logo-icon logo-pulse"></i>
                <span class="text-xl font-bold tracking-wide logo-text">UMKM POS</span>
            </div>

            <nav class="p-4 space-y-2">
                <a href="{{ route('dashboard') }}"
                    class="sidebar-item flex items-center space-x-3 p-3 rounded-xl transition hover-glow {{ request()->routeIs('dashboard') ? 'bg-blue-700 shadow-xl' : 'hover:bg-blue-700/40' }}">
                    <i class="fas fa-chart-bar w-6"></i>
                    <span>Dashboard</span>
                </a>

                <p class="text-blue-200 text-xs font-semibold px-3 mt-4">MASTER DATA</p>

                <a href="{{ route('produk.index') }}"
                    class="sidebar-item flex items-center space-x-3 p-3 rounded-xl transition hover-glow {{ request()->routeIs('produk.*') ? 'bg-blue-700 shadow-xl' : 'hover:bg-blue-700/40' }}">
                    <i class="fas fa-box w-6"></i>
                    <span>Produk</span>
                </a>

                <a href="{{ route('kategori.index') }}"
                    class="sidebar-item flex items-center space-x-3 p-3 rounded-xl transition hover-glow {{ request()->routeIs('kategori.*') ? 'bg-blue-700 shadow-xl' : 'hover:bg-blue-700/40' }}">
                    <i class="fas fa-tags w-6"></i>
                    <span>Kategori</span>
                </a>

                <a href="{{ route('satuan.index') }}"
                    class="sidebar-item flex items-center space-x-3 p-3 rounded-xl transition hover-glow {{ request()->routeIs('satuan.*') ? 'bg-blue-700 shadow-xl' : 'hover:bg-blue-700/40' }}">
                    <i class="fas fa-weight-hanging w-6"></i>
                    <span>Satuan</span>
                </a>

                <a href="{{ route('supplier.index') }}"
                    class="sidebar-item flex items-center space-x-3 p-3 rounded-xl transition hover-glow {{ request()->routeIs('supplier.*') ? 'bg-blue-700 shadow-xl' : 'hover:bg-blue-700/40' }}">
                    <i class="fas fa-truck w-6"></i>
                    <span>Supplier</span>
                </a>

                <p class="text-blue-200 text-xs font-semibold px-3 mt-4">TRANSAKSI</p>

                <a href="{{ route('pembelian.index') }}"
                    class="sidebar-item flex items-center space-x-3 p-3 rounded-xl transition hover-glow {{ request()->routeIs('pembelian.*') ? 'bg-blue-700 shadow-xl' : 'hover:bg-blue-700/40' }}">
                    <i class="fas fa-shopping-cart w-6"></i>
                    <span>Pembelian</span>
                </a>

                <a href="{{ route('penjualan.index') }}"
                    class="sidebar-item flex items-center space-x-3 p-3 rounded-xl transition hover-glow {{ request()->routeIs('penjualan.*') ? 'bg-blue-700 shadow-xl' : 'hover:bg-blue-700/40' }}">
                    <i class="fas fa-cash-register w-6"></i>
                    <span>Penjualan</span>
                </a>

                <div class="border-t border-blue-900/40 pt-4 mt-4">
    <!-- Ganti form dengan link GET -->
    <a href="{{ route('logout') }}" 
       class="sidebar-item flex items-center space-x-3 p-3 rounded-xl w-full text-left hover-glow hover:bg-red-600/40 transition">
        <i class="fas fa-sign-out-alt w-6"></i>
        <span>Logout</span>
    </a>
</div>
            </nav>
        </aside>

        <!-- MAIN -->
        <div class="flex-1 flex flex-col">

            <header class="header-glow px-6 py-4 flex items-center justify-between">
                <!-- Page Title dengan Deskripsi -->
                <div class="page-title-container">
                    <h1 class="page-title @yield('title-class', '')" id="pageTitle">
                        @yield('title')
                    </h1>
                    <div class="page-description" id="pageDescription">
                        @yield('description', 'Kelola sistem UMKM POS dengan mudah dan efisien')
                    </div>
                </div>

                <!-- User Profile Section -->
                <div class="flex items-center space-x-4">
                    <div class="user-profile-container">
                        <div class="flex items-center space-x-3">
                            <div class="user-info text-right">
                                <div class="user-name">
                                    {{ Auth::user()->name ?? 'Admin' }}
                                </div>
                                <div class="user-role text-xs">
                                    {{ Auth::user()->role ?? 'Administrator' }}
                                </div>
                            </div>
                            
                            <div class="relative">
                                <div class="user-avatar user-avatar-pulse" id="userAvatar">
                                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                                </div>
                                <div class="online-status"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="main-content flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- Modal untuk Logo Interaktif -->
    <div class="logo-modal" id="logoModal">
        <div class="logo-modal-content">
            <span class="close-modal" id="closeModal">&times;</span>
            <h2 class="text-2xl font-bold mb-4">UMKM POS</h2>
            <p class="mb-4">Sistem Point of Sale untuk Usaha Mikro, Kecil, dan Menengah</p>
            
            <div class="logo-animation-area">
                <i class="fas fa-cash-register animated-logo color-change"></i>
            </div>
            
            <p class="text-blue-200 text-sm mt-4">Klik di luar area ini untuk menutup</p>
        </div>
    </div>

    <script>
        // Animasi logo interaktif
        const logoContainer = document.getElementById('logoContainer');
        const logoModal = document.getElementById('logoModal');
        const closeModal = document.getElementById('closeModal');
        
        // Efek sparkle saat hover logo
        logoContainer.addEventListener('mousemove', function(e) {
            const rect = logoContainer.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            // Buat efek sparkle
            const sparkle = document.createElement('div');
            sparkle.classList.add('logo-sparkle');
            sparkle.style.left = x + 'px';
            sparkle.style.top = y + 'px';
            
            logoContainer.appendChild(sparkle);
            
            // Animasi sparkle
            setTimeout(() => {
                sparkle.style.opacity = '0.8';
                sparkle.style.transform = 'scale(1.5)';
            }, 10);
            
            setTimeout(() => {
                sparkle.style.opacity = '0';
                sparkle.style.transform = 'scale(0)';
            }, 500);
            
            // Hapus elemen setelah animasi selesai
            setTimeout(() => {
                if (logoContainer.contains(sparkle)) {
                    logoContainer.removeChild(sparkle);
                }
            }, 1000);
        });
        
        // Buka modal saat logo diklik
        logoContainer.addEventListener('click', function() {
            logoModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
        
        // Tutup modal
        closeModal.addEventListener('click', function() {
            logoModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        // Tutup modal saat klik di luar konten
        logoModal.addEventListener('click', function(e) {
            if (e.target === logoModal) {
                logoModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
        
        // Tutup modal dengan ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && logoModal.style.display === 'flex') {
                logoModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
        
        // Animasi tambahan saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Tambahkan efek kedip pada logo saat pertama kali dimuat
            setTimeout(() => {
                logoContainer.style.animation = 'pulse 1s ease-in-out';
                setTimeout(() => {
                    logoContainer.style.animation = '';
                }, 1000);
            }, 1000);

            // User Profile Interactions
            const userAvatar = document.getElementById('userAvatar');

            // Floating particles effect on avatar hover
            userAvatar.addEventListener('mouseenter', function(e) {
                const rect = userAvatar.getBoundingClientRect();
                
                for (let i = 0; i < 8; i++) {
                    const particle = document.createElement('div');
                    particle.classList.add('floating-particle');
                    
                    const angle = Math.random() * Math.PI * 2;
                    const distance = 20 + Math.random() * 30;
                    const size = 2 + Math.random() * 3;
                    const duration = 800 + Math.random() * 400;
                    
                    particle.style.width = size + 'px';
                    particle.style.height = size + 'px';
                    particle.style.left = '50%';
                    particle.style.top = '50%';
                    
                    userAvatar.appendChild(particle);
                    
                    // Animate particle
                    particle.animate([
                        { 
                            transform: 'translate(-50%, -50%) scale(1)',
                            opacity: 1
                        },
                        { 
                            transform: `translate(${Math.cos(angle) * distance - 50}%, ${Math.sin(angle) * distance - 50}%) scale(0)`,
                            opacity: 0
                        }
                    ], {
                        duration: duration,
                        easing: 'cubic-bezier(0.4, 0, 0.2, 1)'
                    });
                    
                    // Remove particle after animation
                    setTimeout(() => {
                        if (userAvatar.contains(particle)) {
                            userAvatar.removeChild(particle);
                        }
                    }, duration);
                }
            });

            // Add random color variation to avatar
            const colors = [
                'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                'linear-gradient(135deg, #fa709a 0%, #fee140 100%)'
            ];
            
            // Set random color on page load
            const randomColor = colors[Math.floor(Math.random() * colors.length)];
            userAvatar.style.background = randomColor;

            // Change color on each click
            userAvatar.addEventListener('click', function(e) {
                e.stopPropagation();
                const currentColor = userAvatar.style.background;
                let newColor;
                do {
                    newColor = colors[Math.floor(Math.random() * colors.length)];
                } while (newColor === currentColor && colors.length > 1);
                
                userAvatar.style.background = newColor;
                
                // Add bounce effect
                userAvatar.style.animation = 'none';
                setTimeout(() => {
                    userAvatar.style.animation = 'avatarPulse 3s ease-in-out infinite';
                }, 10);
            });

            // Auto-detect page and set appropriate title style
            const pageTitle = document.getElementById('pageTitle');
            const pageDescription = document.getElementById('pageDescription');
            const titleText = pageTitle.textContent.toLowerCase();

            // Set title class based on page content
            if (titleText.includes('dashboard')) {
                pageTitle.classList.add('dashboard-title');
                pageDescription.textContent = 'Pantau performa bisnis Anda secara real-time';
            } else if (titleText.includes('produk')) {
                pageTitle.classList.add('products-title');
                pageDescription.textContent = 'Kelola inventori dan data produk dengan mudah';
            } else if (titleText.includes('kategori')) {
                pageTitle.classList.add('categories-title');
                pageDescription.textContent = 'Organisir produk dengan sistem kategori yang rapi';
            } else if (titleText.includes('penjualan')) {
                pageTitle.classList.add('sales-title');
                pageDescription.textContent = 'Kelola transaksi penjualan dan laporan keuangan';
            } else if (titleText.includes('pembelian')) {
                pageTitle.classList.add('purchase-title');
                pageDescription.textContent = 'Kelola pembelian stok dan supplier';
            }
        });
    </script>
</body>
</html>