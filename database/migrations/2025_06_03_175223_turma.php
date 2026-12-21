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
        Schema::create('turma', function (Blueprint $table) {
            $table->id('id_turma_pk');
            $table->integer('codigo_turma')->unique();
            $table->unsignedBigInteger('id_curso_fk');
            $table->timestamps();

            $table->foreign('id_curso_fk')->references('id_curso_pk')->on('curso')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('turma');
    }
};
