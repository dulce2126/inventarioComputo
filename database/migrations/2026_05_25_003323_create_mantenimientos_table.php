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
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->bigIncrements('id_mantenimiento');
            $table->unsignedBigInteger('id_equipo');
            $table->string('tipo_mantenimiento', 100);
            $table->text('descripcion_falla')->nullable();
            $table->text('acciones_realizadas');
            $table->date('fecha_mantenimiento');

            $table->foreign('id_equipo')
                ->references('id_equipo')
                ->on('equipos')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
