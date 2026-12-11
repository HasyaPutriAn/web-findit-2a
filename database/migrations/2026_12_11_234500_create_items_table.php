<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang', 150);
            $table->string('kategori', 100)->index();
            $table->enum('jenis', ['lost', 'found'])->default('found')->index();
            $table->text('deskripsi');
            $table->string('warna', 100)->nullable();
            $table->string('merek', 100)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
