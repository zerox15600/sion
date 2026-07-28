<?php
// database/migrations/XXXX_XX_XX_XXXXXX_create_lunch_attendances_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lunch_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees');
            $table->foreignId('grade_id')->constrained('grades');
            $table->date('date');  // Fecha del almuerzo
            $table->boolean('attended')->default(false);  // Asistió o no
            $table->text('notes')->nullable();  // Notas opcionales
            $table->timestamps();
            
            // Un empleado solo puede tener un registro por día
            $table->unique(['employee_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lunch_attendances');
    }
};