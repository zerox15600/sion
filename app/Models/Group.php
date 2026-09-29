<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Group extends Model
{
    protected $fillable = [
        'degree_id',  // FK a degrees
        'name',       // "11-1", "11-2", etc.
        'code',       // Código único (opcional)
        'is_active',  // Si está activo o no
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relación: Un Group pertenece a un Degree
    public function degree(): BelongsTo
    {
        return $this->belongsTo(Degree::class);
    }

    // Relación: Un Group tiene muchos Employees
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    // Relación: Un Group tiene muchas Asistencias
    public function lunchAttendances(): HasMany
    {
        return $this->hasMany(LunchAttendance::class);
    }

    // Scope: Solo grupos activos
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Scope: Filtrar por degree_id
    public function scopeByDegree(Builder $query, int $degreeId): Builder
    {
        return $query->where('degree_id', $degreeId);
    }

    // Helper: Nombre completo (ej: "11-1")
    public function getFullNameAttribute(): string
    {
        return $this->degree ? "{$this->degree->name}-{$this->name}" : $this->name;
    }
}