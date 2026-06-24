@extends('layouts.app')

@section('title', 'Laporan & Ekspor')

@section('content')

<div class="max-w-4xl space-y-5">

    {{-- Header --}}
    <div>
        <h1 class="font-heading font-700 text-xl text-slate-800">Laporan & Ekspor</h1>
        <p class="text-sm text-slate-500 mt-0.5">Unduh laporan progress dan data LKPS akreditasi</p>
    </div>

    {{-- ══ RINGKASAN EKSPOR CEPAT ══ --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach([
            ['title'=>'Laporan Progress Lengkap','desc'=>'Ringkasan progress 6 kriteria dan status semua dokumen','icon'=>'ti-report','color'=>'text-blue-600','bg'=>'bg-blue-50','border'=>'border-blue-100','type'=>'pdf'],
            ['title'=>'Data LKPS (Excel)','desc'=>'Tabel LKPS penelitian, PkM, dan data kuantitatif siap isi','icon'=>'ti-table','color'=>'text-green-600','bg'=>'bg-green-50','border'=>'border-green-100','type'=>'excel'],
            ['title'=>'Checklist Dokumen','desc'=>'Daftar lengkap 36 dokumen beserta status terkini','icon'=>'ti-checklist','color'=>'text-purple-600','bg'=>'bg-purple-50','border'=>'border-purple-100','type'=>'pdf'],
        ] as $exp)
        <div class="bg-white border {{ $exp['border'] }} rounded-2xl p-5">
            <div class="w-10 h-10 {{ $exp['bg'] }} rounded-xl flex items-center justify-center mb-3">
                <i class="ti {{ $exp['icon'] }} {{ $exp['color'] }} text-xl"></i>
            </div>
            <h3 class="font-500 text-sm text-slate-800 mb-1">{{ $exp['title'] }}</h3>
            <p class="text-xs text-slate-500 mb-4">{{ $exp['desc'] }}</p>
            <form method="POST" action="{{ route('reports.export') }}">
                @csrf
                <input type="hidden" name="type" value="{{ $exp['type'] }}">
                <input type="hidden" name="report" value="{{ str_replace(' ','_',$exp['title']) }}">
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 text-xs font-500 {{ $exp['color'] }} bg-slate-50 hover:{{ $exp['bg'] }} border border-slate-200 py-2 rounded-xl transition-colors">
                    <i class="ti ti-download text-sm"></i>
                    Unduh {{ strtoupper($exp['type']) }}
                </button>
            </form>
        </div>
        @endforeach
    </div>

    {{-- ══ EKSPOR PER KRITERIA ══ --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-heading font-600 text-sm text-slate-800">Ekspor Per Kriteria</h2>
            <p class="text-xs text-slate-500 mt-0.5">Unduh laporan dan dokumen untuk setiap kriteria secara terpisah</p>
        </div>

        <div class="divide-y divide-slate-100">
            @php
                $criteriaExport = [
                    ['id'=>1,'name'=>'Budaya Mutu',        'color'=>'#639922','pct'=>67,'uploaded'=>4,'total'=>6,'icon'=>'ti-medal'],
                    ['id'=>2,'name'=>'Relevansi Pendidikan','color'=>'#378ADD','pct'=>50,'uploaded'=>3,'total'=>6,'icon'=>'ti-school'],
                    ['id'=>3,'name'=>'Relevansi Penelitian','color'=>'#7F77DD','pct'=>33,'uploaded'=>2,'total'=>6,'icon'=>'ti-microscope'],
                    ['id'=>4,'name'=>'Relevansi PkM',      'color'=>'#BA7517','pct'=>33,'uploaded'=>2,'total'=>6,'icon'=>'ti-building-community'],
                    ['id'=>5,'name'=>'Akuntabilitas',      'color'=>'#D85A30','pct'=>17,'uploaded'=>1,'total'=>6,'icon'=>'ti-shield-check'],
                    ['id'=>6,'name'=>'Visi dan Misi Prodi dan UPPS',  'color'=>'#1D9E75','pct'=>20,'uploaded'=>1,'total'=>5,'icon'=>'ti-star'],
                ];
            @endphp

            @foreach($criteriaExport as $ce)
            <div class="flex items-center gap-4 px-5 py-4">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                    style="background: {{ $ce['color'] }}20">
                    <i class="ti {{ $ce['icon'] }} text-sm" style="color:{{ $ce['color'] }}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="font-500 text-sm text-slate-800">Kriteria {{ $ce['id'] }} — {{ $ce['name'] }}</span>
                        <span class="text-xs text-slate-400">{{ $ce['uploaded'] }}/{{ $ce['total'] }} dokumen</span>
                    </div>
                    <div class="h-1.5 bg-slate-100 rounded-full w-48 overflow-hidden">
                        <div class="h-full rounded-full" style="width:{{ $ce['pct'] }}%; background:{{ $ce['color'] }}"></div>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('reports.export') }}">
                        @csrf
                        <input type="hidden" name="criterion_id" value="{{ $ce['id'] }}">
                        <input type="hidden" name="type" value="pdf">
                        <button type="submit" class="flex items-center gap-1 text-xs text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors border border-red-100">
                            <i class="ti ti-file-type-pdf"></i> PDF
                        </button>
                    </form>
                    <form method="POST" action="{{ route('reports.export') }}">
                        @csrf
                        <input type="hidden" name="criterion_id" value="{{ $ce['id'] }}">
                        <input type="hidden" name="type" value="excel">
                        <button type="submit" class="flex items-center gap-1 text-xs text-green-600 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg transition-colors border border-green-100">
                            <i class="ti ti-file-type-xls"></i> Excel
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ══ IMPORT DOKUMEN MASSAL ══ --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden" x-data="{ tab: 'import' }">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-3">
            <button @click="tab='import'" :class="tab==='import' ? 'text-navy-700 border-b-2 border-navy-600 pb-1' : 'text-slate-500'"
                class="font-heading font-600 text-sm transition-colors">
                <i class="ti ti-upload mr-1"></i> Import Massal
            </button>
            <button @click="tab='history'" :class="tab==='history' ? 'text-navy-700 border-b-2 border-navy-600 pb-1' : 'text-slate-500'"
                class="font-heading font-600 text-sm transition-colors">
                <i class="ti ti-history mr-1"></i> Riwayat Ekspor
            </button>
        </div>

        {{-- Import tab --}}
        <div x-show="tab === 'import'" class="p-5">
            <p class="text-sm text-slate-600 mb-4">Upload banyak dokumen sekaligus menggunakan file ZIP atau upload dokumen individual ke beberapa kriteria.</p>

            <form method="POST" action="{{ route('documents.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-500 text-slate-600 mb-1.5 block">Target Kriteria</label>
                    <select name="criterion_id" class="w-full border border-slate-200 rounded-xl py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                        <option value="">— Semua kriteria —</option>
                        @foreach([1=>'Budaya Mutu',2=>'Relevansi Pendidikan',3=>'Relevansi Penelitian',4=>'Relevansi PkM',5=>'Akuntabilitas',6=>'Visi dan Misi Prodi dan UPPS'] as $id => $name)
                        <option value="{{ $id }}">Kriteria {{ $id }} — {{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="upload-zone rounded-xl p-8 text-center cursor-pointer border-2 border-dashed border-slate-200 hover:border-navy-400 hover:bg-blue-50/30 transition-all"
                    onclick="document.getElementById('massUpload').click()">
                    <i class="ti ti-folder-up text-4xl text-slate-300 block mb-2"></i>
                    <p class="text-sm font-500 text-slate-600">Upload file ZIP atau beberapa PDF sekaligus</p>
                    <p class="text-xs text-slate-400 mt-1">ZIP, PDF, DOCX, XLSX · Maks. 100 MB total</p>
                    <input type="file" id="massUpload" name="files[]" multiple class="hidden"
                        accept=".pdf,.docx,.xlsx,.zip">
                </div>

                <button type="submit"
                    class="w-full bg-navy-600 hover:bg-navy-800 text-white py-2.5 rounded-xl text-sm font-500 transition-colors flex items-center justify-center gap-2"
                    style="background:#1A365D">
                    <i class="ti ti-upload"></i> Mulai Import
                </button>
            </form>
        </div>

        {{-- History tab --}}
        <div x-show="tab === 'history'" class="divide-y divide-slate-100">
            @foreach([
                ['name'=>'Laporan Progress Lengkap','type'=>'PDF','size'=>'1.2 MB','by'=>'Admin','date'=>'26 Jan 2025 14:30'],
                ['name'=>'Data LKPS Penelitian','type'=>'Excel','size'=>'540 KB','by'=>'Andi Pratama','date'=>'24 Jan 2025 09:15'],
                ['name'=>'Checklist Dokumen — Kriteria 1','type'=>'PDF','size'=>'340 KB','by'=>'Dr. Sari','date'=>'20 Jan 2025 16:00'],
                ['name'=>'Laporan Progress Lengkap','type'=>'PDF','size'=>'1.1 MB','by'=>'Admin','date'=>'15 Jan 2025 11:00'],
            ] as $hist)
            <div class="flex items-center gap-4 px-5 py-3">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                    {{ $hist['type']==='PDF' ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-600' }}">
                    <i class="ti {{ $hist['type']==='PDF' ? 'ti-file-type-pdf' : 'ti-file-type-xls' }} text-base"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-500 text-slate-800">{{ $hist['name'] }}</p>
                    <p class="text-xs text-slate-400">{{ $hist['size'] }} · {{ $hist['by'] }} · {{ $hist['date'] }}</p>
                </div>
                <a href="#" class="text-xs text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                    <i class="ti ti-download text-xs"></i> Unduh
                </a>
            </div>
            @endforeach
        </div>
    </div>

</div>

@endsection