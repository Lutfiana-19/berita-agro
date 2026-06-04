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
        Schema::create('artikels', function (Blueprint $table) {
            $table->id();
            $table->string('title');       // Mengganti 'judul' menjadi 'title'
            $table->string('slug');        // Menambahkan kolom 'slug' untuk URL detail
            $table->text('body');          // Mengganti 'isi' menjadi 'body'
            $table->string('gambar')->nullable();
            $table->string('kategori')->nullable(); // Dibuat nullable dulu agar tidak eror saat form CRUD kosong
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikels');
    }
};