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
        Schema::create('pacientes', function (Blueprint $table) {
            $table->string('idPaciente',13)->primary();
            $table->unsignedBigInteger('idSexo');
            $table->string('nombrePaciente');
            $table->string('apellidoPaciente');
            $table->string('fechaNacimiento');
            $table->string('telefono');
            $table->string('direccion');
            $table->timestamps();
            $table->foreign('idSexo')->references('id')->on('sexos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
