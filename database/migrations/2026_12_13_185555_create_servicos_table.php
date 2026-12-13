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
    Schema::create('servicos', function (Blueprint $table) {
        $table->id(); // ID do serviço
        $table->string('nome'); // Ex: Lavagem Completa, Polimento
        $table->text('descricao')->nullable(); // Detalhes do serviço (opcional)
        $table->decimal('preco', 8, 2); // Valor em reais (ex: 150.00)
        $table->integer('duracao_minutos')->default(60); // Tempo estimado (padrão: 60 min)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicos');
    }
};
