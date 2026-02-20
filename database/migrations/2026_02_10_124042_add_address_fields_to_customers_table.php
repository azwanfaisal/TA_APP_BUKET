<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->text('address')->nullable()->after('email');
            $table->string('postal_code', 10)->nullable()->after('address');
            $table->string('city', 100)->nullable()->after('postal_code');
            $table->string('province', 100)->nullable()->after('city');

            $table->index('postal_code');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['postal_code']);
            $table->dropColumn(['address', 'postal_code', 'city', 'province']);
        });
    }
};
