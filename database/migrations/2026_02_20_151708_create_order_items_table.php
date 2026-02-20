<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();

            // snapshot product info
            $table->string('product_name');
            $table->string('product_type_name')->nullable();
            $table->enum('custom_mode', ['none','optional','required'])->default('none');

            $table->unsignedInteger('qty')->default(1);
            $table->unsignedBigInteger('unit_price')->default(0); // base_price snapshot
            $table->unsignedBigInteger('line_total')->default(0); // unit_price*qty + custom_total

            $table->unsignedBigInteger('custom_total')->default(0); // total tambahan dari material

            $table->timestamps();

            $table->index(['order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};