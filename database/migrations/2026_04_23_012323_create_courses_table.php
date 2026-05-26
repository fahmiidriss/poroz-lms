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
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description');
        $table->string('category');
        $table->string('instructor_name');
        $table->unsignedBigInteger('price');
        $table->unsignedBigInteger('original_price')->nullable();
        $table->string('thumbnail')->nullable();
        $table->string('preview_video')->nullable();
        $table->string('duration')->nullable();       // e.g. "42 jam"
        $table->string('level')->default('Semua Level');
        $table->string('badge')->nullable();          // "Best Seller", "Hot"
        $table->decimal('rating', 3, 1)->default(0);
        $table->unsignedInteger('students_count')->default(0);
        $table->boolean('is_published')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
