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
        Schema::create('operador_sistema', function (Blueprint $table) {
            $table->id('id_oper_pk');
            $table->string('matricula_oper', 20)->unique();
            $table->string('email_oper', 50)->unique();
            $table->string('nome_oper', 100);
            $table->string('senha_oper', 50);
            $table->string('cpf_oper', 11)->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('operador_sistema');
    }
};
