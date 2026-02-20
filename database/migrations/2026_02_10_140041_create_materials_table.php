<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('sku')->nullable()->unique(); // optional
            $table->enum('category', ['flower','money','snack','wrap','addon','other'])->default('other');

            $table->string('unit', 30)->default('pcs'); // pcs, lembar, batang, box, dll
            $table->unsignedInteger('stock_qty')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(5);

            $table->unsignedBigInteger('cost_price')->nullable(); // opsional (modal)
            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['category', 'is_active', 'sort_order']);
            $table->index('stock_qty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
