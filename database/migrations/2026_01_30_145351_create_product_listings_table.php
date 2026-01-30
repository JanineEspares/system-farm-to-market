<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_listings', function (Blueprint $table) {
            $table->id('product_id');
            $table->foreignId('batch_id')->unique()->constrained('fruit_batches', 'batch_id')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            $table->decimal('price_per_kg', 10, 2);
            $table->decimal('available_quantity', 10, 2);
            $table->enum('status', ['active', 'paused', 'sold_out'])->default('active');
            $table->timestamp('listed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_listings');
    }
};
