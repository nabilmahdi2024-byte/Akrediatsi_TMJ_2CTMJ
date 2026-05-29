<?php

namespace App\Services;

use App\Models\Criterion;
use App\Models\DocumentItem;

class ProgressService
{
    /**
     * Ambil data progress semua kriteria sekaligus
     * Return: collection of criteria dengan pct, uploaded, draft, revision, empty
     */
    public function getAllCriteriaProgress()
    {
        // Ambil semua kriteria + document items + dokumen terbaru tiap item
        $criteria = Criterion::with(['documentItems.latestDocument'])
            ->orderBy('order_number')
            ->get();

        return $criteria->map(function ($criterion) {
            return $this->buildCriterionData($criterion);
        });
    }

    /**
     * Hitung progress satu kriteria berdasarkan object Criterion
     */
    public function buildCriterionData(Criterion $criterion)
    {
        $items = $criterion->documentItems;
        $total = $items->count();

        // Hitung jumlah tiap status
        $uploaded = $items->filter(fn($i) => $i->currentStatus() === 'uploaded')->count();
        $draft    = $items->filter(fn($i) => $i->currentStatus() === 'draft')->count();
        $revision = $items->filter(fn($i) => $i->currentStatus() === 'needs_revision')->count();
        $empty    = $items->filter(fn($i) => $i->currentStatus() === 'empty')->count();

        // Persentase: hanya 'uploaded' yang dihitung selesai
        $pct = $total > 0 ? (int) round(($uploaded / $total) * 100) : 0;

        // Mapping warna & icon per kriteria
        $config = $this->getCriterionConfig($criterion->order_number);

        return [
            'id'          => $criterion->order_number,
            'name'        => $criterion->name,
            'icon'        => $criterion->icon ?? $config['icon'],
            'color'       => $criterion->color_hex ?? $config['color'],
            'bg'          => $config['bg'],
            'text'        => $config['text'],
            'border'      => $config['border'],
            'pct'         => $pct,
            'uploaded'    => $uploaded,
            'draft'       => $draft,
            'revision'    => $revision,
            'empty'       => $empty,
            'total'       => $total,
        ];
    }

    /**
     * Hitung overall progress dari semua kriteria
     */
    public function getOverallProgress(): int
    {
        $allItems = DocumentItem::with('latestDocument')->get();
        $total    = $allItems->count();

        if ($total === 0) return 0;

        $uploaded = $allItems->filter(fn($i) => $i->currentStatus() === 'uploaded')->count();

        return (int) round(($uploaded / $total) * 100);
    }

    /**
     * Hitung ringkasan stat cards (uploaded, revision, draft, empty)
     */
    public function getDocumentStats(): array
    {
        $allItems = DocumentItem::with('latestDocument')->get();

        return [
            'uploaded'  => $allItems->filter(fn($i) => $i->currentStatus() === 'uploaded')->count(),
            'revision'  => $allItems->filter(fn($i) => $i->currentStatus() === 'needs_revision')->count(),
            'draft'     => $allItems->filter(fn($i) => $i->currentStatus() === 'draft')->count(),
            'empty'     => $allItems->filter(fn($i) => $i->currentStatus() === 'empty')->count(),
            'total'     => $allItems->count(),
        ];
    }

    /**
     * Config warna & icon per order_number kriteria
     */
    private function getCriterionConfig(int $order): array
    {
        $configs = [
            1 => ['icon'=>'ti-medal',             'color'=>'#639922','bg'=>'bg-green-50', 'text'=>'text-green-700', 'border'=>'border-green-100'],
            2 => ['icon'=>'ti-school',             'color'=>'#378ADD','bg'=>'bg-blue-50',  'text'=>'text-blue-700',  'border'=>'border-blue-100'],
            3 => ['icon'=>'ti-microscope',         'color'=>'#7F77DD','bg'=>'bg-purple-50','text'=>'text-purple-700','border'=>'border-purple-100'],
            4 => ['icon'=>'ti-building-community', 'color'=>'#BA7517','bg'=>'bg-amber-50', 'text'=>'text-amber-700', 'border'=>'border-amber-100'],
            5 => ['icon'=>'ti-shield-check',       'color'=>'#D85A30','bg'=>'bg-red-50',   'text'=>'text-red-700',   'border'=>'border-red-100'],
            6 => ['icon'=>'ti-star',               'color'=>'#1D9E75','bg'=>'bg-teal-50',  'text'=>'text-teal-700',  'border'=>'border-teal-100'],
        ];

        return $configs[$order] ?? $configs[1];
    }
}