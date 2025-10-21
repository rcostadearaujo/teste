@extends('layouts.app')

@section('title', 'Acompanhar Protocolo - Sistema de Ouvidoria')

@section('header-subtitle', 'Consulte o andamento da sua manifestação')

@section('content')
<div class="info-box">
    <strong>Como consultar:</strong> Para acompanhar sua manifestação, informe o número do protocolo que você recebeu e o e-mail cadastrado.
</div>

<form method="POST" action="{{ route('complaints.search') }}">
    @csrf

    <div class="form-group">
        <label for="protocol" class="required">Número do Protocolo</label>
        <input type="text"
               id="protocol"
               name="protocol"
               class="form-control @error('protocol') is-invalid @enderror"
               value="{{ old('protocol') }}"
               placeholder="Ex: 20240101-ABC12345"
               style="font-family: 'Courier New', monospace; font-size: 18px;">
        @error('protocol')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="email" class="required">E-mail Cadastrado</label>
        <input type="email"
               id="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}"
               placeholder="seuemail@exemplo.com">
        @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        <small style="color: #666; display: block; margin-top: 5px;">
            Informe o mesmo e-mail usado no cadastro da manifestação
        </small>
    </div>

    <div class="form-group text-center">
        <button type="submit" class="btn btn-primary btn-block">
            Consultar Protocolo
        </button>
    </div>
</form>

<div style="margin-top: 40px; padding-top: 30px; border-top: 2px solid #e0e0e0;">
    <h3 style="margin-bottom: 20px; color: #555;">Status das Manifestações</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <div style="background: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107;">
            <div style="font-weight: bold; margin-bottom: 5px;">Pendente</div>
            <small>Aguardando análise inicial</small>
        </div>

        <div style="background: #cfe2ff; padding: 15px; border-radius: 5px; border-left: 4px solid #0d6efd;">
            <div style="font-weight: bold; margin-bottom: 5px;">Em Análise</div>
            <small>Sendo avaliada pela equipe</small>
        </div>

        <div style="background: #d1e7dd; padding: 15px; border-radius: 5px; border-left: 4px solid #28a745;">
            <div style="font-weight: bold; margin-bottom: 5px;">Respondida</div>
            <small>Resposta enviada por e-mail</small>
        </div>

        <div style="background: #e2e3e5; padding: 15px; border-radius: 5px; border-left: 4px solid #6c757d;">
            <div style="font-weight: bold; margin-bottom: 5px;">Arquivada</div>
            <small>Manifestação finalizada</small>
        </div>
    </div>
</div>

<div class="info-box" style="margin-top: 30px;">
    <strong>Prazo de Resposta:</strong> Sua manifestação será analisada e respondida em até 10 dias úteis. Você receberá a resposta no e-mail cadastrado.
</div>
@endsection
