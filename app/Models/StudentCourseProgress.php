<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCourseProgress extends Model
{
    protected $fillable = [
        'course_id',
        'course_curriculum_id',
        'course_enrollment_id',
        'total_assessment_score'
    ];
}
