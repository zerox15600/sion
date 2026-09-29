<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'degree_id')) {
                $table->foreignId('degree_id')
                    ->after('name')
                    ->nullable()
                    ->constrained('degrees')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'degree_id')) {
                $table->dropForeign(['degree_id']);
                $table->dropColumn('degree_id');
            }
        });
    }
};