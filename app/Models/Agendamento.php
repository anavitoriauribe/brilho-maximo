<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agendamento extends Model
{
    protected $fillable = ['cliente_id', 'veiculo_id', 'servico_id', 'data_hora', 'status', 'observacoes'];

// Relacionamentos: cada agendamento pertence a 1 cliente, 1 veículo e 1 serviço
public function cliente()
{
    return $this->belongsTo(Cliente::class);
}

public function veiculo()
{
    return $this->belongsTo(Veiculo::class);
}

public function servico()
{
    return $this->belongsTo(Servico::class);
}
}
