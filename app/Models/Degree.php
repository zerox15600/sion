<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Degree extends Model
{
    protected $fillable = [
        'level',       // 11, 10, 9 como número (opcional)
        'description', // Descripción del grado
        'is_active',   // Si está activo o no
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'level' => 'integer',
    ];

    // Relación: Un Degree tiene muchos Groups
    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }

    // Scope: Solo grados activos
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // Helper: Obtener total de estudiantes en este grado
    public function getTotalStudentsAttribute(): int
    {
        return $this->groups()
            ->withCount('employees')
            ->get()
            ->sum('employees_count');
    }
}