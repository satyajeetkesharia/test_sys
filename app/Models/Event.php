<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'event_name',
        'event_date',
        'event_type',
        'survey_id'
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
        
    }

    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }


    
}