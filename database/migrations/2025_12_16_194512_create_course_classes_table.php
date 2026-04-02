<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_classes', function (Blueprint $table) {
            $table->id();
            $table->string('class_topic');
            $table->foreignId('course_id')->constrained('courses')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('course_curriculum_id')->constrained('course_curriculums')->casecadeOnDelete()->casecadeOnUpdate();
            $table->enum('free', ['yes','no'])->default('no');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_classes');
    }
};
