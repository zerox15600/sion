<?php
// app/Models/Employee.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = ['name', 'grade_id'];

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function lunchAttendances(): HasMany
    {
        return $this->hasMany(LunchAttendance::class);
    }

    // Helper: Verificar si asistió al almuerzo hoy
    public function attendedLunchToday(): bool
    {
        return $this->lunchAttendances()
            ->whereDate('date', today())
            ->where('attended', true)
            ->exists();
    }

    // Helper: Obtener asistencia de una fecha específica
    public function lunchAttendanceOn($date)
    {
        return $this->lunchAttendances()
            ->whereDate('date', $date)
            ->first();
    }

    // Scope: Filtrar por grado
    public function scopeByGrade($query, $gradeId)
    {
        return $query->where('grade_id', $gradeId);
    }
}