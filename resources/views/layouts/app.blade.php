<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Donasi Online - Platform donasi terpercaya dan transparan untuk berbagi kebaikan.">
    <title>@yield('title', 'Sistem Donasi Online')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-primary { background: linear-gradient(135deg, #1a56db 0%, #7e3af2 100%); }
        .gradient-card { background: linear-gradient(135deg, rgba(26,86,219,0.08) 0%, rgba(126,58,242,0.08) 100%); }
        .glass { background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); }
        .progress-bar-fill { transition: width 1s ease-in-out; }
        .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(26,86,219,0.15); }
        .nav-link-active { color: #1a56db; font-weight: 600; }
        .btn-primary { background: linear-gradient(135deg, #1a56db, #7e3af2); border: none; transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(26,86,219,0.4); }
        .sidebar-link { transition: all 0.2s ease; border-radius: 10px; margin: 2px 0; }
        .sidebar-link:hover, .sidebar-link.active { background: linear-gradient(135deg, #1a56db, #7e3af2); color: white !important; }
        .sidebar-link:hover *, .sidebar-link.active * { color: white !important; }
        .stat-card { border-radius: 16px; border: 1px solid rgba(26,86,219,0.1); }
        .badge-status { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        
        /* Custom responsive classes to ensure they work without Tailwind compilation */
        @media (min-width: 768px) {
            .mobile-only { display: none !important; }
            .desktop-only { display: flex !important; }
            .desktop-inline { display: inline !important; }
        }
        @media (max-width: 767px) {
            .desktop-only { display: none !important; }
            .desktop-inline { display: none !important; }
            .mobile-only { display: flex !important; }
            .mobile-inline { display: inline !important; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- Navbar -->
<nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Hamburger Button (Mobile Only) -->
            <button id="mobile-menu-btn" class="mobile-only items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100 transition-colors" aria-label="Toggle Menu">
                <i class="fa-solid fa-bars text-lg text-gray-700"></i>
            </button>

            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 gradient-primary rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-hand-holding-heart text-white text-lg"></i>
                </div>
                <span class="text-xl font-bold bg-gradient-to-r from-blue-700 to-purple-600 bg-clip-text text-transparent desktop-inline" style="display:none;">Sistem Donasi Online</span>
                <span class="text-lg font-bold bg-gradient-to-r from-blue-700 to-purple-600 bg-clip-text text-transparent mobile-inline" style="display:none;">Donasi Online</span>
            </a>

            <!-- Desktop Nav Links -->
            <div class="desktop-only items-center gap-6" style="display:none;">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-700 font-medium transition-colors {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">Beranda</a>
                <a href="{{ route('home') }}#campaigns" class="text-gray-600 hover:text-blue-700 font-medium transition-colors">Campaign</a>
            </div>

            <!-- Desktop Auth (hidden on mobile) -->
            <div class="desktop-only items-center gap-3" style="display:none;">
                @auth
                    <div class="flex items-center gap-3">
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                <i class="fa-solid fa-gauge mr-1"></i> Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-blue-700 font-medium text-sm transition-colors">Dashboard</a>
                        @endif
                        <div class="relative group">
                            <button id="user-dropdown-btn" class="flex items-center gap-2 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg transition-colors">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center overflow-hidden bg-gray-200">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full gradient-primary flex items-center justify-center">
                                            <span class="text-white text-xs font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <span class="text-sm font-medium">{{ auth()->user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-xs text-gray-400"></i>
                            </button>
                            <div id="user-dropdown-menu" class="absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-user w-4"></i> Profil Saya</a>
                                <hr class="my-1 border-gray-100">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 w-full text-left"><i class="fa-solid fa-right-from-bracket w-4"></i> Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-blue-700 font-semibold hover:underline text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-semibold">Daftar</a>
                @endauth
            </div>

            <!-- Mobile: User avatar or Login (right side) -->
            <div class="mobile-only items-center">
                @auth
                    <div class="w-8 h-8 rounded-full flex items-center justify-center overflow-hidden bg-gray-200">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full gradient-primary flex items-center justify-center">
                                <span class="text-white text-xs font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-blue-700 font-semibold text-sm">Masuk</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg">
        <div class="px-4 py-3 space-y-1">
            <!-- Nav Links -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-700 hover:bg-gray-50 font-medium text-sm {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : '' }}">
                <i class="fa-solid fa-house w-5 text-center text-blue-600"></i> Beranda
            </a>
            <a href="{{ route('home') }}#campaigns" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-700 hover:bg-gray-50 font-medium text-sm">
                <i class="fa-solid fa-bullhorn w-5 text-center text-purple-600"></i> Campaign
            </a>

            @auth
                <hr class="my-2 border-gray-100">

                <!-- User Info -->
                <div class="flex items-center gap-3 px-3 py-2">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center overflow-hidden bg-gray-200">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full gradient-primary flex items-center justify-center">
                                <span class="text-white text-sm font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-gray-400">{{ auth()->user()->email }}</div>
                    </div>
                </div>

                <hr class="my-2 border-gray-100">

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-700 hover:bg-gray-50 font-medium text-sm">
                        <i class="fa-solid fa-gauge w-5 text-center text-indigo-600"></i> Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-700 hover:bg-gray-50 font-medium text-sm">
                        <i class="fa-solid fa-gauge w-5 text-center text-indigo-600"></i> Dashboard
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-gray-700 hover:bg-gray-50 font-medium text-sm">
                    <i class="fa-solid fa-user w-5 text-center text-gray-500"></i> Profil Saya
                </a>

                <hr class="my-2 border-gray-100">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-600 hover:bg-red-50 font-medium text-sm w-full text-left">
                        <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Logout
                    </button>
                </form>
            @else
                <hr class="my-2 border-gray-100">
                <div class="flex gap-2 px-3 py-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-xl border-2 border-blue-600 text-blue-700 font-semibold text-sm hover:bg-blue-50 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-xl btn-primary text-white font-semibold text-sm">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
<div class="max-w-7xl mx-auto px-4 mt-4">
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-green-600"></i>
        {{ session('success') }}
        <button onclick="this.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800"><i class="fa-solid fa-xmark"></i></button>
    </div>
</div>
@endif

@yield('content')

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 mt-12 w-full">
    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row justify-between items-start gap-8">
            <div class="w-full md:w-2/3">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 gradient-primary rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-hand-holding-heart text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold text-white">Sistem Donasi Online</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed max-w-md">Bersama kita bisa membuat perubahan. Platform donasi online yang transparan dan terpercaya untuk membantu sesama.</p>
            </div>
            <div class="w-full md:w-1/3 md:text-right">
                <h4 class="text-white font-semibold mb-3">Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('home') }}#campaigns" class="hover:text-white transition-colors">Campaign</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-gray-800 mt-10">
        <p class="text-center text-gray-500 text-sm mt-6">© {{ date('Y') }} Sistem Donasi Online. All rights reserved.</p>
    </div>
</footer>
@stack('scripts')
<script>
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            mobileMenu.classList.toggle('hidden');
            const icon = mobileMenuBtn.querySelector('i');
            if (icon) {
                if (mobileMenu.classList.contains('hidden')) {
                    icon.className = 'fa-solid fa-bars text-lg';
                } else {
                    icon.className = 'fa-solid fa-xmark text-lg';
                }
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                const icon = mobileMenuBtn.querySelector('i');
                if (icon) {
                    icon.className = 'fa-solid fa-bars text-lg';
                }
            }
        });
    }

    // User dropdown toggle for touch/mobile devices
    const userDropdownBtn = document.getElementById('user-dropdown-btn');
    const userDropdownMenu = document.getElementById('user-dropdown-menu');
    if (userDropdownBtn && userDropdownMenu) {
        userDropdownBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isVisible = !userDropdownMenu.classList.contains('invisible');
            if (isVisible) {
                userDropdownMenu.classList.add('invisible', 'opacity-0');
                userDropdownMenu.classList.remove('visible', 'opacity-100');
            } else {
                userDropdownMenu.classList.remove('invisible', 'opacity-0');
                userDropdownMenu.classList.add('visible', 'opacity-100');
            }
        });

        document.addEventListener('click', (e) => {
            if (!userDropdownBtn.contains(e.target)) {
                userDropdownMenu.classList.add('invisible', 'opacity-0');
                userDropdownMenu.classList.remove('visible', 'opacity-100');
            }
        });
    }
</script>
</body>
</html>
