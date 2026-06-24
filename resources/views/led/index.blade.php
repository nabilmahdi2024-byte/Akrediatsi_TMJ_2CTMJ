@extends('layouts.app')

@section('title', 'Laporan Evaluasi Diri (LED)')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-700 text-2xl text-slate-900">Laporan Evaluasi Diri (LED)</h1>
                <p class="text-sm text-slate-500 mt-2">Pilih sub poin LED untuk mengelola tulisan dan bukti masing-masing kriteria.</p>
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach($titles as $number => $title)
        @php $section = $sections[$number] ?? null; @endphp
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Sub Poin</div>
                    <h2 class="font-heading font-600 text-lg text-slate-900">{{ $title }}</h2>
                </div>
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-700">{{ $number }}</span>
            </div>
            <p class="text-sm text-slate-500 mb-4">{{ $section?->title ? 'Disimpan: ' . $section->created_at->format('d M Y') : 'Belum ada data.' }}</p>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('led.edit', $number) }}" class="inline-flex items-center justify-center rounded-full bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700 transition">Isi / Edit</a>
                @if($section)
                <form action="{{ route('led.destroy', $number) }}" method="POST" onsubmit="return confirm('Hapus data LED untuk {{ $title }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700 transition">Hapus</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
