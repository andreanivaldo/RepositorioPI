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
        Schema::create('docentes_projeto', function (Blueprint $table) {
            $table->id('id_doc_pi_pk');
            $table->unsignedBigInteger('id_doc_fk');
            $table->unsignedBigInteger('id_pi_fk');
            $table->timestamps();

            $table->foreign('id_doc_fk')->references('id_doc_pk')->on('docentes_envolvidos')->onDelete('cascade');
            $table->foreign('id_pi_fk')->references('id_pi_pk')->on('projeto_integrador')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('docentes_projeto');
    }
};
