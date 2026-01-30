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
        Schema::create('inventory_records', function (Blueprint $table) {
            $table->id('inventory_id');
            $table->foreignId('batch_id')->constrained('fruit_batches', 'batch_id')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            $table->decimal('quantity_available', 10, 2);
            $table->enum('source', ['batch', 'listing'])->default('batch');
            $table->timestamp('last_updated')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_records');
    }
};
