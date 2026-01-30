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
        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id('status_id');
            $table->foreignId('order_id')->constrained('orders', 'order_id')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            $table->string('status', 20); // Pending, Confirmed, Fulfilled, Rejected
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_statuses');
    }
};
