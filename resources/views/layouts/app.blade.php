<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: true }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
   <title>@yield('title', 'AccreditTrack') — Sistem Manajemen Akreditasi</title>

    {{-- Google Fonts: Syne (heading) + DM Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@500;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    {{-- Tabler Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

    {{-- Tailwind via CDN untuk development --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['Syne', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            50:  '#E6EDF6',
                            100: '#B5C8E4',
                            200: '#85A3D1',
                            400: '#3E6FAF',
                            600: '#1A365D',
                            800: '#0E1F3A',
                            900: '#060E1C',
                        },
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'DM Sans', sans-serif; background: #F4F6F9; }
        h1,h2,h3,.font-heading { font-family: 'Syne', sans-serif; }

        /* Sidebar transition */
        .sidebar { transition: width 0.25s ease; }
        .sidebar-collapsed { width: 64px; }
        .sidebar-expanded { width: 240px; }

        /* Sidebar label hide/show */
        .sidebar-expanded .sb-label { opacity: 1; transition: opacity 0.2s 0.1s; }
        .sidebar-collapsed .sb-label { opacity: 0; width: 0; overflow: hidden; transition: opacity 0.1s; }

        /* Scrollbar styling */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 99px; }

        /* Status badges */
        .badge-uploaded  { background:#DCFCE7; color:#166534; border:1px solid #BBF7D0; }
        .badge-draft     { background:#DBEAFE; color:#1E40AF; border:1px solid #BFDBFE; }
        .badge-revision  { background:#FEF9C3; color:#854D0E; border:1px solid #FEF08A; }
        .badge-empty     { background:#F1F5F9; color:#64748B; border:1px solid #E2E8F0; }

        /* Card hover */
        .crit-card { transition: box-shadow 0.15s, transform 0.15s; }
        .crit-card:hover { box-shadow: 0 8px 24px rgba(26,54,93,0.10); transform: translateY(-2px); }

        /* Progress bar animation */
        .prog-bar { transition: width 1s cubic-bezier(.4,0,.2,1); }
    </style>

    @stack('styles')
</head>
<body class="text-slate-800">

<div class="flex h-screen overflow-hidden">

    {{-- ═══════════════ SIDEBAR ═══════════════ --}}
    <aside
        class="sidebar flex flex-col bg-navy-600 text-white flex-shrink-0 h-full overflow-y-auto overflow-x-hidden"
        :class="sidebarOpen ? 'sidebar-expanded' : 'sidebar-collapsed'"
    >
        {{-- Logo --}}
        <div class="flex items-center gap-3 px-4 py-4 border-b border-navy-800/50">
            <img src="{{ asset('images/images.png') }}" alt="Logo" class="w-8 h-8 flex-shrink-0 object-contain">
            <div class="sb-label overflow-hidden whitespace-nowrap">
                <div class="font-heading font-600 text-sm text-white leading-tight">AccreditTrack</div>
                <div class="text-xs text-navy-200 leading-tight">Akreditasi Prodi</div>
            </div>
        </div>

        {{-- Nav utama --}}
        <nav class="flex-1 py-3 space-y-0.5 px-2">
            <div class="sb-label text-xs text-navy-300 font-500 px-2 py-1 uppercase tracking-wider">Menu Utama</div>

            <a href="{{ route('dashboard') }}" @class([
                'flex items-center gap-3 px-2 py-2 rounded-lg transition-colors text-sm',
                'bg-white/15 text-white font-500' => request()->routeIs('dashboard'),
                'text-navy-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('dashboard'),
            ])>
                <i class="ti ti-layout-dashboard text-lg flex-shrink-0"></i>
                <span class="sb-label whitespace-nowrap">Dashboard</span>
            </a>

            <a href="{{ route('documents.index') }}" @class([
                'flex items-center gap-3 px-2 py-2 rounded-lg transition-colors text-sm',
                'bg-white/15 text-white font-500' => request()->routeIs('documents.*'),
                'text-navy-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('documents.*'),
            ])>
                <i class="ti ti-files text-lg flex-shrink-0"></i>
                <span class="sb-label whitespace-nowrap">Semua Dokumen</span>
            </a>

            <a href="{{ route('reports.index') }}" @class([
                'flex items-center gap-3 px-2 py-2 rounded-lg transition-colors text-sm',
                'bg-white/15 text-white font-500' => request()->routeIs('reports.*'),
                'text-navy-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('reports.*'),
            ])>
                <i class="ti ti-chart-bar text-lg flex-shrink-0"></i>
                <span class="sb-label whitespace-nowrap">Laporan & Ekspor</span>
            </a>

            <a href="{{ route('lkps.index') }}" @class([
                'flex items-center gap-3 px-2 py-2 rounded-lg transition-colors text-sm',
                'bg-white/15 text-white font-500' => request()->routeIs('lkps.*'),
                'text-navy-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('lkps.*'),
            ])>
                <i class="ti ti-table text-lg flex-shrink-0"></i>
                <span class="sb-label whitespace-nowrap">LKPS</span>
            </a>

            {{-- LED dengan submenu 6 Kriteria --}}
            <div x-data="{ ledOpen: @if(request()->routeIs('led.*') || request()->routeIs('criteria.*') || request()->routeIs('vision-mission.*')) true @else false @endif }" class="space-y-0.5">
                <button @click="ledOpen = !ledOpen" @class([
                    'w-full flex items-center gap-3 px-2 py-2 rounded-lg transition-colors text-sm',
                    'bg-white/15 text-white font-500' => request()->routeIs('led.*'),
                    'text-navy-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('led.*'),
                ])>
                    <i class="ti ti-file-text text-lg flex-shrink-0"></i>
                    <span class="sb-label whitespace-nowrap flex-1 text-left">LED</span>
                    <i class="ti ti-chevron-down text-sm flex-shrink-0 transition-transform" :class="{ 'rotate-180': ledOpen }"></i>
                </button>

                {{-- Submenu LED --}}
                <div x-show="ledOpen" x-transition class="pl-2 space-y-0.5">
                    <a href="{{ route('led.index') }}" @class([
                        'flex items-center gap-3 px-2 py-2 rounded-lg transition-colors text-sm',
                        'bg-white/15 text-white font-500' => request()->routeIs('led.index'),
                        'text-navy-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('led.index'),
                    ])>
                        <i class="ti ti-list text-lg flex-shrink-0"></i>
                        <span class="sb-label whitespace-nowrap">Ringkasan LED</span>
                    </a>

                    @php
                        $criteriaMenu = [
                            ['order'=>1,'name'=>'Budaya Mutu',        'icon'=>'ti-medal',              'color'=>'text-green-300'],
                            ['order'=>2,'name'=>'Rel. Pendidikan',    'icon'=>'ti-school',              'color'=>'text-blue-300'],
                            ['order'=>3,'name'=>'Rel. Penelitian',    'icon'=>'ti-microscope',          'color'=>'text-purple-300'],
                            ['order'=>4,'name'=>'Rel. PkM',           'icon'=>'ti-building-community',  'color'=>'text-amber-300'],
                            ['order'=>5,'name'=>'Akuntabilitas',      'icon'=>'ti-shield-check',        'color'=>'text-red-300'],
                            ['order'=>6,'name'=>'Visi dan Misi Prodi dan UPPS', 'icon'=>'ti-star',                'color'=>'text-teal-300'],
                        ];
                    @endphp

                    @foreach($criteriaMenu as $cm)
                    <a href="{{ $cm['order'] === 6 ? route('vision-mission.edit') : route('criteria.show', $cm['order']) }}" @class([
                        'flex items-center gap-3 px-2 py-2 rounded-lg transition-colors text-sm',
                        'bg-white/15 text-white font-500' => $cm['order'] === 6 ? request()->routeIs('vision-mission.*') : request()->is('criteria/'.$cm['order'].'*'),
                        'text-navy-200 hover:bg-white/10 hover:text-white' => $cm['order'] === 6 ? !request()->routeIs('vision-mission.*') : !request()->is('criteria/'.$cm['order'].'*'),
                    ])>
                        <i class="ti {{ $cm['icon'] }} text-lg flex-shrink-0 {{ $cm['color'] }}"></i>
                        <span class="sb-label whitespace-nowrap">K{{ $cm['order'] }} - {{ $cm['name'] }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="my-2 border-t border-navy-800/50"></div>
            <div class="sb-label text-xs text-navy-300 font-500 px-2 py-1 uppercase tracking-wider">Akun</div>

            <a href="{{ route('account.index') }}" @class([
                'flex items-center gap-3 px-2 py-2 rounded-lg transition-colors text-sm',
                'bg-white/15 text-white font-500' => request()->routeIs('account.*'),
                'text-navy-200 hover:bg-white/10 hover:text-white' => !request()->routeIs('account.*'),
            ])>
                <i class="ti ti-users text-lg flex-shrink-0"></i>
                <span class="sb-label whitespace-nowrap">Manajemen Akun</span>
            </a>
        </nav>

        {{-- User info di bawah sidebar --}}
        @auth
        <div class="border-t border-navy-800/50 px-3 py-3 flex items-center gap-2">
            <div class="w-7 h-7 bg-white/20 rounded-full flex items-center justify-center text-xs font-500 flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
            </div>
            <div class="sb-label overflow-hidden">
                <div class="text-xs text-white font-500 truncate">{{ auth()->user()->name ?? 'User' }}</div>
                <div class="text-xs text-navy-300 truncate">{{ auth()->user()->role->display_name ?? 'Staff' }}</div>
            </div>
        </div>
        @else
        <div class="border-t border-navy-800/50 px-3 py-3 flex items-center gap-2">
            <div class="w-7 h-7 bg-white/20 rounded-full flex items-center justify-center text-xs font-500 flex-shrink-0">
                U
            </div>
            <div class="sb-label overflow-hidden">
                <div class="text-xs text-white font-500 truncate">Tamu</div>
                <div class="text-xs text-navy-300 truncate">-</div>
            </div>
        </div>
        @endauth
    </aside>

    {{-- ═══════════════ MAIN AREA ═══════════════ --}}
    <div class="flex flex-col flex-1 overflow-hidden">

        {{-- TOPBAR --}}
        <header class="h-14 bg-white border-b border-slate-200 flex items-center px-4 gap-3 flex-shrink-0 shadow-sm">

            {{-- Toggle sidebar --}}
            <button @click="sidebarOpen = !sidebarOpen"
                class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-100 transition-colors text-slate-500">
                <i class="ti ti-menu-2 text-lg"></i>
            </button>

            {{-- Breadcrumb/Title --}}
            <div class="flex items-center gap-2 flex-1">
                <span class="font-heading font-600 text-navy-600 text-sm">{{ $title ?? 'Dashboard' }}</span>
                @isset($subtitle)
                    <span class="text-slate-300">/</span>
                    <span class="text-sm text-slate-500">{{ $subtitle }}</span>
                @endisset
            </div>

            {{-- Search --}}
            <div class="relative hidden md:block">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" placeholder="Cari dokumen..."
                    class="pl-9 pr-4 py-1.5 text-sm bg-slate-50 border border-slate-200 rounded-lg w-52 focus:outline-none focus:ring-2 focus:ring-navy-200 focus:border-navy-300">
            </div>

            {{-- Notifikasi --}}
            @auth
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                    class="relative w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-100 transition-colors text-slate-500">
                    <i class="ti ti-bell text-lg"></i>
                    {{-- Badge jumlah notif belum dibaca --}}
                    @php $unreadCount = auth()->user()->notifications()->whereNull('read_at')->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center leading-none">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </button>

                {{-- Dropdown notifikasi --}}
                <div x-show="open" @click.outside="open = false"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="absolute right-0 top-10 w-80 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden">

                    <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                        <span class="font-heading font-600 text-sm text-navy-600">Notifikasi</span>
                        <a href="{{ route('notifications.markAllRead') }}" class="text-xs text-navy-400 hover:text-navy-600">Tandai semua dibaca</a>
                    </div>

                    <div class="max-h-72 overflow-y-auto divide-y divide-slate-50">
                        @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notif)
                            <div class="flex gap-3 px-4 py-3 hover:bg-slate-50 {{ is_null($notif->read_at) ? 'bg-blue-50/40' : '' }}">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0
                                    {{ $notif->type === 'deadline' ? 'bg-amber-100 text-amber-600' :
                                       ($notif->type === 'revision' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600') }}">
                                    <i class="ti {{ $notif->type === 'deadline' ? 'ti-clock' : ($notif->type === 'revision' ? 'ti-alert-triangle' : 'ti-check') }} text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-500 text-slate-800 truncate">{{ $notif->title }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $notif->message }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                                @if(is_null($notif->read_at))
                                    <div class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-1"></div>
                                @endif
                            </div>
                        @empty
                            <div class="px-4 py-8 text-center text-sm text-slate-400">
                                <i class="ti ti-bell-off text-2xl block mb-2"></i>
                                Tidak ada notifikasi
                            </div>
                        @endforelse
                    </div>

                    <a href="{{ route('notifications.index') }}"
                        class="block text-center text-xs text-navy-500 hover:text-navy-700 py-3 border-t border-slate-100">
                        Lihat semua notifikasi →
                    </a>
                </div>
            </div>
            @else
                <a href="{{ route('login') }}" class="text-sm text-navy-500 hover:text-navy-700">Masuk</a>
            @endauth

            {{-- Avatar + dropdown user --}}
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                    class="flex items-center gap-2 hover:bg-slate-100 rounded-lg px-2 py-1 transition-colors">
                    <div class="w-7 h-7 bg-navy-600 rounded-full flex items-center justify-center text-white text-xs font-500">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                    </div>
                    <span class="text-sm text-slate-700 hidden md:block">{{ auth()->user()->name ?? 'User' }}</span>
                    <i class="ti ti-chevron-down text-slate-400 text-sm"></i>
                </button>

                <div x-show="open" @click.outside="open = false"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    class="absolute right-0 top-10 w-48 bg-white border border-slate-200 rounded-xl shadow-lg z-50 overflow-hidden py-1">
                    <a href="{{ route('account.profile') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <i class="ti ti-user text-slate-400"></i> Profil Saya
                    </a>
                    <a href="{{ route('account.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                        <i class="ti ti-settings text-slate-400"></i> Pengaturan
                    </a>
                    <div class="border-t border-slate-100 my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="ti ti-logout text-red-400"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- CONTENT AREA --}}
        <main class="flex-1 overflow-y-auto @yield('main_class', 'p-5')">

            {{-- Flash messages --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                    class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm">
                    <i class="ti ti-circle-check text-green-500"></i>
                    {{ session('success') }}
                    <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600"><i class="ti ti-x"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <i class="ti ti-alert-circle text-red-500"></i>
                    {{ session('error') }}
                    <button @click="show = false" class="ml-auto text-red-400 hover:text-red-600"><i class="ti ti-x"></i></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>