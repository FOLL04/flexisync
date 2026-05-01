<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employe extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'departement_id',
        'position',
        'salary',
        'hire_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'salary' => 'decimal:2',
        'hire_date' => 'date',
    ];

    // Relation vers le département
    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    // Relation vers les demandes de congés
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    // Relation vers les plannings de travail
    public function workSchedules(): HasMany
    {
        return $this->hasMany(WorkSchedule::class);
    }

    // Scope pour les employés actifs
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope pour les employés par département
    public function scopeInDepartement($query, $departementId)
    {
        return $query->where('departement_id', $departementId);
    }
}