<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('course_code')->nullable();
            $table->text('course_description');
            $table->longText('course_overview')->nullable();
            $table->longText('course_outcome')->nullable();
            $table->longText('prospective_students')->nullable();
            $table->foreignId('instructor_id')->constrained('instructors')->nullable()->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('category_id')->constrained('categories')->nullable()->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('duration')->nullable(); // 8 Weeks, self paced 
            $table->string('lecture_no')->nullable();
            $table->string('level');
            $table->enum('mode', ['live-online','offline','recorded-video'])->default('live-online');
            $table->enum('language', ['bengali', 'english'])->default('bengali');
            $table->enum('job_placement', ['yes','no'])->default('no');
            $table->string('course_fee')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
