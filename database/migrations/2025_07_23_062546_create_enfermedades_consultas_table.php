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
        Schema::create('enfermedades_consultas', function (Blueprint $table) {
            $table->unsignedBigInteger('idConsulta');
            $table->unsignedBigInteger('idEnfermedad');
            $table->timestamps();
            $table->foreign('idEnfermedad')->references('id')->on('enfermedads');
            $table->foreign('idConsulta')->references('id')->on('consultas');
            $table->primary(['idConsulta','idEnfermedad']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enfermedades_consultas');
    }
};
