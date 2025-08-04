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
        Schema::create('historial_pacientes', function (Blueprint $table) {
            $table->id();
            $table->string('idPaciente',13);
            $table->string('alergias',500)->nullable();
            $table->string('enfermedadesBase',500)->nullable();
            $table->timestamps();
            $table->foreign('idPaciente')->references('idPaciente')->on('pacientes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_pacientes');
    }
};
