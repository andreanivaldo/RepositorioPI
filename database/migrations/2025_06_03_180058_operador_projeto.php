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
        Schema::create('operador_projeto', function (Blueprint $table) {
            $table->id('id_oper_proj_pk');
            $table->unsignedBigInteger('id_oper_fk');
            $table->unsignedBigInteger('id_pi_fk');
            $table->timestamps();

            $table->foreign('id_oper_fk')->references('id_oper_pk')->on('operador_sistema')->onDelete('cascade');
            $table->foreign('id_pi_fk')->references('id_pi_pk')->on('projeto_integrador')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('operador_projeto');
    }
};
