<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            // ✅ Jadikan nullable agar admin bisa upload tanpa exam_attempt
            $table->foreignId('exam_attempt_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->foreignId('exam_attempt_id')->nullable(false)->change();
        });
    }
};