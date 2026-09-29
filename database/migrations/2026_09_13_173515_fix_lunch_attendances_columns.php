<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lunch_attendances', function (Blueprint $table) {
            // Asegurar que existan las columnas
            if (!Schema::hasColumn('lunch_attendances', 'employee_id')) {
                $table->foreignId('employee_id')->nullable()->constrained('employees');
            }
            if (!Schema::hasColumn('lunch_attendances', 'degree_id')) {
                $table->foreignId('degree_id')->nullable()->constrained('degrees');
            }
            if (!Schema::hasColumn('lunch_attendances', 'group_id')) {
                $table->foreignId('group_id')->nullable()->constrained('groups');
            }
        });
    }

    public function down(): void
    {
        // ...
    }
};