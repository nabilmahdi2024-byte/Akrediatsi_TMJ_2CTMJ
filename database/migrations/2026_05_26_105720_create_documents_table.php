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
    Schema::create('documents', function (Blueprint $table) {
        $table->id();
        // merujuk ke item dokumen mana yang diisi
        $table->foreignId('document_item_id')->constrained()->cascadeOnDelete();
        // siapa yang mengupload
        $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
        $table->string('file_name');       // nama file asli
        $table->string('file_path');       // path di storage
        $table->bigInteger('file_size');   // ukuran dalam bytes
        $table->string('file_type', 10);   // pdf, docx, xlsx, jpg
        // status dokumen: 4 nilai sesuai PRD
        $table->enum('status', ['uploaded', 'needs_revision', 'draft', 'empty'])
              ->default('draft');
        // catatan dari assessor saat memberikan feedback
        $table->text('reviewer_notes')->nullable();
        // siapa yang mereview (assessor)
        $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamp('reviewed_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
