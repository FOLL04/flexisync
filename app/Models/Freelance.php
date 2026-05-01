<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Freelance extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'skills',
        'hourly_rate',
        'status',
        'contract_start',
        'contract_end',
        'notes'
    ];

    protected $casts = [
        'hourly_rate' => 'decimal:2',
        'contract_start' => 'date',
        'contract_end' => 'date',
    ];

    // Relation vers les plannings de travail
    public function workSchedules(): HasMany
    {
        return $this->hasMany(WorkSchedule::class);
    }

    // Scope pour les freelances actifs
    public function scopeActive($query)
    {
        return $query->where('status', 'available');
    }

    // Scope pour les freelances avec contrat en cours
    public function scopeUnderContract($query)
    {
        return $query->where('contract_start', '<=', now())
                    ->where('contract_end', '>=', now());
    }
}
