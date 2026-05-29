<?php

namespace App\Http\Controllers;

use App\Models\Criterion;

class CriterionController extends Controller
{
    public function show($orderNumber)
    {
        $criterion = Criterion::where('order_number', $orderNumber)
            ->firstOrFail();

        $documentItems = $criterion->documentItems()
            ->with('latestDocument.uploader')
            ->orderBy('sort_order')
            ->get();

        return view('criteria.show', compact('criterion', 'documentItems'));
    }
}