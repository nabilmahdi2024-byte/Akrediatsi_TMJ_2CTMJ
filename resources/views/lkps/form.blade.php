@extends('layouts.app')

@section('title', ($entry->exists ? 'Edit' : 'Tambah') . ' ' . $sectionConfig['title'])

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="font-heading font-700 text-2xl text-slate-900">{{ $entry->exists ? 'Edit' : 'Tambah' }} {{ $sectionConfig['title'] }}</h1>
                <p class="text-sm text-slate-500 mt-2">Isi formulir berikut sesuai data yang diminta dan unggah bukti jika ada.</p>
            </div>
            <a href="{{ route('lkps.section.index', $section) }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Kembali</a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <form action="{{ $entry->exists ? route('lkps.update', [$section, $entry]) : route('lkps.store', $section) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($entry->exists)
                @method('PUT')
            @endif

            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="text-sm font-semibold text-slate-700">Judul Entri</label>
                    <input type="text" name="entry_title" value="{{ old('entry_title', $entry->entry_title) }}" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" placeholder="Contoh: Identitas Program Studi" />
                    @error('entry_title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                @foreach($sectionConfig['fields'] as $field => $meta)
                    <div class="md:col-span-2">
                        <label class="text-sm font-semibold text-slate-700">{{ $meta['label'] }}</label>
                        @if($meta['type'] === 'textarea')
                            <textarea name="{{ $field }}" rows="4" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old($field, $entry->data[$field] ?? '') }}</textarea>
                        @elseif($meta['type'] === 'file')
                            <input type="file" name="{{ $field }}" class="mt-2 block w-full text-sm text-slate-700" />
                            @if(isset($entry->data[$field]['name']))
                                <div class="mt-2 text-xs text-slate-500">Berkas saat ini: {{ $entry->data[$field]['name'] }}</div>
                            @endif
                        @else
                            <input type="{{ $meta['type'] === 'number' ? 'number' : ($meta['type'] === 'date' ? 'date' : 'text') }}" name="{{ $field }}" value="{{ old($field, $entry->data[$field] ?? '') }}" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" />
                        @endif
                        @error($field)<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('lkps.section.index', $section) }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
