<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ppdbs', function (Blueprint $table) {
            $table->id();
            $table->string('title');          // Judul PPDB
            $table->string('image')->nullable(); // Foto PPDB
            $table->string('schedule')->nullable(); // Jadwal PPDB
            $table->text('description')->nullable(); // Deskripsi
            $table->string('link')->nullable(); // Link PPDB (jika ada)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdbs');
    }
};
