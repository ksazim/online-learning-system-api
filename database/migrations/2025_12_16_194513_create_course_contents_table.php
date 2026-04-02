<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_contents', function (Blueprint $table) {
            $table->id();
            $table->string('content_topic');
            $table->enum('content_type', ['video','file','test'])->default('video');
            $table->foreignId('course_curriculum_id')->constrained('course_curriculums')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('content_file_name')->nullable();
            $table->enum('free', ['yes','no'])->default('no');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_contents');
    }
};
