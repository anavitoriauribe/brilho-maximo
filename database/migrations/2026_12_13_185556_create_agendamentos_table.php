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
    Schema::create('agendamentos', function (Blueprint $table) {
        $table->id(); // ID do agendamento
        // Chaves estrangeiras ligando cliente, veículo e serviço ao agendamento
        $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
        $table->foreignId('veiculo_id')->constrained('veiculos')->onDelete('cascade');
        $table->foreignId('servico_id')->constrained('servicos')->onDelete('cascade');
        $table->dateTime('data_hora'); // Data e horário marcados
        $table->string('status')->default('pendente'); // pendente, em_andamento, concluido, cancelado
        $table->text('observacoes')->nullable(); // Anotações extras (opcional)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
