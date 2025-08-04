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
        Schema::create('consulta__medicamentos', function (Blueprint $table) {
            $table->unsignedBigInteger('idConsulta');
            $table->unsignedBigInteger('idMedicamento');
            $table->string('dosis');
            $table->integer('cantidad');
            $table->timestamps();
            $table->primary(['idConsulta','idMedicamento']);
            $table->foreign('idConsulta')->references('id')->on('consultas');
            $table->foreign('idMedicamento')->references('id')->on('medicamentos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consulta__medicamentos');
    }
};
