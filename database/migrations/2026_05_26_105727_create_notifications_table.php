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
    Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        // tipe notif: deadline, revision, upload, system
        $table->string('type', 30);
        $table->string('title');
        $table->text('message');
        // data tambahan dalam JSON, misal: link ke halaman terkait
        $table->json('data')->nullable();
        // null = belum dibaca, ada timestamp = sudah dibaca
        $table->timestamp('read_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
