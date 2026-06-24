@extends('layouts.app')

@section('title', 'LKPS')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="font-heading font-700 text-2xl text-slate-900">Menu LKPS</h1>
                <p class="text-sm text-slate-500 mt-2">Pilih sub menu LKPS untuk mengelola data, upload bukti, dan melihat tabel lengkap.</p>
            </div>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach($sections as $slug => $section)
        <a href="{{ route('lkps.section.index', $slug) }}" class="group block bg-white border border-slate-200 rounded-2xl p-6 hover:border-slate-300 hover:shadow-sm transition">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-heading font-600 text-lg text-slate-900">{{ $section['title'] }}</h2>
                    <p class="text-sm text-slate-500 mt-2">{{ $section['description'] }}</p>
                </div>
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-700">→</span>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
