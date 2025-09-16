<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel 'books'.
     */
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul buku
            $table->string('author'); // Penulis buku
            $table->text('description'); // Deskripsi buku
            $table->decimal('price', 10, 2); // Harga buku
            $table->integer('stock'); // Stok buku
            $table->unsignedBigInteger('category_id'); // Relasi ke kategori
            $table->string('image')->nullable(); // Foto buku (opsional)
            $table->timestamps();

            // Foreign key
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Hapus tabel 'books' jika migrasi di-rollback.
     */
    public function down()
    {
        Schema::dropIfExists('books');
    }
};
