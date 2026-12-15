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
    Schema::create('clientes', function (Blueprint $table) {
        $table->id(); // Chave primária (ID único automático)
        $table->string('nome'); // Nome completo (obrigatório)
        $table->string('telefone'); // WhatsApp ou celular (obrigatório)
        $table->string('email')->nullable(); // E-mail (opcional)
        $table->string('cpf')->unique()->nullable(); // CPF único no banco (opcional)
        $table->timestamps(); // Cria 'created_at' e 'updated_at' automaticamente
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
