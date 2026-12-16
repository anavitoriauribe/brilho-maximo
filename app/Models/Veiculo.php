<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    use HasFactory;

    /**
     * Campos permitidos para atribuição em massa.
     */
    protected $fillable = [
        'cliente_id',
        'modelo',
        'placa',
        'cor',
        'ano',
    ];

    /**
     * Relacionamento N:1 — Um veículo pertence a um cliente.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Relacionamento 1:N — Um veículo pode ter vários agendamentos.
     */
    public function agendamentos()
    {
        return $this->hasMany(Agendamento::class);
    }

    /**
     * Regra de domínio: verifica se o veículo realmente pertence ao cliente informado.
     */
    public static function pertenceAoCliente(int $veiculoId, int $clienteId): bool
    {
        return self::where('id', $veiculoId)
            ->where('cliente_id', $clienteId)
            ->exists();
    }
}