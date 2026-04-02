<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('awarded_to')->constrained('course_enrollments')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('batch_no');
            $table->date('date_of_award');
            $table->string('total_score');
            $table->enum('awarded', ['yes','no']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_certificates');
    }
};
