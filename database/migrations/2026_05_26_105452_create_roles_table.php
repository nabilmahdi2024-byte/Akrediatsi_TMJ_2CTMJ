<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('roles', function (Blueprint $table) {
        $table->id();
        // nama role untuk logika program, misal: 'coordinator'
        $table->string('name')->unique();
        // nama yang ditampilkan ke user, misal: 'Koordinator Prodi'
        $table->string('display_name');
        // menyimpan daftar izin sebagai JSON, fleksibel untuk dikembangkan
        $table->json('permissions')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
