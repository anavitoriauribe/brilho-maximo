@extends('layouts.app')

{{-- Verifique se o seu layouts/app.blade.php usa @yield('conteudo') ou @yield('content') --}}
@section('conteudo')
<div style="max-width: 700px; margin: 32px auto; padding: 0 16px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0; color: #f8fafc;">Editar Agendamento #{{ $agendamento->id }}</h2>
        <a href="{{ route('agendamentos.index') }}" style="color: #94a3b8; text-decoration: none;">← Voltar</a>
    </div>

    {{-- Exibe alertas de erro caso alguma regra de validação bloqueie a atualização --}}
    @if ($errors->any())
        <div style="background-color: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #fca5a5; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px;">
            <strong>Não foi possível atualizar o agendamento:</strong>
            <ul style="margin: 8px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('agendamentos.update', $agendamento->id) }}" method="POST" style="background: #18181b; padding: 24px; border-radius: 12px; border: 1px solid #27272a;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 16px;">
            <label for="cliente_id" style="display: block; margin-bottom: 6px; color: #e4e4e7; font-weight: 600;">Cliente</label>
            <select name="cliente_id" id="cliente_id" required style="width: 100%; padding: 10px; border-radius: 8px; background: #09090b; color: #f8fafc; border: 1px solid #3f3f46;">
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ old('cliente_id', $agendamento->cliente_id) == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 16px;">
            <label for="veiculo_id" style="display: block; margin-bottom: 6px; color: #e4e4e7; font-weight: 600;">Veículo</label>
            <select name="veiculo_id" id="veiculo_id" required style="width: 100%; padding: 10px; border-radius: 8px; background: #09090b; color: #f8fafc; border: 1px solid #3f3f46;">
                @foreach ($veiculos as $veiculo)
                    <option value="{{ $veiculo->id }}" {{ old('veiculo_id', $agendamento->veiculo_id) == $veiculo->id ? 'selected' : '' }}>
                        {{ $veiculo->modelo }} ({{ $veiculo->placa }}) — Proprietário: {{ $veiculo->cliente->nome ?? 'N/A' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 16px;">
            <label for="servico_id" style="display: block; margin-bottom: 6px; color: #e4e4e7; font-weight: 600;">Serviço</label>
            <select name="servico_id" id="servico_id" required style="width: 100%; padding: 10px; border-radius: 8px; background: #09090b; color: #f8fafc; border: 1px solid #3f3f46;">
                @foreach ($servicos as $servico)
                    <option value="{{ $servico->id }}" {{ old('servico_id', $agendamento->servico_id) == $servico->id ? 'selected' : '' }}>
                        {{ $servico->nome }} — R$ {{ number_format($servico->preco, 2, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 16px;">
            <label for="data_hora" style="display: block; margin-bottom: 6px; color: #e4e4e7; font-weight: 600;">Data e Horário</label>
            <input type="datetime-local" name="data_hora" id="data_hora" value="{{ old('data_hora', \Carbon\Carbon::parse($agendamento->data_hora)->format('Y-m-d\TH:i')) }}" required style="width: 100%; padding: 10px; border-radius: 8px; background: #09090b; color: #f8fafc; border: 1px solid #3f3f46;">
        </div>

        <div style="margin-bottom: 16px;">
            <label for="status" style="display: block; margin-bottom: 6px; color: #e4e4e7; font-weight: 600;">Status</label>
            <select name="status" id="status" required style="width: 100%; padding: 10px; border-radius: 8px; background: #09090b; color: #f8fafc; border: 1px solid #3f3f46;">
                @foreach (['Pendente', 'Confirmado', 'Em Andamento', 'Concluído', 'Cancelado'] as $statusOption)
                    <option value="{{ $statusOption }}" {{ old('status', $agendamento->status) == $statusOption ? 'selected' : '' }}>
                        {{ $statusOption }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="observacoes" style="display: block; margin-bottom: 6px; color: #e4e4e7; font-weight: 600;">Observações (Opcional)</label>
            <textarea name="observacoes" id="observacoes" rows="3" style="width: 100%; padding: 10px; border-radius: 8px; background: #09090b; color: #f8fafc; border: 1px solid #3f3f46;">{{ old('observacoes', $agendamento->observacoes) }}</textarea>
        </div>

        <button type="submit" style="background: #facc15; color: #09090b; font-weight: 700; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; width: 100%;">
            Atualizar Agendamento
        </button>
    </form>
</div>
@endsection