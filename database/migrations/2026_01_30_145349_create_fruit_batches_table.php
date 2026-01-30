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
        Schema::create('fruit_batches', function (Blueprint $table) {
            $table->id('batch_id');
            $table->foreignId('farm_id')->constrained('farms', 'farm_id')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            $table->foreignId('fruit_type_id')->constrained('fruit_types', 'fruit_type_id')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            $table->string('batch_code', 50)->unique()->nullable();
            $table->date('harvest_date');
            $table->decimal('quantity_kg', 10, 2);
            $table->enum('status', ['harvested', 'graded', 'listed', 'sold_out'])->default('harvested');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fruit_batches');
    }
};
