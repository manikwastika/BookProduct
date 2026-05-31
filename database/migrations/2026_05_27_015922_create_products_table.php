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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('nama_produk');
            $table->foreignId('author_id')->constrained(
                table: 'users',
                indexName: 'products_author_id'
            );
            $table->foreignId('category_id')->constrained(
                table: 'categories',
                indexName: 'products_category_id'
            );
            $table->string('deskripsi');
            $table->string('harga');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
