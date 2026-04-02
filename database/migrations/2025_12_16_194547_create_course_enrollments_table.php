<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('batch_no')->nullable();
            $table->string('full_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('slot')->nullable();
            $table->enum('payment_status',['paid','partially-paid','no-payment'])->default('no-payment')->nullable();
            $table->float('payment')->nullable();
            $table->enum('status',['requested','active','hold','dismissed','passed','failed','expired'])->default('requested')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_enrollments');
    }
};
