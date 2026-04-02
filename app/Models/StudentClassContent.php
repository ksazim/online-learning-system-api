<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentClassContent extends Model
{
    protected $fillable = [
        'user_id',
        'course_enrollment_id',
        'course_id',
        'course_curriculum_id',
        'course_class_id',
        'course_classes_content_id'
    ];

    public function studentTest()
    {
        return $this->hasOne(CourseTest::class);
    }
}
