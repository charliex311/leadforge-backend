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
        Schema::create('ai_assistants', function (Blueprint $table) {
            $table->id();
            $table->uuid("uuid");
            $table->unsignedBigInteger('admin_id');
            $table->nullableMorphs('assistable');
            $table->longText('assistant_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('model');
            $table->json('tools')->nullable();
            $table->longText('instructions')->nullable();
            $table->double('top_p')->default(1.0);
            $table->double('temperature')->default(1.0);
            $table->string('response_format')->default('auto');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_assistants');
    }
};
