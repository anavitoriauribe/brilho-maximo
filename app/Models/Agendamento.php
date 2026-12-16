<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    use HasFactory;

    /**
     * Campos permitidos para atribuição em massa (Mass Assignment).
     */
    protected $fillable = [
        'cliente_id',
        'veiculo_id',
        'servico_id',
        'data_hora',
        'status',
        'observacoes',
    ];

    /**
     * Converte automaticamente a coluna data_hora para instância Carbon (Data/Hora).
     */
    protected $casts = [
        'data_hora' => 'datetime',
    ];

    /**
     * Relacionamento N:1 — Um agendamento pertence a um cliente.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Relacionamento N:1 — Um agendamento pertence a um veículo.
     */
    public function veiculo()
    {
        return $this->belongsTo(Veiculo::class);
    }

    /**
     * Relacionamento N:1 — Um agendamento refere-se a um serviço.
     */
    public function servico()
    {
        return $this->belongsTo(Servico::class);
    }

    /**
     * Regra de domínio: verifica se o dia e horário estão livres para agendamento
     * (ignora agendamentos cancelados e desconsidera o próprio ID durante uma edição).
     */
    /**
     * Regra de domínio: verifica se o dia e horário estão livres para agendamento
     * (ignora agendamentos cancelados e desconsidera o próprio ID durante uma edição).
     */
    public static function horarioDisponivel(string $dataHora, ?int $ignorarId = null): bool
    {
        return ! self::where('data_hora', $dataHora)
            ->whereNotIn('status', ['cancelado', 'Cancelado'])
            ->when($ignorarId, fn ($q) => $q->where('id', '!=', $ignorarId))
            ->exists();
    }
}