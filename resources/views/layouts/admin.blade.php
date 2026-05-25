<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Sistem Donasi Online</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-primary { background: linear-gradient(135deg, #1a56db 0%, #7e3af2 100%); }
        .sidebar { width: 260px; min-height: 100vh; background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%); }
        .sidebar-link { display: flex; align-items: center; gap: 12px; padding: 10px 16px; color: #94a3b8; border-radius: 10px; margin: 2px 8px; transition: all 0.2s ease; font-size: 14px; font-weight: 500; text-decoration: none; }
        .sidebar-link:hover, .sidebar-link.active { background: linear-gradient(135deg, #1a56db, #7e3af2); color: white; }
        .sidebar-link i { width: 20px; text-align: center; }
        .sidebar-group-title { font-size: 10px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 1px; padding: 8px 24px 4px; }
        .main-content { flex: 1; overflow-x: hidden; }
        .stat-card { background: white; border-radius: 16px; padding: 20px; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .table-row { transition: background 0.15s; }
        .table-row:hover { background: #f8faff; }
        .btn-primary { background: linear-gradient(135deg, #1a56db, #7e3af2); color: white; border: none; padding: 8px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(26,86,219,0.35); color: white; }
        .btn-danger { background: #ef4444; color: white; border: none; padding: 6px 14px; border-radius: 8px; font-size: 13px; cursor: pointer; transition: all 0.2s; text-decoration: none; }
        .btn-warning { background: #f59e0b; color: white; border: none; padding: 6px 14px; border-radius: 8px; font-size: 13px; cursor: pointer; transition: all 0.2s; text-decoration: none; }
        .btn-info { background: #3b82f6; color: white; border: none; padding: 6px 14px; border-radius: 8px; font-size: 13px; cursor: pointer; transition: all 0.2s; text-decoration: none; }
        .form-input { width: 100%; padding: 10px 14px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 14px; transition: border-color 0.2s; outline: none; }
        .form-input:focus { border-color: #1a56db; box-shadow: 0 0 0 3px rgba(26,86,219,0.1); }
        .form-label { font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; display: block; }
        .card { background: white; border-radius: 16px; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .progress-bar { background: #e5e7eb; border-radius: 999px; overflow: hidden; }
        .progress-fill { background: linear-gradient(135deg, #1a56db, #7e3af2); border-radius: 999px; transition: width 1s ease-in-out; }
        
        /* Custom responsive classes to ensure they work without Tailwind compilation */
        @media (min-width: 768px) {
            .mobile-only { display: none !important; }
            .desktop-only { display: flex !important; }
            .desktop-block { display: block !important; }
            .sidebar { transform: translateX(0) !important; }
            .main-content { margin-left: 260px !important; }
        }
        @media (max-width: 767px) {
            .desktop-only { display: none !important; }
            .desktop-block { display: none !important; }
            .mobile-only { display: flex !important; }
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body class="bg-gray-50" style="margin:0">
<div class="flex">
    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden" onclick="toggleAdminSidebar()"></div>

    <!-- Sidebar -->
    <aside id="admin-sidebar" class="sidebar fixed left-0 top-0 z-40">
        <div class="p-6 border-b border-slate-800 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 gradient-primary rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-hand-holding-heart text-white"></i>
                </div>
                <div>
                    <div class="text-white font-bold text-sm">Sistem Donasi</div>
                    <div class="text-slate-400 text-xs">Online</div>
                </div>
            </a>
            <!-- Close button (mobile only) -->
            <button onclick="toggleAdminSidebar()" class="mobile-only text-gray-400 hover:text-white transition-colors" style="display:none;">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="py-4 overflow-y-auto" style="height: calc(100vh - 100px)">
            <div class="sidebar-group-title">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="{{ route('admin.campaigns.index') }}" class="sidebar-link {{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn"></i> Campaign Donasi
            </a>

            <div class="sidebar-group-title mt-4">Laporan</div>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Laporan
            </a>

            <div class="sidebar-group-title mt-4">Akun</div>
            <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i> Profil
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mx-2">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left" style="background:none;border:none;cursor:pointer;color:#ef4444;">
                    <i class="fa-solid fa-right-from-bracket text-red-400"></i>
                    <span class="text-red-400">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content w-full min-h-screen">
        <!-- Top Bar -->
        <header class="bg-white border-b border-gray-100 px-4 md:px-6 py-4 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <!-- Hamburger (Mobile Only) -->
                <button onclick="toggleAdminSidebar()" class="mobile-only items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100 transition-colors" aria-label="Toggle Sidebar" style="display:none;">
                    <i class="fa-solid fa-bars text-lg text-gray-700"></i>
                </button>
                <div>
                    <h1 class="text-lg md:text-xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-400 mt-0.5 desktop-block" style="display:none;">@yield('page-subtitle', 'Kelola donasi dengan mudah dan transparan')</p>
                </div>
            </div>
            <div class="flex items-center gap-3 md:gap-4">
                <div class="w-9 h-9 rounded-full flex items-center justify-center overflow-hidden bg-gray-200">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full gradient-primary flex items-center justify-center">
                            <span class="text-white text-sm font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                    @endif
                </div>
                <div class="desktop-block" style="display:none;">
                    <div class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-gray-400">Administrator</div>
                </div>
            </div>
        </header>

        <div class="p-4 md:p-6">
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2 mb-6">
                <i class="fa-solid fa-circle-check text-green-600"></i>
                {{ session('success') }}
                <button onclick="this.parentElement.remove()" class="ml-auto"><i class="fa-solid fa-xmark text-green-600"></i></button>
            </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        
        sidebar.classList.toggle('show');
        if (sidebar.classList.contains('show')) {
            overlay.classList.remove('hidden');
            overlay.classList.add('block');
            document.body.style.overflow = 'hidden';
        } else {
            overlay.classList.add('hidden');
            overlay.classList.remove('block');
            document.body.style.overflow = '';
        }
    }
</script>
</body>
</html>
