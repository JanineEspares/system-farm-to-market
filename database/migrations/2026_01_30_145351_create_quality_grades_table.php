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
        Schema::create('quality_grades', function (Blueprint $table) {
            $table->id('grade_id');
            $table->foreignId('batch_id')->constrained('fruit_batches', 'batch_id')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            $table->foreignId('grade_type_id')->constrained('quality_grade_types', 'grade_type_id')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            $table->decimal('confidence_score', 5, 2)->nullable();
            $table->enum('method', ['manual', 'ai'])->default('ai');
            $table->timestamp('graded_at')->useCurrent();
            
            // Prevent duplicate grading
            $table->unique(['batch_id', 'grade_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality_grades');
    }
};
