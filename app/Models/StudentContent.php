<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentContent extends Model
{
    protected $casts = [
        'course_contents' => 'array',
    ];

    protected $fillable = [
        'course_id',
        'user_id',
        'course_content_id',
        'course_curriculum_id',
        'course_enrollment_id',
        'course_contents'
    ];

    public function curriculum()
    {
        return $this->belongsTo(CourseCurriculum::class, 'course_curriculum_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function content()
    {
        return $this->belongsTo(CourseContent::class, 'course_content_id');
    }
}
