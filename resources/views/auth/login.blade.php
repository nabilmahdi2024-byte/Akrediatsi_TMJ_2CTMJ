<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — AccreditTrack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@500;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['Syne', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-heading { font-family: 'Syne', sans-serif; }
        .left-panel {
            background: linear-gradient(160deg, #0E1F3A 0%, #1A365D 50%, #1e4a7a 100%);
        }
        .grid-bg {
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 32px 32px;
        }
        .pillar-card { border: 1px solid rgba(255,255,255,0.08); transition: background 0.2s, border-color 0.2s; }
        .pillar-card:hover { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.15); }
        input:focus { outline: none; box-shadow: 0 0 0 3px rgba(26,54,93,0.15); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100">

<div class="w-full max-w-5xl min-h-[600px] flex rounded-2xl shadow-2xl overflow-hidden">

    {{-- ═══ PANEL KIRI — Panduan Akreditasi ═══ --}}
    <div class="left-panel grid-bg w-5/12 flex-shrink-0 flex flex-col p-8 relative overflow-hidden">

        {{-- Dekorasi lingkaran --}}
        <div class="absolute -top-20 -left-20 w-64 h-64 bg-white/5 rounded-full"></div>
        <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-white/5 rounded-full"></div>

        {{-- Logo --}}
        <div class="flex items-center gap-3 mb-6 relative z-10">
            <div class="w-9 h-9 bg-white/10 rounded-xl flex items-center justify-center">
                <i class="ti ti-award text-blue text-lg"></i>
            </div>
            <div>
                <div class="font-heading font-600 text-blue text-base">AccreditTrack</div>
                <div class="text-xs text-blue">Sistem Manajemen Akreditasi</div>
            </div>
        </div>

        <div class="relative z-10 flex-1">
            <p class="text-blue text-xs uppercase tracking-widest mb-3 font-500">Panduan 6 Kriteria LAM INFOKOM</p>

            <div class="space-y-2">
                @php
                    $pillars = [
                        ['num'=>'1','name'=>'Budaya Mutu','desc'=>'SPMI, PPEPP, Audit Mutu','color'=>'text-green-100','bg'=>'bg-green-400'],
                        ['num'=>'2','name'=>'Relevansi Pendidikan','desc'=>'OBE, CPL, Tracer Study','color'=>'text-blue-100','bg'=>'bg-blue-400'],
                        ['num'=>'3','name'=>'Relevansi Penelitian','desc'=>'LKPS, SINTA, Scopus, HKI','color'=>'text-purple-100','bg'=>'bg-purple-400'],
                        ['num'=>'4','name'=>'Relevansi PkM','desc'=>'Mitra, Luaran, Dampak','color'=>'text-amber-100','bg'=>'bg-amber-400'],
                        ['num'=>'5','name'=>'Akuntabilitas','desc'=>'Tata kelola, KAP, PDDIKTI','color'=>'text-red-100','bg'=>'bg-red-400'],
                        ['num'=>'6','name'=>'Diferensiasi Misi','desc'=>'Kekhasan & keunggulan prodi','color'=>'text-teal-100','bg'=>'bg-teal-400'],
                    ];
                @endphp

                @foreach($pillars as $p)
                <div class="pillar-card rounded-lg px-3 py-2 flex items-center gap-3 cursor-default">
                    <div class="w-6 h-6 {{ $p['bg'] }} rounded-md flex items-center justify-center flex-shrink-0">
                        <span class="text-xs font-600 {{ $p['color'] }}">{{ $p['num'] }}</span>
                    </div>
                    <div>
                        <div class="text-xs font-500 text-blue">{{ $p['name'] }}</div>
                        <div class="text-xs text-blue">{{ $p['desc'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="relative z-10 mt-4 flex items-center gap-2 text-xs text-blue-400">
            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
            Sistem aktif — akreditasi periode 2025/2026
        </div>
    </div>

    {{-- ═══ PANEL KANAN — Form Login ═══ --}}
    <div class="flex-1 bg-white flex flex-col justify-center px-10 py-8" x-data="{ showPass: false, role: 'coordinator' }">

        <div class="mb-7">
            <h1 class="font-heading font-700 text-2xl text-slate-800 mb-1">Selamat Datang</h1>
            <p class="text-sm text-slate-500">Program Studi Teknik Multimedia dan Jaringan</p>
        </div>

        {{-- Pilih role --}}
        <div class="mb-5">
            <p class="text-xs text-slate-500 mb-2 font-500">Masuk sebagai:</p>
            <div class="grid grid-cols-3 gap-2">
                @foreach([
                    ['val'=>'coordinator','label'=>'Koordinator','icon'=>'ti-user-star'],
                    ['val'=>'assessor','label'=>'Assessor','icon'=>'ti-user-check'],
                    ['val'=>'staff','label'=>'Staf','icon'=>'ti-user'],
                ] as $r)
                <button type="button" @click="role = '{{ $r['val'] }}'"
                    :class="role === '{{ $r['val'] }}' ? 'border-navy-600 bg-slate-900 text-white' : 'border-slate-200 text-slate-600 hover:border-slate-300'"
                    class="flex flex-col items-center gap-1 py-2.5 rounded-xl border text-xs transition-all">
                    <i class="ti {{ $r['icon'] }} text-base" :class="role === '{{ $r['val'] }}' ? 'text-white' : 'text-slate-400'"></i>
                    <span>{{ $r['label'] }}</span>
                </button>
                @endforeach
            </div>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- Email --}}
            <div>
                <label class="text-xs font-500 text-slate-600 mb-1.5 block">Email</label>
                <div class="relative">
                    <i class="ti ti-mail absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="email@institusi.ac.id"
                        class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 bg-slate-50 focus:bg-white transition-colors
                            @error('email') border-red-400 @enderror">
                </div>
                @error('email')
                    <p class="text-xs text-red-500 mt-1"><i class="ti ti-alert-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="text-xs font-500 text-slate-600 mb-1.5 block">Password</label>
                <div class="relative">
                    <i class="ti ti-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input :type="showPass ? 'text' : 'password'" name="password" required
                        placeholder="••••••••"
                        class="w-full pl-9 pr-10 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-800 bg-slate-50 focus:bg-white transition-colors
                            @error('password') border-red-400 @enderror">
                    <button type="button" @click="showPass = !showPass"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                        <i class="ti" :class="showPass ? 'ti-eye-off' : 'ti-eye'"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-xs text-red-500 mt-1"><i class="ti ti-alert-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            {{-- Remember + Forgot --}}
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy-600">
                    Ingat saya
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-navy-600 hover:text-navy-800">Lupa password?</a>
                @endif
            </div>

            {{-- Submit --}}
            <button type="submit"
                class="w-full bg-navy-600 hover:bg-navy-800 text-white py-2.5 rounded-xl font-500 text-sm transition-colors flex items-center justify-center gap-2"
                style="background:#1A365D">
                <i class="ti ti-login"></i>
                Masuk ke AccreditTrack
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">
            &copy; {{ date('Y') }} AccreditTrack · Sistem Manajemen Akreditasi Prodi
        </p>
    </div>
</div>

</body>
</html>