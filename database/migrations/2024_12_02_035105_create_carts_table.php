<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartsTable extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel 'carts'.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relasi ke users
            $table->foreignId('book_id')->constrained()->onDelete('cascade'); // Relasi ke books
            $table->integer('quantity')->default(1); // Default 1 jika tidak ditentukan
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel 'carts' jika migrasi di-rollback.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('carts');
    }
}
