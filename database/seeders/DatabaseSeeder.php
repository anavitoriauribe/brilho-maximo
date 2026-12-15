<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Servico;
use App\Models\Cliente;
use App\Models\Veiculo;
use App\Models\Agendamento;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Serviços (usando apenas nome, preco e descricao)
        $s1 = Servico::create([
            'nome' => 'Lavagem Técnica Detalhada',
            'preco' => 120.00,
            'descricao' => 'Lavagem externa com shampoo neutro, limpeza detalhada de rodas, caixas de roda, emblemas e aspiração interna completa.',
        ]);

        $s2 = Servico::create([
            'nome' => 'Polimento Comercial',
            'preco' => 450.00,
            'descricao' => 'Remoção de riscos superficiais, hologramas e oxidação da pintura, devolvendo o brilho intenso original do veículo.',
        ]);

        $s3 = Servico::create([
            'nome' => 'Vitrificação de Pintura (Ceramic Coating)',
            'preco' => 1200.00,
            'descricao' => 'Aplicação de proteção cerâmica de alta durabilidade contra raios UV, seiva de árvores e fezes de aves por até 3 anos.',
        ]);

        $s4 = Servico::create([
            'nome' => 'Higienização Interna Completa',
            'preco' => 280.00,
            'descricao' => 'Limpeza profunda e extração de sujeira em bancos de tecido ou hidratação de couro, teto, carpetes e dutos de ar-condicionado.',
        ]);

        // 2. Clientes
        $c1 = Cliente::create([
            'nome' => 'Carlos Eduardo Mendes',
            'telefone' => '(19) 99842-1104',
            'email' => 'carlos.mendes@email.com',
        ]);

        $c2 = Cliente::create([
            'nome' => 'Fernanda Oliveira Costa',
            'telefone' => '(19) 99123-7789',
            'email' => 'fernanda.costa@email.com',
        ]);

        $c3 = Cliente::create([
            'nome' => 'Roberto Almeida',
            'telefone' => '(19) 98765-4321',
            'email' => null,
        ]);

        // 3. Veículos (já com cor e ano)
        $v1 = Veiculo::create([
            'cliente_id' => $c1->id,
            'placa' => 'FGH4J21',
            'marca' => 'Honda',
            'modelo' => 'Civic Touring',
            'cor' => 'Preto',
            'ano' => 2022,
        ]);

        $v2 = Veiculo::create([
            'cliente_id' => $c1->id,
            'placa' => 'KLM9P02',
            'marca' => 'Jeep',
            'modelo' => 'Compass Limited',
            'cor' => 'Cinza Grafite',
            'ano' => 2023,
        ]);

        $v3 = Veiculo::create([
            'cliente_id' => $c2->id,
            'placa' => 'RTV2B88',
            'marca' => 'Volkswagen',
            'modelo' => 'Nivus Highline',
            'cor' => 'Branco',
            'ano' => 2024,
        ]);

        $v4 = Veiculo::create([
            'cliente_id' => $c3->id,
            'placa' => 'BRA3E19',
            'marca' => 'Toyota',
            'modelo' => 'Corolla XEi',
            'cor' => 'Prata',
            'ano' => 2021,
        ]);

        // 4. Agendamentos
        Agendamento::create([
            'cliente_id' => $c1->id,
            'veiculo_id' => $v1->id,
            'servico_id' => $s3->id,
            'data_hora' => now()->subDay()->setTime(9, 0),
            'status' => 'concluido',
            'observacoes' => 'Cliente pediu atenção especial no capô e nos faróis.',
        ]);

        Agendamento::create([
            'cliente_id' => $c2->id,
            'veiculo_id' => $v3->id,
            'servico_id' => $s4->id,
            'data_hora' => now()->setTime(14, 0),
            'status' => 'em_andamento',
            'observacoes' => 'Remover mancha de café no banco do passageiro.',
        ]);

        Agendamento::create([
            'cliente_id' => $c3->id,
            'veiculo_id' => $v4->id,
            'servico_id' => $s1->id,
            'data_hora' => now()->addDay()->setTime(10, 30),
            'status' => 'pendente',
            'observacoes' => null,
        ]);

        Agendamento::create([
            'cliente_id' => $c1->id,
            'veiculo_id' => $v2->id,
            'servico_id' => $s2->id,
            'data_hora' => now()->addDays(2)->setTime(15, 0),
            'status' => 'cancelado',
            'observacoes' => 'Cliente solicitou reagendamento para a próxima semana por motivo de viagem.',
        ]);
    }
}