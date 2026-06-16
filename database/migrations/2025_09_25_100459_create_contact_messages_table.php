<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('consumer_id')->nullable();
            $table->unsignedBigInteger('farmer_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->text('message');
            $table->timestamps();

            $table->foreign('consumer_id')->references('id')->on('consumers')->nullOnDelete();
            $table->foreign('farmer_id')->references('id')->on('farmers')->nullOnDelete();
        });
    }

    public function down(): void {
        Schema::dropIfExists('contact_messages');
    }
};
