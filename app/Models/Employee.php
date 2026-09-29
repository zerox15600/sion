<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'degree_id',  // FK a degrees (11, 10, 9...)
        'group_id',   // FK a groups (11-1, 11-2...)
    ];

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

    // Relación con asistencias
    public function lunchAttendances(): HasMany
    {
        return $this->hasMany(LunchAttendance::class);
    }

    // Relación con servicio social
    public function socialServices(): HasMany
    {
        return $this->hasMany(SocialService::class);
    }

    // Helper: Verificar si asistió hoy
    public function attendedLunchToday(): bool
    {
        return $this->lunchAttendances()
            ->whereDate('date', today())
            ->where('attended', true)
            ->exists();
    }

    // Scope: Filtrar por grado
    public function scopeByDegree($query, $degreeId)
    {
        return $query->where('degree_id', $degreeId);
    }

    // Scope: Filtrar por grupo
    public function scopeByGroup($query, $groupId)
    {
        return $query->where('group_id', $groupId);
    }
}