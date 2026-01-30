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
        Schema::create('fruit_images', function (Blueprint $table) {
            $table->id('image_id');
            $table->foreignId('batch_id')->constrained('fruit_batches', 'batch_id')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            $table->string('image_path', 255);
            $table->enum('type', ['raw', 'processed'])->default('raw');
            $table->timestamp('uploaded_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fruit_images');
    }
};
