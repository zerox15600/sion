<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('degrees', function (Blueprint $table) {
            // Agregar 'name' si no existe
            if (!Schema::hasColumn('degrees', 'name')) {
                $table->string('name')->after('id');
            }
            
            // Agregar 'description' si no existe
            if (!Schema::hasColumn('degrees', 'description')) {
                $table->text('description')->nullable()->after('level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('degrees', function (Blueprint $table) {
            if (Schema::hasColumn('degrees', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('degrees', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};