<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkSchedule extends Model
{
    //model pour workschedule
    protected $fillable = 
    ['user_id',
     'day_of_week', 
     'start_time',
     'end_time'
     ];

     public function user()
     {
        return $this->belongsTo(User::class);
     }
}
