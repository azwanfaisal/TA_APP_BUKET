<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_materials', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();

            // aturan qty
            $table->unsignedInteger('min_qty')->default(0);
            $table->unsignedInteger('max_qty')->default(999);
            $table->unsignedInteger('default_qty')->default(0);

            // tambahan harga per 1 unit material untuk produk ini (opsional)
            $table->unsignedBigInteger('extra_price')->default(0);

            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['product_id', 'material_id']);
            $table->index(['product_id', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_materials');
    }
};