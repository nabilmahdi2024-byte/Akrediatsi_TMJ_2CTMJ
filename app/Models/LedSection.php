<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LedSection extends Model
{
    protected $fillable = [
        'criterion_number',
        'title',
        'content',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
    ];

    protected $casts = [
        'criterion_number' => 'integer',
        'file_size' => 'integer',
    ];
}
