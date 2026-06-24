@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@push('styles')
<style>
.stat-card { transition: box-shadow 0.15s, transform 0.15s; }
.stat-card:hover { box-shadow: 0 4px 20px rgba(26,54,93,0.08); transform: translateY(-1px); }
</style>
@endpush

{{-- ══ EXECUTIVE SUMMARY ══ --}}
<div class="bg-gradient-to-r from-navy-800 to-navy-600 rounded-2xl p-6 mb-5 text-white relative overflow-hidden"
     style="background: linear-gradient(135deg, #0E1F3A 0%, #1A365D 100%)">
    <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <div class="absolute right-20 bottom-0 w-32 h-32 bg-white/5 rounded-full translate-y-1/3"></div>

    <div class="relative z-10 flex items-center gap-6">
        {{-- Ring score --}}
        <div class="flex-shrink-0">
            <div class="relative w-24 h-24">
                <svg class="w-24 h-24 -rotate-90" viewBox="0 0 96 96">
                    <circle cx="48" cy="48" r="38" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="7"/>
                    <circle cx="48" cy="48" r="38" fill="none" stroke="#60A5FA" stroke-width="7"
                        stroke-dasharray="{{ ($overallProgress ?? 42) * 2.39 }} 238.76"
                        stroke-linecap="round"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="font-heading font-700 text-2xl text-white">{{ $overallProgress ?? 42 }}</span>
                    <span class="text-xs text-blue-300">dari 400</span>
                </div>
            </div>
        </div>

        <div class="flex-1">
            <div class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 rounded-full px-3 py-1 text-xs text-blue-200 mb-2">
                <i class="ti ti-clock text-amber-300"></i> Dalam Persiapan
            </div>
            <h1 class="font-heading font-700 text-xl text-white mb-1">Akreditasi Prodi Teknik Multimedia dan Jaringan</h1>
            <p class="text-blue-300 text-sm">Target: <span class="text-white font-500">UNGGUL</span> — Perlu melengkapi <span class="text-amber-300 font-500">{{ $remainingDocs ?? 21 }} dokumen</span> lagi</p>

            <div class="flex items-center gap-5 mt-3 text-xs text-blue-300">
                <span class="flex items-center gap-1.5"><i class="ti ti-calendar"></i> Deadline: <span class="text-white">30 Sep 2025</span></span>
                <span class="flex items-center gap-1.5"><i class="ti ti-files"></i> <span class="text-white">{{ $uploadedDocs ?? 15 }}</span> / {{ $totalDocs ?? 36 }} dokumen</span>
                <span class="flex items-center gap-1.5"><i class="ti ti-users"></i> <span class="text-white">{{ $contributorCount ?? 8 }}</span> kontributor</span>
            </div>
        </div>

        <div class="hidden lg:flex flex-col gap-2">
            <a href="{{ route('reports.index') }}"
                class="flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs px-4 py-2 rounded-xl transition-colors">
                <i class="ti ti-download"></i> Ekspor Laporan
            </a>
            <a href="{{ route('documents.index') }}"
                class="flex items-center gap-2 bg-blue-500/30 hover:bg-blue-500/50 border border-blue-400/30 text-white text-xs px-4 py-2 rounded-xl transition-colors">
                <i class="ti ti-upload"></i> Upload Dokumen
            </a>
        </div>
    </div>
</div>

{{-- ══ 4 STAT CARDS ══ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    @php
        $stats = [
            ['label'=>'Terunggah',    'val'=>$uploadedDocs??15,  'sub'=>'dari 36 dokumen',     'icon'=>'ti-circle-check', 'color'=>'text-green-600',  'bg'=>'bg-green-50',  'border'=>'border-green-100'],
            ['label'=>'Perlu Revisi', 'val'=>$revisionDocs??4,   'sub'=>'ditandai assessor',    'icon'=>'ti-pencil',       'color'=>'text-amber-600',  'bg'=>'bg-amber-50',  'border'=>'border-amber-100'],
            ['label'=>'Draft',        'val'=>$draftDocs??6,      'sub'=>'sedang disusun',       'icon'=>'ti-file-dots',    'color'=>'text-blue-600',   'bg'=>'bg-blue-50',   'border'=>'border-blue-100'],
            ['label'=>'Kosong',       'val'=>$emptyDocs??11,     'sub'=>'belum ada dokumen',    'icon'=>'ti-file-off',     'color'=>'text-slate-500',  'bg'=>'bg-slate-50',  'border'=>'border-slate-200'],
        ];
    @endphp

    @foreach($stats as $s)
    <div class="stat-card bg-white border {{ $s['border'] }} rounded-2xl p-4">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-500 text-slate-500">{{ $s['label'] }}</span>
            <div class="w-8 h-8 {{ $s['bg'] }} rounded-xl flex items-center justify-center">
                <i class="ti {{ $s['icon'] }} {{ $s['color'] }} text-base"></i>
            </div>
        </div>
        <div class="font-heading font-700 text-3xl text-slate-800">{{ $s['val'] }}</div>
        <div class="text-xs text-slate-400 mt-1">{{ $s['sub'] }}</div>
    </div>
    @endforeach
</div>

{{-- ══ 6 CRITERIA CARDS + NOTIF ══ --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    {{-- Criteria grid --}}
    <div class="xl:col-span-2">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-heading font-600 text-slate-800">Progress per Kriteria</h2>
            <span class="text-xs text-slate-400">Klik kriteria untuk detail dokumen</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @php
                $criteriaData = [
                    ['id'=>1,'name'=>'Budaya Mutu',        'icon'=>'ti-medal',             'color'=>'#639922','bg'=>'bg-green-50', 'text'=>'text-green-700','border'=>'border-green-100',  'pct'=>67,'uploaded'=>4,'draft'=>1,'revision'=>0,'empty'=>1,'total'=>6],
                    ['id'=>2,'name'=>'Relevansi Pendidikan','icon'=>'ti-school',            'color'=>'#378ADD','bg'=>'bg-blue-50',  'text'=>'text-blue-700', 'border'=>'border-blue-100',   'pct'=>50,'uploaded'=>3,'draft'=>2,'revision'=>0,'empty'=>1,'total'=>6],
                    ['id'=>3,'name'=>'Relevansi Penelitian','icon'=>'ti-microscope',        'color'=>'#7F77DD','bg'=>'bg-purple-50','text'=>'text-purple-700','border'=>'border-purple-100','pct'=>33,'uploaded'=>2,'draft'=>0,'revision'=>1,'empty'=>3,'total'=>6],
                    ['id'=>4,'name'=>'Relevansi PkM',      'icon'=>'ti-building-community','color'=>'#BA7517','bg'=>'bg-amber-50', 'text'=>'text-amber-700','border'=>'border-amber-100',  'pct'=>33,'uploaded'=>2,'draft'=>1,'revision'=>0,'empty'=>3,'total'=>6],
                    ['id'=>5,'name'=>'Akuntabilitas',      'icon'=>'ti-shield-check',      'color'=>'#D85A30','bg'=>'bg-red-50',   'text'=>'text-red-700',  'border'=>'border-red-100',    'pct'=>17,'uploaded'=>1,'draft'=>0,'revision'=>2,'empty'=>3,'total'=>6],
                    ['id'=>6,'name'=>'Visi dan Misi Prodi dan UPPS',  'icon'=>'ti-star',              'color'=>'#1D9E75','bg'=>'bg-teal-50',  'text'=>'text-teal-700', 'border'=>'border-teal-100',   'pct'=>20,'uploaded'=>1,'draft'=>1,'revision'=>0,'empty'=>3,'total'=>5],
                ];
                // Jika ada data dari controller, pakai $criteria, jika tidak pakai dummy
                if(isset($criteria)) {
                    // $criteriaData akan diganti data dari DB
                }
            @endphp

            @foreach($criteriaData as $c)
            <a href="{{ route('criteria.show', $c['id']) }}"
                class="crit-card bg-white border {{ $c['border'] }} rounded-2xl p-4 block hover:no-underline">

                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 {{ $c['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="ti {{ $c['icon'] }} {{ $c['text'] }} text-lg"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-500 text-sm text-slate-800 truncate">{{ $c['name'] }}</div>
                        <div class="text-xs text-slate-400">Kriteria {{ $c['id'] }} · {{ $c['total'] }} dokumen</div>
                    </div>
                    <div class="font-heading font-700 text-lg {{ $c['text'] }}">{{ $c['pct'] }}%</div>
                </div>

                {{-- Progress bar --}}
                <div class="h-1.5 bg-slate-100 rounded-full mb-3 overflow-hidden">
                    <div class="prog-bar h-full rounded-full" style="width:{{ $c['pct'] }}%; background:{{ $c['color'] }}"></div>
                </div>

                {{-- Status pills --}}
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-400">{{ $c['uploaded'] }} terunggah · {{ $c['draft'] }} draft · {{ $c['empty'] }} kosong</span>
                    <div class="flex gap-1">
                        @if($c['uploaded'] > 0)
                            <span class="text-xs px-2 py-0.5 rounded-md badge-uploaded">{{ $c['uploaded'] }}✓</span>
                        @endif
                        @if($c['revision'] > 0)
                            <span class="text-xs px-2 py-0.5 rounded-md badge-revision">{{ $c['revision'] }} revisi</span>
                        @endif
                        @if($c['draft'] > 0)
                            <span class="text-xs px-2 py-0.5 rounded-md badge-draft">{{ $c['draft'] }} draft</span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Panel kanan: Notifikasi + Aktivitas --}}
    <div class="flex flex-col gap-4">

        {{-- Notifikasi --}}
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                <h3 class="font-heading font-600 text-sm text-slate-800 flex items-center gap-2">
                    <i class="ti ti-bell-ringing text-amber-500"></i> Notifikasi
                </h3>
                <a href="{{ route('notifications.index') }}" class="text-xs text-blue-600 hover:text-blue-800">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($notifications ?? [] as $notif)
                <div class="flex gap-3 px-4 py-3 {{ is_null($notif->read_at) ? 'bg-blue-50/40' : '' }}">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                        {{ $notif->type==='deadline' ? 'bg-amber-100 text-amber-600' : ($notif->type==='revision' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600') }}">
                        <i class="ti {{ $notif->type==='deadline' ? 'ti-clock' : ($notif->type==='revision' ? 'ti-alert-triangle' : 'ti-check') }} text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-500 text-slate-800 truncate">{{ $notif->title }}</p>
                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $notif->message }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                {{-- Dummy jika belum ada data --}}
                @foreach([
                    ['type'=>'revision','title'=>'Laporan AMI perlu revisi','msg'=>'Ditandai oleh Lead Assessor — harap perbarui','time'=>'2j lalu'],
                    ['type'=>'deadline','title'=>'Deadline Kriteria 5 mendekat','msg'=>'Tersisa 14 hari, 5 dokumen belum lengkap','time'=>'1h lalu'],
                    ['type'=>'upload','title'=>'Dokumen LKPS berhasil diupload','msg'=>'Tabel LKPS Penelitian diupload oleh Andi','time'=>'Kemarin'],
                ] as $dummy)
                <div class="flex gap-3 px-4 py-3">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                        {{ $dummy['type']==='deadline' ? 'bg-amber-100 text-amber-600' : ($dummy['type']==='revision' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600') }}">
                        <i class="ti {{ $dummy['type']==='deadline' ? 'ti-clock' : ($dummy['type']==='revision' ? 'ti-alert-triangle' : 'ti-check') }} text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-500 text-slate-800">{{ $dummy['title'] }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $dummy['msg'] }}</p>
                        <p class="text-xs text-slate-400 mt-1">{{ $dummy['time'] }}</p>
                    </div>
                </div>
                @endforeach
                @endforelse
            </div>
        </div>

        {{-- Aktivitas terbaru --}}
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                <h3 class="font-heading font-600 text-sm text-slate-800 flex items-center gap-2">
                    <i class="ti ti-activity text-blue-500"></i> Aktivitas Terbaru
                </h3>
            </div>
            <div class="px-4 py-3 space-y-3">
                @foreach([
                    ['action'=>'upload','user'=>'Andi Pratama','doc'=>'Roadmap Penelitian','time'=>'10 menit lalu','icon'=>'ti-upload','color'=>'text-blue-600 bg-blue-50'],
                    ['action'=>'review','user'=>'Dr. Sari','doc'=>'Laporan AMI','time'=>'1 jam lalu','icon'=>'ti-eye','color'=>'text-purple-600 bg-purple-50'],
                    ['action'=>'revisi','user'=>'Budi Santoso','doc'=>'RPS Kecerdasan Buatan','time'=>'3 jam lalu','icon'=>'ti-edit','color'=>'text-amber-600 bg-amber-50'],
                    ['action'=>'upload','user'=>'Admin','doc'=>'Statuta & OTK','time'=>'Kemarin','icon'=>'ti-upload','color'=>'text-blue-600 bg-blue-50'],
                ] as $act)
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg {{ $act['color'] }} flex items-center justify-center flex-shrink-0">
                        <i class="ti {{ $act['icon'] }} text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-slate-800"><span class="font-500">{{ $act['user'] }}</span> {{ $act['action'] }} <span class="font-500">{{ $act['doc'] }}</span></p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $act['time'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
// Animasi progress bar saat halaman load
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.prog-bar').forEach(bar => {
        const target = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => { bar.style.width = target; }, 200);
    });
});
</script>
@endpush
@endsection