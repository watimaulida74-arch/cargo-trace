<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CargoTrace') - Global Shipment Visibility Platform</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            800: '#0f172a',
                            900: '#090d16',
                        },
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet CSS & JS CDN -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .leaflet-container {
            z-index: 10;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased min-h-screen flex flex-col">

    <!-- Header Navbar -->
    <header class="bg-navy-800 text-white border-b border-slate-700/80 sticky top-0 z-40 shadow-sm">
        <div class="px-4 lg:px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-lg bg-sky-600 flex items-center justify-center text-white shadow-md group-hover:bg-sky-500 transition">
                        <i class="fa-solid fa-ship text-lg"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-lg tracking-tight flex items-center gap-1.5">
                            CargoTrace <span class="text-xs px-1.5 py-0.5 rounded bg-sky-500/20 text-sky-300 border border-sky-400/30 font-semibold uppercase">UAS Brief</span>
                        </div>
                        <div class="text-[10px] text-slate-400 font-mono tracking-wider">GLOBAL VISIBILITY PLATFORM</div>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-4">
                <!-- User Profile & Role Info -->
                @auth
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-xs font-semibold text-slate-200">{{ auth()->user()->name }}</span>
                        <div class="flex items-center justify-end gap-1.5">
                            @if(auth()->user()->isAdmin())
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-400/30 font-bold uppercase tracking-wider">
                                    <i class="fa-solid fa-shield-halved text-[9px] mr-1"></i> Admin
                                </span>
                            @elseif(auth()->user()->isOperator())
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-400/30 font-bold uppercase tracking-wider">
                                    <i class="fa-solid fa-headset text-[9px] mr-1"></i> Operator
                                </span>
                            @else
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-bold uppercase tracking-wider">
                                    <i class="fa-solid fa-building text-[9px] mr-1"></i> Customer
                                </span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-2 rounded-lg bg-slate-700/60 hover:bg-slate-700 text-slate-300 hover:text-white transition text-xs flex items-center gap-1.5" title="Logout">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="hidden md:inline">Logout</span>
                        </button>
                    </form>
                </div>
                @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition">
                        Sign In
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </header>

    <div class="flex flex-1">
        <!-- Sidebar Navigation -->
        @auth
        <aside class="w-60 bg-slate-900 text-slate-300 flex-shrink-0 hidden md:flex flex-col border-r border-slate-800">
            <div class="p-4 flex-1 space-y-1">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 py-2">
                    Main Navigation
                </div>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-sky-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-chart-pie w-4"></i> Dashboard
                </a>
                <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('shipments.*') ? 'bg-sky-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-boxes-stacked w-4"></i> Shipments
                </a>
                <a href="{{ route('exceptions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('exceptions.*') ? 'bg-sky-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-triangle-exclamation w-4 text-amber-400"></i> Exceptions
                </a>

                @if(auth()->user()->isAdmin())
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 px-3 pt-6 pb-2">
                    Governance &amp; Audit
                </div>
                <a href="{{ route('audit.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('audit.*') ? 'bg-sky-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-300' }}">
                    <i class="fa-solid fa-clock-rotate-left w-4 text-emerald-400"></i> Audit Logs
                </a>
                @endif
            </div>

            <!-- Demo Account Switcher Hint Box -->
            <div class="p-4 m-3 rounded-lg bg-slate-800/80 border border-slate-700/60 text-xs text-slate-400 space-y-1">
                <div class="font-bold text-slate-300 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-info text-sky-400"></i> Demo Credentials
                </div>
                <div class="text-[11px] leading-tight">
                    <span class="text-slate-200">Admin:</span> admin@cargotrace.com<br>
                    <span class="text-slate-200">Operator:</span> operator@cargotrace.com<br>
                    <span class="text-slate-200">Customer:</span> customer1@cargotrace.com<br>
                    <span class="text-slate-200">Pass:</span> password123
                </div>
            </div>
        </aside>
        @endauth

        <!-- Main Content Area -->
        <main class="flex-1 p-4 lg:p-8 max-w-7xl mx-auto w-full">
            <!-- Flash Notifications -->
            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
                    <div>
                        <div class="font-bold text-sm">Success</div>
                        <div class="text-xs text-emerald-700">{{ session('success') }}</div>
                    </div>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-lg mt-0.5"></i>
                    <div>
                        <div class="font-bold text-sm">Attention Required</div>
                        <div class="text-xs text-rose-700">
                            {{ session('error') ?? $errors->first() }}
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 px-6 text-center text-xs text-slate-500">
        <div class="flex flex-wrap items-center justify-between gap-2 max-w-7xl mx-auto">
            <span>CargoTrace &bull; Final Project UAS Web Programming 2 &bull; Built with Laravel, MySQL, Leaflet.js &amp; Chart.js</span>
            <span class="text-slate-400">Deterministic ETA Engine &bull; RBAC Protected &bull; REST API Enabled</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
