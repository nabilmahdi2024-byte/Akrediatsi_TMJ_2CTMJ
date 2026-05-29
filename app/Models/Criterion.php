<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $fillable = [
        'order_number',
        'name',
        'description',
        'color_hex',
        'icon',
    ];

    // Relasi: satu Criterion punya banyak DocumentItem
    public function documentItems()
    {
        return $this->hasMany(DocumentItem::class);
    }

    // Accessor: hitung persentase dokumen yang sudah terupload
    public function getProgressPercentageAttribute(): int
    {
        $total = $this->documentItems()->count();

        if ($total === 0) {
            return 0;
        }

        // hitung item yang sudah ada dokumen berstatus 'uploaded'
        $uploaded = $this->documentItems()
            ->whereHas('documents', function ($q) {
                $q->where('status', 'uploaded');
            })->count();

        return (int) round(($uploaded / $total) * 100);
    }
}