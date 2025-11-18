<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::table('songs', function (Blueprint $table) {
            // Creamos una nueva columna booleana (verdadero/falso)
            // Por defecto será 'falso' (no favorita)
            $table->boolean('is_favorite')->default(false)->after('url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('songs', function (Blueprint $table) {
            // Si revertimos la migración, eliminamos la columna
            $table->dropColumn('is_favorite');
        });
    }
};
