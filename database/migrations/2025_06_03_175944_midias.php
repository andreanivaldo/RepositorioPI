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
        Schema::create('midias', function (Blueprint $table) {
            $table->id('id_midia_pk');
            $table->binary('tipo_midia'); // Use BLOBs conforme necessário
            $table->unsignedBigInteger('id_pi_fk');
            $table->timestamps();

            $table->foreign('id_pi_fk')->references('id_pi_pk')->on('projeto_integrador')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('midias');
    }
};
