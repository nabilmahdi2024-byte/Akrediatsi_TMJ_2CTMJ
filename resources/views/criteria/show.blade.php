@extends('layouts.app')

@section('title', $criterion->name ?? 'Kriteria')

@section('content')

@push('styles')
<style>
.doc-row { transition: background 0.12s; }
.doc-row:hover { background: #F8FAFC; }
.upload-zone { border: 2px dashed #CBD5E1; transition: border-color 0.2s, background 0.2s; }
.upload-zone:hover, .upload-zone.dragover { border-color: #1A365D; background: #EFF6FF; }
.tab-btn { transition: all 0.15s; }
.tab-btn.active { background: white; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
</style>
@endpush

@php
$criterionConfig = [
    1 => ['color'=>'#639922','bg'=>'bg-green-50','text'=>'text-green-700','border'=>'border-green-200','icon'=>'ti-medal'],
    2 => ['color'=>'#378ADD','bg'=>'bg-blue-50','text'=>'text-blue-700','border'=>'border-blue-200','icon'=>'ti-school'],
    3 => ['color'=>'#7F77DD','bg'=>'bg-purple-50','text'=>'text-purple-700','border'=>'border-purple-200','icon'=>'ti-microscope'],
    4 => ['color'=>'#BA7517','bg'=>'bg-amber-50','text'=>'text-amber-700','border'=>'border-amber-200','icon'=>'ti-building-community'],
    5 => ['color'=>'#D85A30','bg'=>'bg-red-50','text'=>'text-red-700','border'=>'border-red-200','icon'=>'ti-shield-check'],
    6 => ['color'=>'#1D9E75','bg'=>'bg-teal-50','text'=>'text-teal-700','border'=>'border-teal-200','icon'=>'ti-star'],
];
$cfg = $criterionConfig[$criterion->order_number ?? 1];

// Dummy data jika belum dari DB
$dummyItems = [
    ['id'=>1,'name'=>'Kebijakan & Manual SPMI','desc'=>'Dokumen arah mutu dan panduan teknis siklus mutu institusi.','category'=>'input','status'=>'uploaded','file'=>'SPMI_Kebijakan_2024.pdf','size'=>'2.4 MB','uploader'=>'Andi Pratama','date'=>'12 Jan 2025'],
    ['id'=>2,'name'=>'Dokumen Standar SPMI','desc'=>'Target mutu akademik dan non-akademik di atas SN-Dikti.','category'=>'input','status'=>'uploaded','file'=>'Standar_SPMI_v2.pdf','size'=>'1.8 MB','uploader'=>'Admin','date'=>'10 Jan 2025'],
    ['id'=>3,'name'=>'Formulir SPMI','desc'=>'Instrumen dan format isian pelaksanaan siklus mutu.','category'=>'process','status'=>'draft','file'=>'Formulir_SPMI_draft.docx','size'=>'540 KB','uploader'=>'Budi S.','date'=>'15 Jan 2025'],
    ['id'=>4,'name'=>'Laporan Audit Mutu Internal (AMI)','desc'=>'Bukti pelaksanaan audit tahunan dan SK tim auditor.','category'=>'process','status'=>'needs_revision','file'=>'Laporan_AMI_2024.pdf','size'=>'3.1 MB','uploader'=>'Admin','date'=>'8 Jan 2025'],
    ['id'=>5,'name'=>'Risalah Rapat Tinjauan Manajemen','desc'=>'Notulen RTM dan rencana tindak lanjut temuan audit.','category'=>'output','status'=>'empty','file'=>null,'size'=>null,'uploader'=>null,'date'=>null],
    ['id'=>6,'name'=>'Bukti Peningkatan Standar','desc'=>'Dokumen resmi kenaikan target standar mutu.','category'=>'outcome','status'=>'empty','file'=>null,'size'=>null,'uploader'=>null,'date'=>null],
];
$items = $documentItems ?? $dummyItems;
$pct = $criterion->progressPercentage ?? 67;
@endphp

{{-- ══ HEADER KRITERIA ══ --}}
<div class="bg-white border border-slate-200 rounded-2xl p-5 mb-5">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 {{ $cfg['bg'] }} rounded-2xl flex items-center justify-center flex-shrink-0">
            <i class="ti {{ $cfg['icon'] }} {{ $cfg['text'] }} text-2xl"></i>
        </div>
        <div class="flex-1">
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs font-500 {{ $cfg['text'] }} {{ $cfg['bg'] }} px-2 py-0.5 rounded-full border {{ $cfg['border'] }}">
                    Kriteria {{ $criterion->order_number ?? 1 }}
                </span>
            </div>
            <h1 class="font-heading font-700 text-xl text-slate-800">{{ $criterion->name ?? 'Budaya Mutu' }}</h1>
            <p class="text-sm text-slate-500 mt-0.5">{{ $criterion->description ?? 'Membuktikan sistem penjaminan mutu internal berjalan secara konsisten.' }}</p>
        </div>

        {{-- Progress ring --}}
        <div class="hidden md:flex items-center gap-4">
            <div class="text-right">
                <div class="font-heading font-700 text-3xl {{ $cfg['text'] }}">{{ $pct }}%</div>
                <div class="text-xs text-slate-400">kelengkapan</div>
            </div>
            <div class="w-16 h-16 relative">
                <svg class="w-16 h-16 -rotate-90" viewBox="0 0 64 64">
                    <circle cx="32" cy="32" r="26" fill="none" stroke="#E2E8F0" stroke-width="5"/>
                    <circle cx="32" cy="32" r="26" fill="none" stroke="{{ $cfg['color'] }}" stroke-width="5"
                        stroke-dasharray="{{ $pct * 1.634 }} 163.36" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Progress bar --}}
    <div class="mt-4">
        <div class="flex justify-between text-xs text-slate-500 mb-1.5">
            <span>Progress dokumen</span>
            <span>{{ collect($items)->where('status','uploaded')->count() }} dari {{ count($items) }} dokumen terunggah</span>
        </div>
        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full prog-bar" style="width:{{ $pct }}%; background:{{ $cfg['color'] }}"></div>
        </div>
    </div>
</div>

{{-- ══ TREE PPEPP + FILTER TABS ══ --}}

@php
    $grouped = collect($items)->groupBy(function($i){ return $i['ppepp_section'] ?? ($i->ppepp_section ?? ($i['category'] ?? ($i->category ?? 'other'))); });
    $ppeppOrder = [
        'penetapan' => 'PENETAPAN',
        'pelaksanaan' => 'PELAKSANAAN',
        'evaluasi' => 'EVALUASI',
        'pengendalian' => 'PENGENDALIAN',
        'peningkatan' => 'PENINGKATAN',
    ];
@endphp

<div class="mb-4">
    <h3 class="text-sm font-600 mb-2">Struktur PPEPP</h3>
    <div class="bg-white border border-slate-100 rounded-lg p-3">
        <ul class="text-sm space-y-2">
            @foreach($ppeppOrder as $key => $label)
                <li>
                    <div class="font-600">{{ $label }}</div>
                    <ul class="ml-4 mt-1 text-xs text-slate-600 space-y-1">
                        @forelse($grouped[$key] ?? [] as $it)
                            <li class="flex items-center justify-between group">
                                <span>- {{ $it['name'] ?? $it->name }}</span>
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        type="button"
                                        @click="document.getElementById('ppepp-edit-modal-{{ $it['id'] ?? $it->id }}').classList.remove('hidden')"
                                        class="text-blue-600 hover:text-blue-800 text-xs px-2 py-0.5 rounded hover:bg-blue-50">
                                        Edit
                                    </button>
                                    <form action="{{ route('criteria.items.destroy', $it['id'] ?? $it->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus item PPEPP ini? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-xs px-2 py-0.5 rounded hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="text-slate-400">- (Belum ada item)</li>
                        @endforelse
                    </ul>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="mt-3">
        <button @click="document.getElementById('ppepp-new-modal').classList.remove('hidden')"
            class="text-sm bg-emerald-600 text-white px-3 py-1.5 rounded-lg">Tambah Item PPEPP</button>
    </div>

    <div id="ppepp-new-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-lg w-full max-w-md p-4">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-600">Tambah Item PPEPP</h4>
                <button @click="document.getElementById('ppepp-new-modal').classList.add('hidden')" class="text-slate-400">&times;</button>
            </div>
            <form action="{{ route('criteria.items.store', $criterion->order_number) }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="text-xs">Nama Item</label>
                    <input name="name" required class="w-full border rounded px-3 py-2 text-sm" />
                </div>
                <div class="mb-2">
                    <label class="text-xs">Deskripsi (opsional)</label>
                    <textarea name="description" class="w-full border rounded px-3 py-2 text-sm"></textarea>
                </div>
                <div class="mb-3">
                    <label class="text-xs">Kategori PPEPP</label>
                    <select name="ppepp_section" required class="w-full border rounded px-3 py-2 text-sm">
                        <option value="penetapan">Penetapan</option>
                        <option value="pelaksanaan">Pelaksanaan</option>
                        <option value="evaluasi">Evaluasi</option>
                        <option value="pengendalian">Pengendalian</option>
                        <option value="peningkatan">Peningkatan</option>
                    </select>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" @click="document.getElementById('ppepp-new-modal').classList.add('hidden')" class="px-3 py-1.5 border rounded">Batal</button>
                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit modals untuk setiap item PPEPP --}}
    @foreach($grouped as $section => $sectionItems)
        @foreach($sectionItems as $it)
        <div id="ppepp-edit-modal-{{ $it['id'] ?? $it->id }}" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div class="bg-white rounded-lg w-full max-w-md p-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-600">Edit Item PPEPP</h4>
                    <button @click="document.getElementById('ppepp-edit-modal-{{ $it['id'] ?? $it->id }}').classList.add('hidden')" class="text-slate-400">&times;</button>
                </div>
                <form action="{{ route('criteria.items.update', $it['id'] ?? $it->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-2">
                        <label class="text-xs">Nama Item</label>
                        <input name="name" value="{{ $it['name'] ?? $it->name }}" required class="w-full border rounded px-3 py-2 text-sm" />
                    </div>
                    <div class="mb-2">
                        <label class="text-xs">Deskripsi (opsional)</label>
                        <textarea name="description" class="w-full border rounded px-3 py-2 text-sm">{{ $it['description'] ?? $it->description ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="text-xs">Kategori PPEPP</label>
                        <select name="ppepp_section" required class="w-full border rounded px-3 py-2 text-sm">
                            <option value="penetapan" {{ ($it['ppepp_section'] ?? $it->ppepp_section) === 'penetapan' ? 'selected' : '' }}>Penetapan</option>
                            <option value="pelaksanaan" {{ ($it['ppepp_section'] ?? $it->ppepp_section) === 'pelaksanaan' ? 'selected' : '' }}>Pelaksanaan</option>
                            <option value="evaluasi" {{ ($it['ppepp_section'] ?? $it->ppepp_section) === 'evaluasi' ? 'selected' : '' }}>Evaluasi</option>
                            <option value="pengendalian" {{ ($it['ppepp_section'] ?? $it->ppepp_section) === 'pengendalian' ? 'selected' : '' }}>Pengendalian</option>
                            <option value="peningkatan" {{ ($it['ppepp_section'] ?? $it->ppepp_section) === 'peningkatan' ? 'selected' : '' }}>Peningkatan</option>
                        </select>
                    </div>
                    <div class="flex gap-2 justify-end">
                        <button type="button" @click="document.getElementById('ppepp-edit-modal-{{ $it['id'] ?? $it->id }}').classList.add('hidden')" class="px-3 py-1.5 border rounded">Batal</button>
                        <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white rounded">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
    @endforeach

</div>

<div x-data="{ activeTab: 'all' }" class="mb-4">
    <div class="flex items-center gap-2 bg-slate-100 p-1 rounded-xl w-fit">
        @foreach([['val'=>'all','label'=>'Semua'],['val'=>'input','label'=>'Input'],['val'=>'process','label'=>'Proses'],['val'=>'output','label'=>'Output'],['val'=>'outcome','label'=>'Outcome']] as $tab)
        <button @click="activeTab = '{{ $tab['val'] }}'"
            :class="activeTab === '{{ $tab['val'] }}' ? 'active {{ $cfg['text'] }}' : 'text-slate-500 hover:text-slate-700'"
            class="tab-btn px-3 py-1.5 text-xs font-500 rounded-lg">
            {{ $tab['label'] }}
        </button>
        @endforeach
    </div>

    {{-- ══ DOCUMENT TABLE ══ --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden mt-4">
        <div class="flex items-center justify-between px-5 py-3 border-b border-slate-100">
            <h2 class="font-heading font-600 text-sm text-slate-800">Daftar Dokumen Wajib</h2>
            <div class="flex items-center gap-2">
                {{-- Legend status --}}
                @foreach([['badge-uploaded','Terunggah'],['badge-draft','Draft'],['badge-revision','Perlu Revisi'],['badge-empty','Kosong']] as $badge)
                <span class="text-xs px-2 py-0.5 rounded-md {{ $badge[0] }}">{{ $badge[1] }}</span>
                @endforeach
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($items as $item)
            @php
                $badgeClass = match($item['status'] ?? $item->currentStatus()) {
                    'uploaded'       => 'badge-uploaded',
                    'draft'          => 'badge-draft',
                    'needs_revision' => 'badge-revision',
                    default          => 'badge-empty',
                };
                $statusLabel = match($item['status'] ?? $item->currentStatus()) {
                    'uploaded'       => 'Terunggah',
                    'draft'          => 'Draft',
                    'needs_revision' => 'Perlu Revisi',
                    default          => 'Kosong',
                };
                $catLabel = match($item['category'] ?? $item->category) {
                    'input'       => ['Input',   'bg-slate-100 text-slate-600'],
                    'process'     => ['Proses',  'bg-blue-50 text-blue-600'],
                    'output'      => ['Output',  'bg-green-50 text-green-600'],
                    'outcome'     => ['Outcome', 'bg-purple-50 text-purple-600'],
                    'penetapan'   => ['Penetapan', 'bg-slate-100 text-slate-600'],
                    'pelaksanaan' => ['Pelaksanaan', 'bg-blue-50 text-blue-600'],
                    'evaluasi'    => ['Evaluasi', 'bg-yellow-50 text-amber-700'],
                    'pengendalian'=> ['Pengendalian', 'bg-rose-50 text-rose-700'],
                    'peningkatan' => ['Peningkatan', 'bg-teal-50 text-teal-700'],
                    default       => ['—', 'bg-slate-100 text-slate-500'],
                };
            @endphp

            <div class="doc-row px-5 py-4">
                <div class="flex items-start gap-4">
                    {{-- Icon status --}}
                    <div class="mt-0.5 flex-shrink-0">
                        @if(($item['status'] ?? '') === 'uploaded')
                            <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center">
                                <i class="ti ti-file-check text-green-600"></i>
                            </div>
                        @elseif(($item['status'] ?? '') === 'needs_revision')
                            <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                                <i class="ti ti-file-alert text-amber-600"></i>
                            </div>
                        @elseif(($item['status'] ?? '') === 'draft')
                            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                                <i class="ti ti-file-text text-blue-600"></i>
                            </div>
                        @else
                            <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center">
                                <i class="ti ti-file-off text-slate-400"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Info dokumen --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap mb-0.5">
                            <span class="font-500 text-sm text-slate-800">{{ $item['name'] ?? $item->name }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-md {{ $catLabel[1] }}">{{ $catLabel[0] }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-md {{ $badgeClass }}">{{ $statusLabel }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mb-1">{{ $item['desc'] ?? $item->description }}</p>
                        @if($item['file'] ?? null)
                            <div class="flex items-center gap-3 text-xs text-slate-400">
                                <span class="flex items-center gap-1"><i class="ti ti-paperclip"></i> {{ $item['file'] }}</span>
                                <span>{{ $item['size'] }}</span>
                                <span class="flex items-center gap-1"><i class="ti ti-user"></i> {{ $item['uploader'] }}</span>
                                <span class="flex items-center gap-1"><i class="ti ti-calendar"></i> {{ $item['date'] }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Aksi --}}
                    <div class="flex items-center gap-2 flex-shrink-0">
                        @if($item['file'] ?? null)
                            <a href="#" class="flex items-center gap-1 text-xs text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="ti ti-eye text-xs"></i> Lihat
                            </a>
                            <a href="#" class="flex items-center gap-1 text-xs text-slate-600 hover:text-slate-800 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="ti ti-download text-xs"></i> Unduh
                            </a>
                        @endif

                        {{-- Tombol upload / re-upload --}}
                        <button
                            @click="$dispatch('open-upload', { itemId: {{ $item['id'] ?? 0 }}, itemName: '{{ $item['name'] ?? $item->name }}' })"
                            class="flex items-center gap-1 text-xs text-white px-3 py-1.5 rounded-lg transition-colors"
                            style="background: {{ $cfg['color'] }}">
                            <i class="ti ti-upload text-xs"></i>
                            {{ ($item['file'] ?? null) ? 'Re-upload' : 'Upload' }}
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══ MODAL UPLOAD ══ --}}
<div x-data="uploadModal()" @open-upload.window="open($event.detail)" class="relative z-50">
    <div x-show="show" x-cloak class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.outside="show = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-2xl shadow-xl w-full max-w-md">

            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                <div>
                    <h3 class="font-heading font-600 text-slate-800">Upload Dokumen</h3>
                    <p class="text-xs text-slate-500 mt-0.5" x-text="itemName"></p>
                </div>
                <button @click="show = false" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-100 text-slate-400">
                    <i class="ti ti-x"></i>
                </button>
            </div>

            <form :action="'/documents/' + itemId + '/upload'" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                @csrf

                {{-- Drop zone --}}
                <div class="upload-zone rounded-xl p-8 text-center cursor-pointer"
                    @dragover.prevent="$el.classList.add('dragover')"
                    @dragleave="$el.classList.remove('dragover')"
                    @drop.prevent="handleDrop($event)"
                    @click="$refs.fileInput.click()">
                    <i class="ti ti-cloud-upload text-4xl text-slate-300 block mb-2"></i>
                    <p class="text-sm font-500 text-slate-600">Klik atau drag & drop file di sini</p>
                    <p class="text-xs text-slate-400 mt-1">PDF, DOCX, XLSX, JPG · Maks. 20 MB</p>
                    <input type="file" name="file" x-ref="fileInput" class="hidden"
                        accept=".pdf,.docx,.xlsx,.jpg,.jpeg"
                        @change="handleFile($event)">
                </div>

                {{-- Preview file terpilih --}}
                <div x-show="fileName" class="flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3">
                    <i class="ti ti-file text-blue-500 text-lg flex-shrink-0"></i>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-500 text-slate-800 truncate" x-text="fileName"></p>
                        <p class="text-xs text-slate-400" x-text="fileSize"></p>
                    </div>
                    <button type="button" @click="fileName = ''; fileSize = ''" class="text-slate-400 hover:text-red-500">
                        <i class="ti ti-x text-sm"></i>
                    </button>
                </div>

                {{-- Status --}}
                <div>
                    <label class="text-xs font-500 text-slate-600 mb-1.5 block">Status dokumen</label>
                    <select name="status" class="w-full border border-slate-200 rounded-xl py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-200">
                        <option value="uploaded">Terunggah</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="text-xs font-500 text-slate-600 mb-1.5 block">Catatan (opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Keterangan tambahan..."
                        class="w-full border border-slate-200 rounded-xl py-2 px-3 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-navy-200"></textarea>
                </div>

                <div class="flex gap-2 pt-1">
                    <button type="button" @click="show = false"
                        class="flex-1 border border-slate-200 text-slate-600 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 text-white py-2.5 rounded-xl text-sm font-500 transition-colors flex items-center justify-center gap-2"
                        style="background: {{ $cfg['color'] }}">
                        <i class="ti ti-upload text-sm"></i> Upload Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function uploadModal() {
    return {
        show: false,
        itemId: null,
        itemName: '',
        fileName: '',
        fileSize: '',
        open(detail) {
            this.itemId = detail.itemId;
            this.itemName = detail.itemName;
            this.show = true;
        },
        handleFile(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            this.fileSize = this.formatSize(file.size);
        },
        handleDrop(e) {
            this.$el.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (!file) return;
            this.fileName = file.name;
            this.fileSize = this.formatSize(file.size);
        },
        formatSize(bytes) {
            if (bytes >= 1048576) return (bytes/1048576).toFixed(1) + ' MB';
            return (bytes/1024).toFixed(0) + ' KB';
        }
    }
}

// Animasi progress bar
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.prog-bar').forEach(bar => {
        const target = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => { bar.style.width = target; }, 300);
    });
});
</script>
@endpush

@endsection