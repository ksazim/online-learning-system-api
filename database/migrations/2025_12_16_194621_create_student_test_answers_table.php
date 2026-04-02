<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_test_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_test_id')->constrained('student_tests')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('course_enrollment_id')->constrained('course_enrollments')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('q_no');
            $table->string('answer');
            $table->enum('assessment', ['right','wrong']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_test_answers');
    }
};
