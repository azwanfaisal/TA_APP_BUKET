<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            $table->unsignedBigInteger('amount');
            $table->enum('method', ['cash','transfer','qris','other'])->default('cash');
            $table->dateTime('paid_at')->nullable();

            $table->string('reference')->nullable(); // no ref transfer
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['order_id','paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};