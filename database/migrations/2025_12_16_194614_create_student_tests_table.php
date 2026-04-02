<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_test_id')->constrained('course_tests')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->casecadeOnDelete()->casecadeOnUpdate()->nullable();
            $table->foreignId('course_enrollment_id')->constrained('course_enrollments')->casecadeOnDelete()->casecadeOnUpdate()->nullable();
            $table->string('test_score');
            $table->enum('test_result',['passed','failed']);
            $table->integer('correct_answer');
            $table->integer('wrong_answer');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_tests');
    }
};
