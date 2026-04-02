<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentClass extends Model
{
    protected $fillable = [
        'course_id',
        'user_id',
        'course_class_id',
        'course_curriculum_id',
        'course_enrollment_id',
        'status'
    ];
}
