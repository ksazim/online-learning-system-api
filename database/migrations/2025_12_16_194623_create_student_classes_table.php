<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('course_class_id')->constrained('course_classes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('course_curriculum_id')->constrained('course_curriculums')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('course_enrollment_id')->constrained('course_enrollments')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('status',['onprogress','completed','failed']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_classes');
    }
};
