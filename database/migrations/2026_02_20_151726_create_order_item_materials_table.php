<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_item_materials', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->nullable()->constrained()->nullOnDelete();

            // snapshot material info
            $table->string('material_name');
            $table->string('material_category')->nullable();
            $table->string('unit', 30)->default('pcs');

            $table->unsignedInteger('qty')->default(0);
            $table->unsignedBigInteger('unit_extra_price')->default(0);
            $table->unsignedBigInteger('line_total')->default(0); // qty * unit_extra_price

            $table->timestamps();

            $table->index(['order_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_materials');
    }
};