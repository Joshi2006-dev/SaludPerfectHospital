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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->string('idPaciente');
            $table->string('idDoctor');
            $table->unsignedBigInteger('idEstado');
            $table->string('motivo');
            $table->string('fechaCita');
            $table->string('horaInicio');
            $table->string('horaFin');
            $table->timestamps();
            $table->foreign('idPaciente')->references('idPaciente')->on('pacientes');
            $table->foreign('idDoctor')->references('idDoctor')->on('doctors');
            $table->foreign('idEstado')->references('idEstado')->on('estado__citas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
