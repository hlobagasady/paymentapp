<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->nullable()->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->decimal('cost_price', 12, 2)->default(0)->comment('Harga modal/HPP');
            $table->string('category')->nullable()->comment('Makanan, Minuman, dll');
            $table->integer('stock')->default(0)->comment('Stok tersedia');
            $table->boolean('is_active')->default(true);
            $table->string('unit')->default('porsi')->comment('porsi, gelas, pcs, dll');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
