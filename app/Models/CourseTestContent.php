<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseTestContent extends Model
{
    protected $fillable = [
        'course_test_id',
        'question',
        'correct_answer',
        'question_type',
        'options',
        'correct_answer_option',
        'score'
    ];

    public function testContents()
    {
        return $this->hasMany(CourseTestContent::class);
    }
}
