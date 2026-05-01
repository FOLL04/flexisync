<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'departement_id', // Clé étrangère vers departments
        'role',          // Pour distinguer 'RH' de 'Employé'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relation vers le Département
    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    // Relation vers les demandes de congés
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    // Relation vers les plannings
    public function workSchedules(): HasMany
    {
        return $this->hasMany(WorkSchedule::class);
    }
}