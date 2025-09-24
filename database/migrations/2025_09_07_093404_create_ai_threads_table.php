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
        Schema::create('ai_threads', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('user_id');
            $table->string('assistant_id')->nullable();
            $table->text('name')->nullable();
            $table->string('thread_id')->nullable();
            $table->enum('thread_type', ['SYSTEM', 'USER', 'MIDDLEWARE'])->default('USER');
            $table->enum('mode', ['TRAINING', 'CONVERSATION'])->default('CONVERSATION');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_threads');
    }
};
