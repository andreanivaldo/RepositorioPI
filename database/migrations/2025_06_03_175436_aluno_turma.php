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
        Schema::create('aluno_turma', function (Blueprint $table) {
            $table->id('id_alu_turma_pk');
            $table->unsignedBigInteger('id_alu_fk');
            $table->unsignedBigInteger('id_turma_fk');
            $table->timestamps();

            $table->foreign('id_alu_fk')->references('id_alu_pk')->on('aluno')->onDelete('cascade');
            $table->foreign('id_turma_fk')->references('id_turma_pk')->on('turma')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('aluno_turma');
    }
};
