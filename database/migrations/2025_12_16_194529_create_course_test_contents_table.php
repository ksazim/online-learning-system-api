<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_test_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_test_id')->constrained('course_tests')->casecadeOnDelete()->casecadeOnUpdate();
            $table->text('question');
            $table->text('correct_answer');
            $table->enum('question_type',['multiple-choice','descriptive'])->default('multiple-choice');
            $table->json('options')->nullable();
            $table->string('correct_answer_option')->nullable();
            $table->float('score')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_test_contents');
    }
};
