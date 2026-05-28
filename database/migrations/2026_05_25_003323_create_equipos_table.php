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
        Schema::create('equipos', function (Blueprint $table) {
            $table->bigIncrements('id_equipo');
            $table->string('tipo_equipo', 100);
            $table->string('num_serie', 100)->unique();
            $table->string('marca', 100);
            $table->string('modelo', 100);
            $table->text('caracteristicas')->nullable();
            $table->string('estado', 50);
            $table->unsignedBigInteger('ubicacion_id');

            $table->foreign('ubicacion_id')
                ->references('id_ubicacion')
                ->on('ubicaciones')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
