<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'designation',
        'photo',
        'about'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
