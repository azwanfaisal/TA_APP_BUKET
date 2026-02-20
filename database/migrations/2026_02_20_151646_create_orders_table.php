<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('order_no')->unique(); // INV-20260220-0001
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();

            $table->enum('channel', ['offline','online'])->default('offline');
            $table->enum('status', ['draft','unpaid','paid','processing','ready','delivered','cancelled'])->default('draft');

            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('total')->default(0);

            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->enum('payment_status', ['unpaid','partial','paid'])->default('unpaid');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['status','payment_status','channel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};