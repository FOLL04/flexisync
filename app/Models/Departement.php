<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departement extends Model
{
    //model pour departement
    protected $fillable = ['name'];


    public function users()
    {
        return $this->hasMany(User::class);
    }
}
