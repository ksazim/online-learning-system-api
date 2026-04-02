<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseClass extends Model
{
    protected $fillable = [
        'class_topic',
        'course_id',
        'course_curriculum_id',
        'free'
    ];

    public function curriculum()
    {
        return $this->belongsTo(CourseCurriculum::class, 'course_curriculum_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function contents()
    {
        return $this->hasMany(CourseClassContent::class, 'course_class_id');
    }

    public function studentContents()
    {
        return $this->hasMany(
            StudentClass::class,
            'course_class_id', 
            'id'
        );
    }
}
