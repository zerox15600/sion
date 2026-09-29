<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grade extends Model
{
    protected $fillable = ['grade', 'students_number'];

    // Un Grade tiene muchos Employees (mantener por compatibilidad)
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    // NUEVO: También puede tener Groups relacionados
    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }
}