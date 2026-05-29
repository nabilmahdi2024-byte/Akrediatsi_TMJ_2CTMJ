@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')

<div x-data="{ tab: 'users' }" class="max-w-5xl space-y-5">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-heading font-700 text-xl text-slate-800">Manajemen Akun</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola pengguna, role, dan akses sistem</p>
        </div>
        <button @click="$dispatch('open-add-user')"
            class="flex items-center gap-2 text-white text-sm font-500 px-4 py-2 rounded-xl transition-colors"
            style="background:#1A365D">
            <i class="ti ti-user-plus"></i> Tambah Pengguna
        </button>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-1 bg-slate-100 p-1 rounded-xl w-fit">
        @foreach([['users','Pengguna','ti-users'],['roles','Role & Akses','ti-shield'],['profile','Profil Saya','ti-user']] as $t)
        <button @click="tab = '{{ $t[0] }}'"
            :class="tab === '{{ $t[0] }}' ? 'bg-white shadow-sm text-navy-700' : 'text-slate-500 hover:text-slate-700'"
            class="flex items-center gap-1.5 px-4 py-2 text-sm font-500 rounded-lg transition-all">
            <i class="ti {{ $t[2] }} text-sm"></i> {{ $t[1] }}
        </button>
        @endforeach
    </div>

    {{-- ══ TAB: USERS ══ --}}
    <div x-show="tab === 'users'" class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        {{-- Search bar --}}
        <div class="flex items-center gap-3 px-5 py-3 border-b border-slate-100">
            <div class="relative flex-1 max-w-xs">
                <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" placeholder="Cari pengguna..."
                    class="pl-9 pr-4 py-2 text-sm border border-slate-200 rounded-xl w-full focus:outline-none focus:ring-2 focus:ring-navy-200">
            </div>
            <select class="border border-slate-200 rounded-xl py-2 px-3 text-sm focus:outline-none text-slate-600">
                <option>Semua role</option>
                <option>Koordinator</option>
                <option>Assessor</option>
                <option>Staf</option>
            </select>
        </div>

        {{-- Tabel user --}}
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left text-xs font-500 text-slate-500 px-5 py-3">Pengguna</th>
                    <th class="text-left text-xs font-500 text-slate-500 px-3 py-3">Role</th>
                    <th class="text-left text-xs font-500 text-slate-500 px-3 py-3">Prodi</th>
                    <th class="text-left text-xs font-500 text-slate-500 px-3 py-3">Aktivitas</th>
                    <th class="text-left text-xs font-500 text-slate-500 px-3 py-3">Status</th>
                    <th class="text-right text-xs font-500 text-slate-500 px-5 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @php
                    $users = [
                        ['name'=>'Admin Koordinator','email'=>'admin@accredittrack.test','role'=>'Koordinator','role_color'=>'bg-navy-100 text-navy-700','prodi'=>'Teknik Informatika','last_active'=>'Baru saja','active'=>true,'initials'=>'AK'],
                        ['name'=>'Dr. Sari Dewi','email'=>'sari@kampus.ac.id','role'=>'Lead Assessor','role_color'=>'bg-purple-100 text-purple-700','prodi'=>'Teknik Informatika','last_active'=>'1 jam lalu','active'=>true,'initials'=>'SD'],
                        ['name'=>'Andi Pratama','email'=>'andi@kampus.ac.id','role'=>'Staf Akademik','role_color'=>'bg-green-100 text-green-700','prodi'=>'Teknik Informatika','last_active'=>'3 jam lalu','active'=>true,'initials'=>'AP'],
                        ['name'=>'Budi Santoso','email'=>'budi@kampus.ac.id','role'=>'Staf Akademik','role_color'=>'bg-green-100 text-green-700','prodi'=>'Teknik Informatika','last_active'=>'2 hari lalu','active'=>false,'initials'=>'BS'],
                        ['name'=>'Rina Wati','email'=>'rina@kampus.ac.id','role'=>'Staf Akademik','role_color'=>'bg-green-100 text-green-700','prodi'=>'Teknik Informatika','last_active'=>'1 minggu lalu','active'=>true,'initials'=>'RW'],
                    ];
                @endphp
                @foreach($users as $u)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-navy-600 rounded-full flex items-center justify-center text-white text-xs font-500 flex-shrink-0"
                                style="background:#1A365D">{{ $u['initials'] }}</div>
                            <div>
                                <p class="text-sm font-500 text-slate-800">{{ $u['name'] }}</p>
                                <p class="text-xs text-slate-400">{{ $u['email'] }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-3">
                        <span class="text-xs font-500 px-2 py-1 rounded-lg {{ $u['role_color'] }}">{{ $u['role'] }}</span>
                    </td>
                    <td class="px-3 py-3 text-sm text-slate-600">{{ $u['prodi'] }}</td>
                    <td class="px-3 py-3 text-xs text-slate-400">{{ $u['last_active'] }}</td>
                    <td class="px-3 py-3">
                        <span class="inline-flex items-center gap-1 text-xs {{ $u['active'] ? 'text-green-700 bg-green-50' : 'text-slate-500 bg-slate-100' }} px-2 py-1 rounded-lg">
                            <span class="w-1.5 h-1.5 rounded-full {{ $u['active'] ? 'bg-green-500' : 'bg-slate-400' }}"></span>
                            {{ $u['active'] ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="#" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-blue-50 text-slate-400 hover:text-blue-600 transition-colors">
                                <i class="ti ti-edit text-sm"></i>
                            </a>
                            <button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-600 transition-colors">
                                <i class="ti ti-trash text-sm"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ══ TAB: ROLES ══ --}}
    <div x-show="tab === 'roles'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach([
            ['name'=>'Koordinator Prodi','slug'=>'coordinator','desc'=>'Akses penuh: upload, review, kelola pengguna, ekspor laporan.','color'=>'text-navy-700 bg-navy-50 border-navy-100','icon'=>'ti-user-star','users'=>2,
             'perms'=>['Upload dokumen','Review & feedback','Kelola pengguna','Ekspor laporan','Lihat semua kriteria']],
            ['name'=>'Lead Assessor / QA','slug'=>'assessor','desc'=>'Dapat melakukan review dokumen, memberi feedback, dan ekspor.','color'=>'text-purple-700 bg-purple-50 border-purple-100','icon'=>'ti-user-check','users'=>1,
             'perms'=>['Review dokumen','Beri feedback / revisi','Ekspor laporan','Lihat semua kriteria']],
            ['name'=>'Staf Akademik','slug'=>'staff','desc'=>'Hanya dapat upload dokumen dan melihat progress kriteria.','color'=>'text-green-700 bg-green-50 border-green-100','icon'=>'ti-user','users'=>5,
             'perms'=>['Upload dokumen','Lihat status dokumen','Lihat progress kriteria']],
        ] as $role)
        <div class="bg-white border {{ $role['color'] }} rounded-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 {{ $role['color'] }} rounded-xl flex items-center justify-center">
                    <i class="ti {{ $role['icon'] }} text-xl"></i>
                </div>
                <span class="text-xs text-slate-400">{{ $role['users'] }} pengguna</span>
            </div>
            <h3 class="font-heading font-600 text-sm text-slate-800 mb-1">{{ $role['name'] }}</h3>
            <p class="text-xs text-slate-500 mb-3">{{ $role['desc'] }}</p>
            <div class="space-y-1">
                @foreach($role['perms'] as $perm)
                <div class="flex items-center gap-2 text-xs text-slate-600">
                    <i class="ti ti-check text-green-500"></i> {{ $perm }}
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    {{-- ══ TAB: PROFIL ══ --}}
    <div x-show="tab === 'profile'" class="bg-white border border-slate-200 rounded-2xl p-6 max-w-lg">
        <h2 class="font-heading font-600 text-slate-800 mb-5">Profil Saya</h2>
        <form method="POST" action="{{ route('account.profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="flex items-center gap-4 mb-5">
                <div class="w-16 h-16 bg-navy-600 rounded-full flex items-center justify-center text-white text-xl font-500" style="background:#1A365D">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                </div>
                <div>
                    <p class="font-500 text-sm text-slate-800">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->role->display_name ?? 'Staff' }}</p>
                </div>
            </div>

            <div>
                <label class="text-xs font-500 text-slate-600 mb-1.5 block">Nama Lengkap</label>
                <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}"
                    class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
            </div>
            <div>
                <label class="text-xs font-500 text-slate-600 mb-1.5 block">Email</label>
                <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}"
                    class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
            </div>
            <div>
                <label class="text-xs font-500 text-slate-600 mb-1.5 block">Program Studi</label>
                <input type="text" name="prodi" value="{{ auth()->user()->prodi ?? '' }}"
                    class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
            </div>

            <div class="border-t border-slate-100 pt-4">
                <p class="text-xs font-500 text-slate-600 mb-3">Ganti Password (kosongkan jika tidak ingin diubah)</p>
                <div class="space-y-3">
                    <input type="password" name="current_password" placeholder="Password saat ini"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                    <input type="password" name="password" placeholder="Password baru"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi password baru"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                </div>
            </div>

            <button type="submit"
                class="w-full text-white py-2.5 rounded-xl text-sm font-500 flex items-center justify-center gap-2 transition-colors"
                style="background:#1A365D">
                <i class="ti ti-device-floppy"></i> Simpan Perubahan
            </button>
        </form>
    </div>

</div>

{{-- ══ MODAL TAMBAH USER ══ --}}
<div x-data="{ show: false }" @open-add-user.window="show = true" class="relative z-50">
    <div x-show="show" x-cloak class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.outside="show = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-2xl shadow-xl w-full max-w-md">

            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                <h3 class="font-heading font-600 text-slate-800">Tambah Pengguna Baru</h3>
                <button @click="show = false" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-100 text-slate-400">
                    <i class="ti ti-x"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('account.store') }}" class="p-5 space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-500 text-slate-600 mb-1.5 block">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Dr. Nama Lengkap"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                </div>
                <div>
                    <label class="text-xs font-500 text-slate-600 mb-1.5 block">Email</label>
                    <input type="email" name="email" required placeholder="email@kampus.ac.id"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                </div>
                <div>
                    <label class="text-xs font-500 text-slate-600 mb-1.5 block">Role</label>
                    <select name="role_id" required class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                        <option value="">— Pilih role —</option>
                        @foreach(\App\Models\Role::all() as $role)
                        <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-500 text-slate-600 mb-1.5 block">Password Sementara</label>
                    <input type="password" name="password" required placeholder="Min. 8 karakter"
                        class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                </div>
                <div class="flex gap-2 pt-1">
                    <button type="button" @click="show = false"
                        class="flex-1 border border-slate-200 text-slate-600 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 text-white py-2.5 rounded-xl text-sm font-500 flex items-center justify-center gap-2"
                        style="background:#1A365D">
                        <i class="ti ti-user-plus"></i> Tambah
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection