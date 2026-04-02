<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseTest extends Model
{
    protected $fillable = [
        'course_id',
        'course_curriculum_id',
        'course_class_content_id',
        'test_title',
        'slug',
        'total_no',
        'passing_score',
        'test_time'
    ];

    public function testContents()
    {
        return $this->hasMany(CourseTestContent::class, 'course_test_id');
    }

    public function studentTest()
    {
        return $this->hasOne(
            StudentTest::class
        );
    }
}
