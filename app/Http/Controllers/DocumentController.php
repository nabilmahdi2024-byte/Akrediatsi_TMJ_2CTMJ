<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentItem;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        // Redirect ke halaman all untuk menampilkan semua dokumen per kriteria
        return redirect()->route('documents.all');
    }

    public function allDocuments()
    {
        // Ambil semua kriteria dengan document items dan documents
        $criteria = \App\Models\Criterion::with([
            'documentItems.documents.uploader'
        ])->orderBy('order_number')->get();

        return view('documents.all', compact('criteria'));
    }

    public function upload(Request $request, DocumentItem $documentItem)
    {
        $request->validate([
            'file'   => 'required|file|mimes:pdf,docx,xlsx,jpg,jpeg|max:20480',
            'status' => 'required|in:uploaded,draft',
            'notes'  => 'nullable|string|max:500',
        ]);

        $file     = $request->file('file');
        $path     = $file->store('documents', 'local');
        $fileName = $file->getClientOriginalName();
        $fileSize = $file->getSize();
        $fileType = $file->getClientOriginalExtension();

        Document::create([
            'document_item_id' => $documentItem->id,
            'uploaded_by'      => auth()->id(),
            'file_name'        => $fileName,
            'file_path'        => $path,
            'file_size'        => $fileSize,
            'file_type'        => $fileType,
            'status'           => $request->status,
            'reviewer_notes'   => $request->notes,
        ]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'upload',
            'description' => "Upload dokumen: {$fileName} untuk {$documentItem->name}",
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success', "Dokumen '{$fileName}' berhasil diupload!");
    }

    public function download(Document $document)
    {
        if (!Storage::disk('local')->exists($document->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('local')->download($document->file_path, $document->file_name);
    }

    public function destroy(Document $document)
    {
        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }

    public function clearAll(Request $request)
    {
        if (!auth()->user()->hasRole('coordinator')) {
            abort(403, 'Akses ditolak.');
        }

        $deletedCount = 0;
        Document::chunkById(100, function ($documents) use (&$deletedCount) {
            foreach ($documents as $document) {
                if (Storage::disk('local')->exists($document->file_path)) {
                    Storage::disk('local')->delete($document->file_path);
                }
                $deletedCount++;
            }
        });

        Document::query()->delete();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'clear_all_documents',
            'description' => "Hapus semua dokumen ($deletedCount item)",
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success', "Semua dokumen berhasil dihapus. Total: {$deletedCount} file.");
    }

    public function clearAllItems(Request $request)
    {
        if (!auth()->user()->hasRole('coordinator')) {
            abort(403, 'Akses ditolak.');
        }

        $deletedFileCount = 0;
        Document::chunkById(100, function ($documents) use (&$deletedFileCount) {
            foreach ($documents as $document) {
                if (Storage::disk('local')->exists($document->file_path)) {
                    Storage::disk('local')->delete($document->file_path);
                }
                $deletedFileCount++;
            }
        });

        $itemCount = DocumentItem::count();
        DocumentItem::query()->delete();

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'clear_all_document_items',
            'description' => "Hapus semua daftar dokumen ({$itemCount} item, {$deletedFileCount} file)",
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return back()->with('success', "Semua daftar dokumen berhasil dihapus. Total: {$itemCount} item dan {$deletedFileCount} file.");
    }

    public function import(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|max:102400',
        ]);

        $count = 0;
        foreach ($request->file('files', []) as $file) {
            $file->store('documents/imports', 'local');
            $count++;
        }

        return back()->with('success', "{$count} file berhasil diimport!");
    }
}