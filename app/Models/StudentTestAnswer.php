<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTestAnswer extends Model
{
    protected $fillable = [
        'student_test_id',
        'user_id',
        'course_enrollment_id',
        'q_no',
        'answer',
        'assessment'
    ];
}
