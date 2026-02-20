<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // Buket Bunga, Buket Uang, Snack, dll
            $table->string('slug')->unique();       // untuk URL/identitas (auto)
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0); // urutan tampil
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_types');
    }
};
