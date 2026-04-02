<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_course_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('course_curriculum_id')->constrained('course_curriculums')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('course_enrollment_id')->constrained('course_enrollments')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('total_assessment_score');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_course_progress');
    }
};
