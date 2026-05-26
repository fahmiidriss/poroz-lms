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
    Schema::create('exam_attempts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('exam_id')->constrained()->onDelete('cascade');
        $table->unsignedInteger('score');        // 0–100
        $table->unsignedInteger('correct_count');
        $table->unsignedInteger('total_questions');
        $table->boolean('is_passed')->default(false);
        $table->json('answers');                 // {question_id: answer_index}
        $table->timestamp('started_at');
        $table->timestamp('finished_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};
