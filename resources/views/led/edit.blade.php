@extends('layouts.app')

@section('title', 'LED - ' . $section->title)

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-700 text-2xl text-slate-900">{{ $section->title }}</h1>
                <p class="text-sm text-slate-500 mt-2">Isi konten evaluasi diri dan unggah bukti sesuai kriteria.</p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <form action="{{ route('led.update', $section->criterion_number) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700">Teks Evaluasi</label>
                <textarea name="content" rows="10" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('content', $section->content) }}</textarea>
                @error('content')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Unggah Bukti</label>
                <input type="file" name="file" class="mt-2 block w-full text-sm text-slate-700" />
                @if($section->file_name)
                    <div class="mt-2 text-xs text-slate-500">Berkas saat ini: {{ $section->file_name }}</div>
                @endif
                @error('file')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('led.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
