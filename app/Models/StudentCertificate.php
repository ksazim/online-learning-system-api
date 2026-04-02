<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCertificate extends Model
{
    protected $fillable = [
        'course_id',
        'awarded_to',
        'batch_no',
        'date_of_award',
        'total_score',
        'awarded'
    ];
}
