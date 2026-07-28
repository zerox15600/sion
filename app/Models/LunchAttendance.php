<?php
// app/Models/LunchAttendance.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LunchAttendance extends Model
{
    protected $fillable = [
        'employee_id',
        'grade_id',
        'date',
        'attended',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'attended' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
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
    public function scopeByGrade($query, $gradeId)
    {
        return $query->whereHas('employee', function($q) use ($gradeId) {
            $q->where('grade_id', $gradeId);
        });
    }
}