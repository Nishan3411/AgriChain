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
        Schema::create('produce_tracking', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('farmer_id');
            $table->unsignedBigInteger('consumer_id')->nullable();

            // Tracking stages
            $table->string('status')->default('Harvested'); // e.g., Harvested, Packed, In Transit, Delivered
            $table->text('notes')->nullable();

            // Timestamps for tracking
            $table->timestamp('harvested_at')->nullable();
            $table->timestamp('packed_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('farmer_id')->references('id')->on('farmers')->onDelete('cascade');
            $table->foreign('consumer_id')->references('id')->on('consumers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produce_tracking');
    }
};
