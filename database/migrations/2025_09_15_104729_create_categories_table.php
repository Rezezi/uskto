<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel 'categories'.
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama kategori
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel 'categories' jika migrasi di-rollback.
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
};
