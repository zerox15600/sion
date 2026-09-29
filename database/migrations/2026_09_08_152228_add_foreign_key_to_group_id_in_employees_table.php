<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // ✅ Primero, crear la columna si NO existe
            if (!Schema::hasColumn('employees', 'group_id')) {
                $table->unsignedBigInteger('group_id')->nullable()->after('grade_id');
            }
        });
        
        Schema::table('employees', function (Blueprint $table) {
            // ✅ Luego, agregar la foreign key si la columna existe
            if (Schema::hasColumn('employees', 'group_id')) {
                $table->foreign('group_id')
                    ->references('id')
                    ->on('groups')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'group_id')) {
                // Primero eliminar la FK
                try {
                    $table->dropForeign(['group_id']);
                } catch (\Exception $e) {
                    // Si no existe la FK, ignorar
                }
                $table->dropColumn('group_id');
            }
        });
    }
};