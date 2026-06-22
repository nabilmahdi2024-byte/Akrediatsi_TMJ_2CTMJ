<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criterion;
use App\Models\DocumentItem;

class PpeppController extends Controller
{
    // Tambah item PPEPP ke sebuah kriteria
    public function store(Request $request, $criterionOrder)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ppepp_section' => 'required|in:penetapan,pelaksanaan,evaluasi,pengendalian,peningkatan',
        ]);

        $criterion = Criterion::where('order_number', $criterionOrder)->firstOrFail();

        $maxOrder = DocumentItem::where('criterion_id', $criterion->id)->max('sort_order') ?? 0;

        DocumentItem::create([
            'criterion_id' => $criterion->id,
            'name' => $request->input('name'),
            'description' => $request->input('description') ?? '',
            'category' => 'input',
            'ppepp_section' => $request->input('ppepp_section'),
            'is_required' => false,
            'sort_order' => $maxOrder + 1,
        ]);

        return redirect()->route('criteria.show', $criterionOrder)->with('success', 'Item PPEPP berhasil ditambahkan.');
    }

    public function update(Request $request, DocumentItem $documentItem)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ppepp_section' => 'required|in:penetapan,pelaksanaan,evaluasi,pengendalian,peningkatan',
        ]);

        $documentItem->update($request->only(['name','description','ppepp_section','is_required','sort_order']));

        return back()->with('success', 'Item PPEPP berhasil diperbarui.');
    }

    public function destroy(DocumentItem $documentItem)
    {
        $documentItem->documents()->delete();
        $documentItem->delete();

        return back()->with('success', 'Item PPEPP berhasil dihapus.');
    }
}
