@extends('layouts.app')

@section('title', 'Semua Dokumen')

@section('main_class', 'p-0')

@section('content')

@push('styles')
<style>
.doc-row { transition: background 0.12s; }
.doc-row:hover { background: #F8FAFC; }
.status-badge {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
    font-weight: 500;
    border-radius: 0.375rem;
}
.status-empty { background: #F1F5F9; color: #64748B; }
.status-draft { background: #FEF3C7; color: #92400E; }
.status-uploaded { background: #DCFCE7; color: #166534; }
.status-revision { background: #FED7AA; color: #92400E; }
.collapse-btn { transition: transform 0.2s; }
.collapse-btn.active { transform: rotate(90deg); }
.search-input {
    background: #F8FAFC;
    border-color: #CBD5E1;
}
.search-input:focus {
    border-color: #3B82F6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
}
</style>
@endpush

<div x-data="{ activeCategory: 'all', activeCriterion: 'all', search: '' }" class="space-y-6">
    <section class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="grid gap-6 xl:grid-cols-[1.6fr_1.4fr] items-start">
            <div class="space-y-4">
                <div class="space-y-3">
                    <h1 class="font-heading font-700 text-2xl text-slate-900">Semua Dokumen</h1>
                    <p class="text-slate-500 max-w-2xl">Lihat seluruh dokumen wajib yang sudah terupload untuk setiap kriteria akreditasi. Gunakan pencarian dan filter untuk menemukan dokumen lebih cepat.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                        <select x-model="activeCategory"
                            class="block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="all">Semua Kategori</option>
                            @foreach (['input' => 'Input', 'process' => 'Process', 'output' => 'Output', 'outcome' => 'Outcome'] as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Kriteria</label>
                        <select x-model="activeCriterion"
                            class="block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="all">Semua Kriteria</option>
                            @foreach ($criteria as $criterion)
                                <option value="{{ $criterion->id }}">{{ $criterion->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-1">
                <label class="block text-sm font-semibold text-slate-700">Cari dokumen</label>
                <div class="relative mt-2">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                        </svg>
                    </span>
                    <input type="text" x-model="search" @input="search = $event.target.value.toLowerCase()"
                        placeholder="Cari nama, deskripsi, atau kriteria"
                        class="search-input block w-full rounded-2xl border px-10 py-3 text-sm text-slate-800 focus:outline-none transition" />
                </div>
            </div>
        </div>

        <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:justify-end">
            <form action="{{ route('documents.clearAll') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus semua isi dokumen dari semua kriteria? Proses ini tidak dapat dibatalkan.');">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-orange-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-orange-700">
                    Hapus Semua Dokumen
                </button>
            </form>
            <form action="{{ route('documents.clearAllItems') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus semua daftar dokumen dari setiap kriteria? Proses ini akan menghapus semua item daftar dokumen dan file terkait.');">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-red-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                    Hapus Semua Daftar Dokumen
                </button>
            </form>
        </div>
    </section>

    {{-- ══ CRITICAL NOTICE ══ --}}
@if ($criteria->sum(fn($c) => $c->documentItems->count()) === 0)
<div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
    <p class="text-amber-800 text-sm">Belum ada dokumen yang didaftarkan dalam sistem.</p>
</div>
@endif

{{-- ══ KRITERIA SECTIONS ══ --}}
@foreach ($criteria as $criterion)
<div x-show="activeCriterion === 'all' || activeCriterion === '{{ $criterion->id }}'"
     x-cloak
     class="mb-6 bg-white rounded-2xl border border-slate-200 overflow-hidden">
    
    {{-- HEADER KRITERIA --}}
    <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-slate-100 border-b border-slate-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-slate-200 rounded-lg flex items-center justify-center flex-shrink-0">
                    <span class="font-heading font-700 text-slate-700">{{ $criterion->order_number }}</span>
                </div>
                <div>
                    <h2 class="font-heading font-600 text-lg text-slate-800">{{ $criterion->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $criterion->description }}</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-sm font-600 text-slate-700">
                    {{ $criterion->documentItems->count() }} Item
                </div>
                <div class="text-xs text-slate-500">
                    {{ $criterion->documentItems->sum(fn($di) => $di->documents->count()) }} Dokumen
                </div>
            </div>
        </div>
    </div>

    {{-- DOCUMENT ITEMS ──────────────────────────────────────────── --}}
    @if ($criterion->documentItems->count() === 0)
        <div class="px-6 py-8 text-center">
            <p class="text-slate-400 text-sm">Belum ada item dokumen untuk kriteria ini.</p>
        </div>
    @else
        <div class="divide-y divide-slate-100">
            @foreach ($criterion->documentItems as $item)
            <div x-data="{ open: false }"
                 x-show="(activeCategory === 'all' || activeCategory === '{{ $item->category }}') && (search === '' || '{{ addslashes(strtolower($item->name.' '.$item->description.' '.$criterion->name)) }}'.includes(search))"
                 x-cloak
                 class="transition">
                {{-- ITEM HEADER ──────────────────────────────────── --}}
                <div @click="open = !open" class="px-6 py-4 cursor-pointer hover:bg-slate-50 transition flex items-center gap-4">
                    <div class="flex-shrink-0">
                        <svg class="collapse-btn transition" :class="{ active: open }" 
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                            class="w-5 h-5 text-slate-400">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                    
                    <div class="flex-1">
                        <div class="font-600 text-slate-800">{{ $item->name }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $item->description }}</div>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-xs font-500 px-2 py-1 rounded bg-slate-100 text-slate-700 capitalize">
                                {{ $item->category }}
                            </span>
                            @if ($item->documents->count() > 0)
                                <span class="text-xs font-500 px-2 py-1 rounded bg-green-50 text-green-700">
                                    ✓ {{ $item->documents->count() }} Dokumen
                                </span>
                            @else
                                <span class="text-xs font-500 px-2 py-1 rounded bg-slate-100 text-slate-600">
                                    Belum Ada Dokumen
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ITEM EXPANDED ──────────────────────────────────── --}}
                <div x-show="open" x-transition class="bg-slate-50 px-6 py-4 border-t border-slate-100">
                    
                    {{-- DOKUMEN LIST ──────────────────────────────── --}}
                    @if ($item->documents->count() === 0)
                        <div class="text-center py-6">
                            <p class="text-slate-400 text-sm mb-4">Belum ada dokumen terupload.</p>
                            <button type="button" class="text-blue-600 text-sm font-500 hover:text-blue-700">
                                Upload Dokumen Pertama
                            </button>
                        </div>
                    @else
                        <div class="space-y-3 mb-6">
                            @foreach ($item->documents as $doc)
                            <div class="bg-white border border-slate-200 rounded-lg p-4 flex items-start justify-between hover:border-slate-300 transition">
                                <div class="flex-1 min-w-0">
                                    {{-- File Info --}}
                                    <div class="flex items-start gap-3">
                                        <div class="mt-1 text-slate-400">
                                            @php
                                                $ext = strtoupper($doc->file_type);
                                                $icon_color = match($ext) {
                                                    'PDF' => 'text-red-600',
                                                    'DOCX' => 'text-blue-600',
                                                    'XLSX' => 'text-green-600',
                                                    default => 'text-slate-600',
                                                };
                                            @endphp
                                            <span class="font-700 text-sm {{ $icon_color }}">{{ $ext }}</span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-500 text-slate-800 truncate text-sm">{{ $doc->file_name }}</p>
                                            <div class="mt-1 flex flex-wrap gap-2 text-xs text-slate-500">
                                                <span>📦 {{ number_format($doc->file_size / 1024, 0) }} KB</span>
                                                <span>📅 {{ $doc->created_at->format('d M Y') }}</span>
                                                <span>⏰ {{ $doc->created_at->format('H:i') }}</span>
                                                @if ($doc->uploader)
                                                    <span>👤 {{ $doc->uploader->name }}</span>
                                                @endif
                                            </div>
                                            @if ($doc->reviewer_notes)
                                                <div class="mt-2 text-xs bg-amber-50 text-amber-800 p-2 rounded border border-amber-200">
                                                    <strong>Catatan:</strong> {{ $doc->reviewer_notes }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    {{-- Status Badge --}}
                                    <div class="mt-3 flex gap-2">
                                        @php
                                            $statusClass = match($doc->status) {
                                                'uploaded' => 'status-uploaded',
                                                'draft' => 'status-draft',
                                                'needs_revision' => 'status-revision',
                                                default => 'status-empty',
                                            };
                                            $statusLabel = match($doc->status) {
                                                'uploaded' => '✓ Terunggah',
                                                'draft' => '📝 Draft',
                                                'needs_revision' => '⚠️ Perlu Revisi',
                                                default => 'Kosong',
                                            };
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="flex-shrink-0 ml-4 flex items-center gap-2">
                                    <a href="{{ route('documents.download', $doc) }}" 
                                        class="p-2 hover:bg-blue-50 rounded-lg text-blue-600 transition" 
                                        title="Download">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('documents.destroy', $doc) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 hover:bg-red-50 rounded-lg text-red-600 transition" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- UPLOAD FORM ──────────────────────────────── --}}
                    <div class="border-t border-slate-200 pt-4 mt-4">
                        <form action="{{ route('documents.upload', $item) }}" method="POST" enctype="multipart/form-data" 
                            x-data="{ dragging: false }">
                            @csrf
                            <div class="grid md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-500 text-slate-700 mb-2">Upload Dokumen</label>
                                    <div class="border-2 border-dashed border-slate-300 rounded-lg p-6 text-center cursor-pointer hover:border-slate-400 transition"
                                        @dragover.prevent="dragging = true"
                                        @dragleave.prevent="dragging = false"
                                        @drop.prevent="dragging = false; document.querySelector('input[name=file]').files = $event.dataTransfer.files"
                                        :class="{ 'border-blue-400 bg-blue-50': dragging }">
                                        <input type="file" name="file" required accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png"
                                            class="hidden" @change="$el.parentElement.click()">
                                        <svg class="mx-auto h-12 w-12 text-slate-400 mb-3" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h24a4 4 0 004-4V20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M4 20h40M24 4v20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <p class="text-sm font-500 text-slate-700">Klik atau drag file untuk upload</p>
                                        <p class="text-xs text-slate-500 mt-1">PDF, DOCX, XLSX, JPG max 20MB</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-500 text-slate-700 mb-2">Status</label>
                                    <select name="status" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                        <option value="uploaded">Terunggah</option>
                                        <option value="draft">Draft</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-500 text-slate-700 mb-2">Catatan (opsional)</label>
                                    <input type="text" name="notes" placeholder="Catatan untuk reviewer" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-500 rounded-lg transition text-sm">
                                        Upload Dokumen
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endforeach

{{-- ══ EMPTY STATE ══ --}}
@if ($criteria->count() === 0)
<div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
    <svg class="mx-auto h-12 w-12 text-slate-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
    <p class="text-slate-600 font-500">Tidak ada kriteria ditemukan</p>
    <p class="text-slate-500 text-sm mt-1">Mulai dengan membuat kriteria baru</p>
</div>
@endif

@endsection
