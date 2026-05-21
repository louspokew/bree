<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseRequest extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'start_date',
        'payment_method',
        'status',
    ];

    public const PAYMENT_METHODS = ['Наличные', 'Перевод'];

    public const STATUSES = ['Новая', 'Идет обучение', 'Обучение завершено'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
