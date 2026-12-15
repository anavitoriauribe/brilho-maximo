<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
   protected $fillable = ['cliente_id', 'modelo', 'marca', 'placa', 'cor', 'ano'];

// Relacionamento: este veículo pertence a 1 cliente
public function cliente()
{
    return $this->belongsTo(Cliente::class);
}

}
