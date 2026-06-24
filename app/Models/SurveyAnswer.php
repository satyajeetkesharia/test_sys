<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyAnswer extends Model
{
    protected $fillable = [
        'response_id',
        'question_id',
        'answer'
    ];

    public function question()
    {
        return $this->belongsTo(
            SurveyQuestion::class,
            'question_id'
        );
    }
}