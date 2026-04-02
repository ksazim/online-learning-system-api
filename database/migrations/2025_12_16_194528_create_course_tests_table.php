<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('course_curriculum_id')->constrained('course_curriculums')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('course_class_content_id')->constrained('course_class_contents')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('test_title');
            $table->string('slug');
            $table->string('total_no');
            $table->string('passing_score');
            $table->string('test_time');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_tests');
    }
};
