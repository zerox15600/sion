<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LunchAttendance extends Model
{
    protected $fillable = [
        'employee_id',
        'degree_id',  // NUEVO
        'group_id',   // NUEVO
        'date',
        'attended',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'attended' => 'boolean',
    ];

    // Relación con Employee
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // Relación con Degree
    public function degree(): BelongsTo
    {
        return $this->belongsTo(Degree::class);
    }

    // Relación con Group
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    // Scope: Filtrar por fecha
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    // Scope: Solo los que asistieron
    public function scopeAttended($query)
    {
        return $query->where('attended', true);
    }

    // Scope: Solo los que NO asistieron
    public function scopeAbsent($query)
    {
        return $query->where('attended', false);
    }

    // Scope: Por grado
    public function scopeByDegree($query, $degreeId)
    {
        return $query->where('degree_id', $degreeId);
    }

    // Scope: Por grupo
    public function scopeByGroup($query, $groupId)
    {
        return $query->where('group_id', $groupId);
    }
}