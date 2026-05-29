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
    Schema::create('criteria', function (Blueprint $table) {
        $table->id();
        // urutan tampil: 1 sampai 6, tidak boleh sama
        $table->unsignedTinyInteger('order_number')->unique();
        $table->string('name');         // "Budaya Mutu"
        $table->text('description')->nullable();
        // warna unik per kriteria untuk UI (misal: #639922)
        $table->string('color_hex', 10)->nullable();
        // nama icon Tabler (misal: ti-medal)
        $table->string('icon', 50)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
