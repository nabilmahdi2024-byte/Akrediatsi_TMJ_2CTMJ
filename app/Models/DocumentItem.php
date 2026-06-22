<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentItem extends Model
{
    protected $fillable = [
        'criterion_id',
        'name',
        'description',
        'category',
        'ppepp_section',
        'is_required',
        'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    // Relasi: DocumentItem milik satu Criterion
    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }

    // Relasi: satu DocumentItem bisa punya banyak versi dokumen
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    // Ambil dokumen terbaru (yang aktif ditampilkan)
    public function latestDocument()
    {
        return $this->hasOne(Document::class)->latestOfMany();
    }

    // Helper: cek status dokumen item ini
    public function currentStatus(): string
    {
        $latest = $this->latestDocument;

        if (!$latest) return 'empty';

        return $latest->status;
    }
}