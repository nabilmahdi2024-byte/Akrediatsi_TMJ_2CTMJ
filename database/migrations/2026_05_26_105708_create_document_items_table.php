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
    Schema::create('document_items', function (Blueprint $table) {
        $table->id();
        // setiap item dokumen milik satu kriteria
        $table->foreignId('criterion_id')->constrained()->cascadeOnDelete();
        $table->string('name');          // "Laporan AMI"
        $table->text('description')->nullable();
        // kategori dokumen: Input, Proses, Output, Outcome
        $table->enum('category', ['input', 'process', 'output', 'outcome'])
              ->default('input');
        // apakah dokumen ini wajib ada?
        $table->boolean('is_required')->default(true);
        // urutan tampil dalam satu kriteria
        $table->unsignedTinyInteger('sort_order')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_items');
    }
};
