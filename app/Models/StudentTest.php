<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTest extends Model
{
    protected $fillable = [
        'course_test_id',
        'user_id',
        'course_enrollment_id',
        'test_score',
        'test_result',
        'correct_answer',
        'wrong_answer'
    ];
}
