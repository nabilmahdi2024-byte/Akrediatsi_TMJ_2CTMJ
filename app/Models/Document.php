<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'document_item_id',
        'uploaded_by',
        'file_name',
        'file_path',
        'file_size',
        'file_type',
        'status',
        'reviewer_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'file_size'   => 'integer',
    ];

    // Relasi: Document milik satu DocumentItem
    public function documentItem()
    {
        return $this->belongsTo(DocumentItem::class);
    }

    // Relasi: siapa yang upload
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Relasi: siapa yang review
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Helper: ubah bytes ke format mudah dibaca (misal: "2.4 MB")
    public function fileSizeFormatted(): string
    {
        $bytes = $this->file_size;

        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 1) . ' KB';

        return $bytes . ' B';
    }

    // Helper: label status dalam Bahasa Indonesia
    public function statusLabel(): string
    {
        return match($this->status) {
            'uploaded'       => 'Terunggah',
            'needs_revision' => 'Perlu Revisi',
            'draft'          => 'Draft',
            'empty'          => 'Kosong',
            default          => 'Tidak diketahui',
        };
    }
}