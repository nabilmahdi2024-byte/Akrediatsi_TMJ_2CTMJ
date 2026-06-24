@extends('layouts.app')

@section('title', $sectionConfig['title'])

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="font-heading font-700 text-2xl text-slate-900">{{ $sectionConfig['title'] }}</h1>
                <p class="text-sm text-slate-500 mt-2">{{ $sectionConfig['description'] }}</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('lkps.create', $section) }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">Tambah Data</a>
                <a href="{{ route('lkps.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Kembali ke Menu LKPS</a>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-heading font-600 text-lg text-slate-900">Daftar Item</h2>
        </div>
        @if($entries->isEmpty())
            <div class="px-6 py-10 text-center text-slate-500">
                Belum ada data untuk bagian ini. Gunakan tombol Tambah Data untuk membuat entri baru.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left">Judul</th>
                            <th class="px-4 py-3 text-left">Isi</th>
                            <th class="px-4 py-3 text-left">Bukti File</th>
                            <th class="px-4 py-3 text-left">Dibuat</th>
                            <th class="px-4 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($entries as $entry)
                        <tr>
                            <td class="px-4 py-4 align-top text-slate-800">{{ $entry->entry_title ?? 'Tanpa Judul' }}</td>
                            <td class="px-4 py-4 align-top text-slate-600">
                                @foreach($entry->data ?? [] as $key => $value)
                                    <div class="mb-2">
                                        <span class="font-semibold text-slate-700">{{ ucwords(str_replace('_', ' ', $key)) }}:</span>
                                        <div class="text-slate-500">{{ is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value }}</div>
                                    </div>
                                @endforeach
                            </td>
                            <td class="px-4 py-4 align-top text-slate-600">
                                @if($entry->file_name)
                                    <div class="text-slate-900 font-medium">{{ $entry->file_name }}</div>
                                    <div class="text-xs text-slate-400">{{ round($entry->file_size / 1024, 1) }} KB</div>
                                @else
                                    <span class="text-slate-400">Tidak ada file</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 align-top text-slate-600">{{ $entry->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-4 align-top text-slate-600 space-y-2">
                                <a href="{{ route('lkps.edit', [$section, $entry]) }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">Edit</a>
                                <form action="{{ route('lkps.destroy', [$section, $entry]) }}" method="POST" onsubmit="return confirm('Hapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700 transition">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
