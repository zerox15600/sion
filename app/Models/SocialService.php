<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialService extends Model
{
    protected $fillable = [
        'employee_id',
        'group_id',
        'activity_name',
        'description',
        'hours_completed',
        'hours_total',
        'start_date',
        'end_date',
        'status',
        'observations',
        'is_approved',
        'approved_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_approved' => 'boolean',
        'hours_completed' => 'integer',
        'hours_total' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Helper: Porcentaje de completado
    public function getProgressAttribute(): float
    {
        return $this->hours_total > 0 
            ? round(($this->hours_completed / $this->hours_total) * 100, 1) 
            : 0;
    }
}