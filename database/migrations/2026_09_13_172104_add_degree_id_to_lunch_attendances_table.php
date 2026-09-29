<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lunch_attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('lunch_attendances', 'degree_id')) {
                $table->foreignId('degree_id')
                    ->after('employee_id')
                    ->nullable()
                    ->constrained('degrees')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('lunch_attendances', function (Blueprint $table) {
            if (Schema::hasColumn('lunch_attendances', 'degree_id')) {
                $table->dropForeign(['degree_id']);
                $table->dropColumn('degree_id');
            }
        });
    }
};