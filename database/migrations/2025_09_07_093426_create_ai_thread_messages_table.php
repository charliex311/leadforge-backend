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
        Schema::create('ai_thread_messages', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('ai_thread_id');
            $table->string('message_id')->nullable();
            $table->longText('message');
            $table->enum('prompt_type', ['USER', 'AI', 'SYSTEM_OUTBOUND', 'SYSTEM_INBOUND'])->default('USER');
            $table->boolean('should_process_prompt')->default(false);
            $table->string('runner_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_thread_messages');
    }
};
