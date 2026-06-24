<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lkps_entries', function (Blueprint $table) {
            $table->id();
            $table->string('section_slug');
            $table->string('section_title');
            $table->string('entry_title')->nullable();
            $table->json('data')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_type')->nullable();
            $table->integer('file_size')->nullable();
            $table->timestamps();

            $table->index('section_slug');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lkps_entries');
    }
};
