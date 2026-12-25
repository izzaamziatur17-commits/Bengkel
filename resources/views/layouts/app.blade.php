<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Dashboard') - BM Garage</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-transition {
            transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
        }
        .nav-link {
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 h-full antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside id="sidebar"
           class="w-72 bg-gradient-to-br from-slate-950 via-indigo-950 to-purple-950 text-white flex flex-col shadow-2xl z-50 fixed lg:static h-full -translate-x-full lg:translate-x-0 sidebar-transition">
        
        <!-- Logo -->
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3.5">
                <div class="bg-gradient-to-br from-cyan-400 to-indigo-500 p-2.5 rounded-2xl shadow-inner shadow-cyan-500/30">
                    <i class="fas fa-wrench text-2xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black tracking-tighter bg-gradient-to-r from-white to-cyan-300 bg-clip-text text-transparent">
                        BM GARAGE
                    </h1>
                    <p class="text-indigo-300/70 text-xs mt-0.5">
                        {{ auth()->user()->workshop->nama_bengkel ?? 'Bengkel Anda' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Menu -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
            <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-widest mb-3">Menu Utama</p>
            
            <a href="{{ route('dashboard') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-home w-5"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('transactions.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('transactions.*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-receipt w-5"></i>
                <span>Transaksi</span>
            </a>

            <a href="{{ route('inventory.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('inventory.*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-boxes w-5"></i>
                <span>Stok Suku Cadang</span>
            </a>

            <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-widest mt-6 mb-3">Konten & Laporan</p>

            <a href="{{ route('admin.activities.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('admin.activities.*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-images w-5"></i>
                <span>Galeri Aktivitas</span>
            </a>

            <a href="{{ route('admin.about.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('admin.about.*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-info-circle w-5"></i>
                <span>Tentang Kami</span>
            </a>

            @if(auth()->check() && auth()->user()->role == 'admin')
            <a href="{{ route('admin.services.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('admin.services.*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-tools w-5"></i>
                <span>Layanan</span>
            </a>
            @endif

            <a href="{{ route('reports.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('reports.*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-chart-bar w-5"></i>
                <span>Laporan</span>
            </a>

            <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-widest mt-6 mb-3">Pengaturan</p>

            <a href="{{ route('profile.edit') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('profile.*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-user w-5"></i>
                <span>Profil Saya</span>
            </a>

            @if(auth()->check() && auth()->user()->role == 'admin')
            <a href="{{ route('users.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm {{ request()->routeIs('users.*') ? 'bg-white/10 text-white shadow-inner' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-users w-5"></i>
                <span>Manajemen Staff</span>
            </a>
            @endif
        </nav>

        <!-- Logout -->
        <div class="p-4 mt-auto border-t border-white/10 bg-black/20">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 rounded-2xl transition-all font-medium text-sm">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- OVERLAY -->
    <div id="sidebar-overlay" class="hidden lg:hidden fixed inset-0 bg-black/70 z-40 backdrop-blur-sm"></div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col min-w-0 bg-slate-50">
        <!-- TOPBAR -->
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between shadow-sm z-30">
            <div class="flex items-center gap-4">
                <button id="hamburger-btn" class="lg:hidden text-slate-700 hover:text-slate-900 transition-colors">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-6">
                <div class="hidden sm:flex items-center gap-2 bg-slate-100 px-4 py-2 rounded-2xl text-sm font-medium text-slate-600">
                    <i class="far fa-calendar-alt text-cyan-600"></i>
                    <span>{{ now()->isoFormat('D MMMM YYYY') }}</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden md:block">
                        <p class="font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                        <span class="text-xs font-medium text-cyan-600">{{ auth()->user()->role ?? 'Admin' }}</span>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-md overflow-hidden ring-2 ring-white">
                        @if(auth()->user()->photo)
                            <img src="{{ asset('storage/' . auth()->user()->photo) }}" class="w-full h-full object-cover" alt="">
                        @else
                            <i class="fas fa-user text-xl"></i>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const hamburger = document.getElementById('hamburger-btn');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }

    hamburger.addEventListener('click', openSidebar);
    overlay.addEventListener('click', closeSidebar);

    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 1024) closeSidebar();
        });
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeSidebar();
    });
</script>
</body>
</html>