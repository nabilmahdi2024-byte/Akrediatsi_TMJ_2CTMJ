<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // kolom yang boleh diisi massal lewat ::create() atau ->fill()
    protected $fillable = ['name', 'display_name', 'permissions'];

    // casting otomatis: kolom 'permissions' dibaca sebagai array PHP
    protected $casts = [
        'permissions' => 'array',
    ];

    // Relasi: satu Role punya banyak User
    public function users()
    {
        return $this->hasMany(User::class);
    }
}