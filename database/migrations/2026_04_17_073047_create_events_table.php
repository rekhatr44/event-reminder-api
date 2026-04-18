<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');

            $table->string('title');
            $table->text('description')->nullable();

            $table->timestamp('start_time');
            $table->timestamp('end_time')->nullable();

            $table->string('status')->default('pending');

            $table->timestamps();

            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index('start_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};