<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseCurriculum extends Model
{
    protected $table = 'course_curriculum';
    protected $fillable = [
        'course_id',
        'chapter',
        'name',
        'lecture_no'
    ];

    public function contents()
    {
        return $this->hasMany(CourseContent::class);
    }

    public function classes()
    {
        return $this->hasMany(CourseClass::class);
    }

    public function tests()
    {
        return $this->hasMany(CourseTest::class);
    }
}
