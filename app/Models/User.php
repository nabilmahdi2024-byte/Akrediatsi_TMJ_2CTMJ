<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'prodi',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Relasi ke tabel roles ──────────────────────────
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // ── Relasi ke tabel notifications (custom) ─────────
    // Ini merujuk ke tabel notifications yang kita buat sendiri
    // BUKAN Laravel built-in notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // ── Helper: cek role ───────────────────────────────
    // Contoh pemakaian: $user->hasRole('coordinator')
    public function hasRole(string $role): bool
    {
        return $this->role?->name === $role;
    }

    // ── Helper: cek permission ─────────────────────────
    // Contoh pemakaian: $user->hasPermission('upload')
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->role?->permissions ?? []);
    }
}