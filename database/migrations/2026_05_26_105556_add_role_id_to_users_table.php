<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // tambah role_id sebagai foreign key ke tabel roles
            $table->foreignId('role_id')
                  ->nullable()
                  ->after('remember_token')
                  ->constrained('roles')   // ← tulis eksplisit nama tabelnya
                  ->nullOnDelete();

            $table->string('prodi')->nullable()->after('role_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id', 'prodi']);
        });
    }
};