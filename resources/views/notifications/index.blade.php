@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')

<div class="max-w-3xl">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="font-heading font-700 text-xl text-slate-800">Notifikasi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Semua pemberitahuan terkait akreditasi Anda</p>
        </div>
        <a href="{{ route('notifications.markAllRead') }}"
            class="flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-xl transition-colors">
            <i class="ti ti-checks"></i> Tandai semua dibaca
        </a>
    </div>

    {{-- Filter tabs --}}
    <div x-data="{ tab: 'all' }" class="space-y-4">
        <div class="flex gap-2 bg-slate-100 p-1 rounded-xl w-fit">
            @foreach([['all','Semua'],['unread','Belum Dibaca'],['deadline','Deadline'],['revision','Revisi'],['upload','Upload']] as $t)
            <button @click="tab = '{{ $t[0] }}'"
                :class="tab === '{{ $t[0] }}' ? 'bg-white shadow-sm text-navy-700' : 'text-slate-500 hover:text-slate-700'"
                class="px-3 py-1.5 text-xs font-500 rounded-lg transition-all">
                {{ $t[1] }}
            </button>
            @endforeach
        </div>

        {{-- Notif list --}}
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden divide-y divide-slate-100">
            @php
                $notifDummy = [
                    ['id'=>1,'type'=>'revision','title'=>'Laporan AMI perlu revisi','msg'=>'Ditandai oleh Lead Assessor Dr. Sari. Harap perbarui sebelum Jumat, 24 Jan 2025.','time'=>'2 jam lalu','read'=>false,'criterion'=>'Budaya Mutu'],
                    ['id'=>2,'type'=>'deadline','title'=>'Deadline Kriteria 5 — 14 hari lagi','msg'=>'Akuntabilitas memiliki 5 dokumen yang belum lengkap. Segera upload sebelum deadline.','time'=>'1 hari lalu','read'=>false,'criterion'=>'Akuntabilitas'],
                    ['id'=>3,'type'=>'upload','title'=>'Tabel LKPS Penelitian berhasil diupload','msg'=>'Andi Pratama mengupload Tabel LKPS Penelitian Dosen pada Kriteria 3.','time'=>'2 hari lalu','read'=>true,'criterion'=>'Rel. Penelitian'],
                    ['id'=>4,'type'=>'revision','title'=>'RPS Kecerdasan Buatan perlu diperbaiki','msg'=>'Assessor meminta revisi pada metode pembelajaran. Batas waktu: 3 hari.','time'=>'3 hari lalu','read'=>true,'criterion'=>'Rel. Pendidikan'],
                    ['id'=>5,'type'=>'upload','title'=>'Roadmap PkM berhasil diverifikasi','msg'=>'Dokumen Roadmap PkM Anda telah diverifikasi dan statusnya berubah menjadi Terunggah.','time'=>'5 hari lalu','read'=>true,'criterion'=>'Rel. PkM'],
                    ['id'=>6,'type'=>'system','title'=>'Selamat datang di AccreditTrack','msg'=>'Akun Anda telah aktif. Mulai dengan melengkapi dokumen Kriteria 1 — Budaya Mutu.','time'=>'1 minggu lalu','read'=>true,'criterion'=>null],
                ];
            @endphp

            @foreach($notifDummy as $n)
            @php
                $icon = match($n['type']) {
                    'deadline' => ['ti-clock','bg-amber-100 text-amber-600'],
                    'revision' => ['ti-alert-triangle','bg-red-100 text-red-600'],
                    'upload'   => ['ti-circle-check','bg-green-100 text-green-600'],
                    default    => ['ti-bell','bg-blue-100 text-blue-600'],
                };
            @endphp
            <div class="flex gap-4 px-5 py-4 {{ !$n['read'] ? 'bg-blue-50/30' : '' }} hover:bg-slate-50 transition-colors">
                <div class="w-9 h-9 rounded-xl {{ $icon[1] }} flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="ti {{ $icon[0] }} text-base"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-sm font-500 text-slate-800">
                            {{ $n['title'] }}
                            @if(!$n['read'])
                                <span class="inline-block w-2 h-2 bg-blue-500 rounded-full ml-1 align-middle"></span>
                            @endif
                        </p>
                        <span class="text-xs text-slate-400 whitespace-nowrap flex-shrink-0">{{ $n['time'] }}</span>
                    </div>
                    <p class="text-sm text-slate-500 mt-0.5 leading-relaxed">{{ $n['msg'] }}</p>
                    @if($n['criterion'])
                        <span class="inline-block mt-2 text-xs text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">
                            <i class="ti ti-tag"></i> {{ $n['criterion'] }}
                        </span>
                    @endif
                </div>
                <div class="flex flex-col gap-1 flex-shrink-0">
                    @if(!$n['read'])
                    <a href="#" class="text-xs text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded-lg transition-colors whitespace-nowrap">
                        Tandai dibaca
                    </a>
                    @endif
                    <a href="#" class="text-xs text-slate-400 hover:text-red-500 px-2 py-1 rounded-lg hover:bg-red-50 transition-colors text-center">
                        <i class="ti ti-trash"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

@endsection