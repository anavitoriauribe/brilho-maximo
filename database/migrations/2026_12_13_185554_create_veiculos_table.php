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
    Schema::create('veiculos', function (Blueprint $table) {
        $table->id(); // ID do veículo
        // Chave estrangeira: liga ao cliente e apaga o veículo se o cliente for excluído
        $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
        $table->string('modelo'); // Ex: Civic, Onix
        $table->string('marca')->nullable(); // Ex: Honda, Chevrolet (opcional)
        $table->string('placa')->unique(); // Placa única (não permite duplicar)
        $table->string('cor')->nullable(); // Cor do carro (opcional)
        $table->integer('ano')->nullable();// Cria a coluna 'ano' do tipo número inteiro, permitindo que o campo fique vazio (opcional)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('veiculos');
    }
};
