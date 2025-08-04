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
        Schema::create('doctors', function (Blueprint $table) {
            $table->string('idDoctor',13)->primary();
            $table->unsignedBigInteger('idSexo');
            $table->unsignedBigInteger('idEspecialidad');
            $table->string('nombreDoctor');
            $table->string('apellidoDoctor');
            $table->string('fechaNacimiento');
            $table->string('telefono'); 
            $table->string('direccion');
            $table->integer('estadoUso')->nullable();
            $table->timestamps();
            $table->foreign('idSexo')->references('id')->on('sexos');
            $table->foreign('idEspecialidad')->references('id')->on('especialidads');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
