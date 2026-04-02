<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'course_code',
        'course_description',
        'course_overview',
        'course_outcome',
        'prospective_students',
        'instructor_id',
        'duration',
        'lecture_no',
        'level',
        'mode',
        'language',
        'job_placement',
        'course_fee'
    ];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function curriculum()
    {
        return $this->hasMany(CourseCurriculum::class);
    }

    public function classes()
    {
        return $this->hasMany(CourseClass::class);
    }

    public function contents()
    {
        return $this->hasMany(CourseContent::class);
    }

    public function student()
    {
        return $this->hasOne(CourseEnrollment::class, 'course_id');
    }
}

