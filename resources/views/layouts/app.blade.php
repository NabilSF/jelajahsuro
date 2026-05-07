<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JELAJAHSURO - Museum Digital Tradisi 1 Suro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;600&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            background-color: #1a120b;
        }
        
        h1, h2, h3, .font-serif {
            font-family: 'Playfair Display', serif;
        }
        
        .sidebar {
            transition: all 0.3s ease;
            z-index: 1000;
            background: linear-gradient(180deg, #0a0604 0%, #1a0f0a 100%);
            border-right: 1px solid #c9a03d40;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
        }
        
        .gold-text {
            color: #c9a03d;
        }
        
        .gold-border {
            border-color: #c9a03d;
        }
        
        .gold-bg {
            background-color: #c9a03d;
        }
        
        .maroon-bg {
            background-color: #8b1e1e;
        }
        
        .dark-bg {
            background-color: #0a0604;
        }
        
        .card-bg {
            background: linear-gradient(135deg, #2a1a14 0%, #1f130e 100%);
        }
        
        .sidebar-link-active {
            background: linear-gradient(90deg, #c9a03d20 0%, #c9a03d05 100%);
            border-left: 3px solid #c9a03d;
        }
        
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .btn-gold {
            background-color: #c9a03d;
            transition: all 0.3s ease;
        }
        
        .btn-gold:hover {
            background-color: #b88a2a;
            transform: translateY(-2px);
        }
        
        .btn-maroon {
            background-color: #8b1e1e;
            transition: all 0.3s ease;
        }
        
        .btn-maroon:hover {
            background-color: #6e1616;
            transform: translateY(-2px);
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1a120b;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c9a03d;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #b88a2a;
        }
    </style>
</head>
<body class="bg-dark-bg">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="sidebar w-72 text-white shadow-2xl overflow-y-auto scrollbar-hide" style="border-right-color: #c9a03d40;">
            <div class="p-6 border-b" style="border-bottom-color: #c9a03d40;">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full gold-bg flex items-center justify-center">
                        <i class="fas fa-landmark text-2xl" style="color: #0a0604;"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold font-serif gold-text">JELAJAHSURO</h1>
                        <p class="text-xs text-gray-400 mt-1">Museum Digital · Tradisi 1 Suro</p>
                    </div>
                </div>
            </div>
            
            <!-- User Info Section -->
            @auth
            <div class="p-4 m-3 rounded-lg" style="background: #c9a03d20; border: 1px solid #c9a03d30;">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full gold-bg flex items-center justify-center">
                        <i class="fas fa-user text-dark-bg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold gold-text">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-400">
                            @if(Auth::user()->isAdmin())
                                <i class="fas fa-crown"></i> Administrator
                            @else
                                <i class="fas fa-user"></i> Pengunjung
                            @endif
                        </p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-red-400 transition">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="p-4 m-3 rounded-lg" style="background: #c9a03d20; border: 1px solid #c9a03d30;">
                <a href="{{ url('/login') }}" class="flex items-center justify-center space-x-2 gold-text hover:underline">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login / Daftar</span>
                </a>
            </div>
            @endauth
            
            <nav class="p-6">
                <div class="mb-8">
                    <h3 class="text-xs uppercase tracking-wider mb-4 font-semibold" style="color: #c9a03d;">Navigasi Utama</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ url('/home') }}" class="flex items-center space-x-3 p-3 rounded-lg transition group {{ request()->is('home') ? 'sidebar-link-active' : 'hover:bg-gold-bg hover:bg-opacity-10' }}">
                                <i class="fas fa-home w-5" style="color: #c9a03d;"></i>
                                <span class="text-sm">Beranda</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/deskripsi-umum') }}" class="flex items-center space-x-3 p-3 rounded-lg transition group {{ request()->is('deskripsi-umum') ? 'sidebar-link-active' : 'hover:bg-gold-bg hover:bg-opacity-10' }}">
                                <i class="fas fa-info-circle w-5" style="color: #c9a03d;"></i>
                                <span class="text-sm">Deskripsi Umum</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mb-8">
                    <h3 class="text-xs uppercase tracking-wider mb-4 font-semibold" style="color: #c9a03d;">Arsip Digital</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ url('/arsip/Upacara Spiritual') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gold-bg hover:bg-opacity-10 transition group">
                                <i class="fas fa-mosque w-5" style="color: #c9a03d;"></i>
                                <span class="text-sm">Upacara Spiritual</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/arsip/Kirab Pusaka') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gold-bg hover:bg-opacity-10 transition group">
                                <i class="fas fa-crown w-5" style="color: #c9a03d;"></i>
                                <span class="text-sm">Kirab Pusaka</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/arsip/Kirab Kebo Bule') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gold-bg hover:bg-opacity-10 transition group">
                                <i class="fas fa-bull w-5" style="color: #c9a03d;"></i>
                                <span class="text-sm">Kirab Kebo Bule</span>
                            </a>
                        </li>
                    </ul>
                </div>

                @auth
                    @if(Auth::user()->isAdmin())
                    <div class="mb-8">
                        <h3 class="text-xs uppercase tracking-wider mb-4 font-semibold" style="color: #c9a03d;">Admin Panel</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gold-bg hover:bg-opacity-10 transition group">
                                    <i class="fas fa-tachometer-alt w-5" style="color: #c9a03d;"></i>
                                    <span class="text-sm">Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.create') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-gold-bg hover:bg-opacity-10 transition group">
                                    <i class="fas fa-plus-circle w-5" style="color: #c9a03d;"></i>
                                    <span class="text-sm">Tambah Konten</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    @endif
                @endauth
            </nav>
            
            <div class="p-6 border-t mt-8" style="border-top-color: #c9a03d40;">
                <div class="text-center text-gray-500 text-xs">
                    <i class="fas fa-database" style="color: #c9a03d;"></i>
                    <p class="mt-1">Museum Digital v1.0</p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto" style="background: linear-gradient(135deg, #1a120b 0%, #0a0604 100%);">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>