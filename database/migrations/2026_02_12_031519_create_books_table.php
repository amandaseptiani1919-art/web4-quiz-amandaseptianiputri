<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // Primary Key

            $table->unsignedBigInteger('user_id'); // FK ke users
            $table->string('title'); // Judul buku
            $table->string('author'); // Penulis
            $table->integer('year'); // Tahun terbit
            $table->integer('stock')->default(1); // Stok
            $table->text('description')->nullable(); // Deskripsi

            $table->timestamps();

            // Relasi foreign key
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
