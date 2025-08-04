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
        Schema::create('medicamento__recomendados', function (Blueprint $table) {
            $table->unsignedBigInteger('idEnfermedad');
            $table->unsignedBigInteger('idMedicamento');
            $table->timestamps();
            $table->primary(['idEnfermedad','idMedicamento']);
            $table->foreign('idEnfermedad')->references('id')->on('enfermedads');
            $table->foreign('idMedicamento')->references('id')->on('medicamentos');
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicamento__recomendados');
    }
};
