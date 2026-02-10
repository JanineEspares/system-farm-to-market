<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fruit_batches', function (Blueprint $table) {
            // Check if column exists first
            if (!Schema::hasColumn('fruit_batches', 'price_per_kg')) {
                $table->decimal('price_per_kg', 10, 2)->after('quantity_kg');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fruit_batches', function (Blueprint $table) {
            if (Schema::hasColumn('fruit_batches', 'price_per_kg')) {
                $table->dropColumn('price_per_kg');
            }
        });
    }
};