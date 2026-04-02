<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseClassContent extends Model
{
    protected $fillable = [
        'content_topic',
        'content_type',
        'course_id',
        'course_curriculum_id',
        'course_class_id',
        'content_file_name'
    ];

    public function contents()
    {
        return $this->belongsTo(CourseClass::class, 'course_class_id');
    }

    public function test()
    {
        return $this->hasOne(CourseTest::class);
    }

    public function tests()
    {
        return $this->hasMany(CourseTest::class, 'course_class_content_id');
    }
}
