<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'course_request_id',
        'review',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courseRequest()
    {
        return $this->belongsTo(CourseRequest::class);
    }
}
