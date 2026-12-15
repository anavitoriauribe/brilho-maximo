<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
   // Libera esses campos para serem salvos em massa via formulário/API
protected $fillable = ['nome', 'telefone', 'email', 'cpf'];

// Relacionamento: 1 cliente pode ter vários veículos
public function veiculos()
{
    return $this->hasMany(Veiculo::class);
}

// Relacionamento: 1 cliente pode ter vários agendamentos
public function agendamentos()
{
    return $this->hasMany(Agendamento::class);
}
}
