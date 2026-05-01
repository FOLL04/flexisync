<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    //leave request
    protected $fillable = 
    ['user',
     'start_date',
     'end_date',
     'reason',
     'status'];

     public function user()
     {
        return $this->belongsTo(User::class);
     }
}
