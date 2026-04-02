<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseContent extends Model
{
    protected $fillable = [
        'content_topic',
        'course_content_id',
        'content_type',
        'course_curriculum_id',
        'content_file_name',
        'free'
    ];

    public function curriculum()
    {
        return $this->belongsTo(CourseCurriculum::class, 'course_curriculum_id');
    }

    // public function studentContents()
    // {
    //     return $this->hasMany(StudentContent::class);
    // }

    public function studentContents()
    {
        return $this->hasMany(
            StudentContent::class,
            'course_content_id', // FK in student_contents
            'id'                 // PK in course_contents
        );
    }
}
