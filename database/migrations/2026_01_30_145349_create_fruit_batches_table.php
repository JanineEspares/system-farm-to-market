<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fruit_batches', function (Blueprint $table) {
            $table->id('batch_id');
            $table->foreignId('farm_id')->constrained('farms', 'farm_id')->onDelete('cascade');
            $table->foreignId('fruit_type_id')->constrained('fruit_types', 'fruit_type_id');
            $table->string('batch_code', 50)->unique();
            $table->date('harvest_date');
            $table->decimal('quantity_kg', 10, 2);
            $table->decimal('price_per_kg', 10, 2);
            $table->enum('status', ['available', 'sold_out'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fruit_batches');
    }
};