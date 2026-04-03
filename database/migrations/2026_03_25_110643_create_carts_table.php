<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // relasi ke user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // relasi ke product
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            // jumlah barang
            $table->integer('jumlah')->default(1);

            $table->timestamps();

            // biar 1 produk tidak dobel di cart user
            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};