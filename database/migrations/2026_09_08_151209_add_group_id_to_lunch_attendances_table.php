<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lunch_attendances', function (Blueprint $table) {
            // ✅ Verificar si la columna ya existe
            if (!Schema::hasColumn('lunch_attendances', 'group_id')) {
                $table->foreignId('group_id')
                    ->after('grade_id')
                    ->nullable()
                    ->constrained('groups')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('lunch_attendances', function (Blueprint $table) {
            if (Schema::hasColumn('lunch_attendances', 'group_id')) {
                $table->dropForeign(['group_id']);
                $table->dropColumn('group_id');
            }
        });
    }
};