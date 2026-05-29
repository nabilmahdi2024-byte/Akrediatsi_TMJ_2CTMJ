<?php
// ═══════════════════════════════════════════════════════
// FILE: app/Http/Controllers/DashboardController.php
// ═══════════════════════════════════════════════════════
namespace App\Http\Controllers;
 
use App\Models\Criterion;
use App\Models\Document;
use App\Models\Notification;
use App\Models\ActivityLog;
 
class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua kriteria dengan relasi documentItems dan documents
        $criteria = Criterion::with(['documentItems.documents' => function($q) {
            $q->latest();
        }])->orderBy('order_number')->get();
 
        // Hitung statistik dokumen
        $allDocItems = \App\Models\DocumentItem::with('latestDocument')->get();
 
        $uploadedDocs  = $allDocItems->filter(fn($i) => $i->currentStatus() === 'uploaded')->count();
        $revisionDocs  = $allDocItems->filter(fn($i) => $i->currentStatus() === 'needs_revision')->count();
        $draftDocs     = $allDocItems->filter(fn($i) => $i->currentStatus() === 'draft')->count();
        $emptyDocs     = $allDocItems->filter(fn($i) => $i->currentStatus() === 'empty')->count();
        $totalDocs     = $allDocItems->count();
 
        // Hitung overall progress (hanya hitung 'uploaded' sebagai selesai)
        $overallProgress = $totalDocs > 0
            ? (int) round(($uploadedDocs / $totalDocs) * 100)
            : 0;
 
        // Notifikasi terbaru untuk user login
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->take(5)
            ->get();
 
        return view('dashboard.index', compact(
            'criteria',
            'uploadedDocs', 'revisionDocs', 'draftDocs', 'emptyDocs',
            'totalDocs', 'overallProgress', 'notifications'
        ));
    }
}