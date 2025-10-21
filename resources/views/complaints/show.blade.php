@extends('layouts.app')

@section('title', 'Detalhes do Protocolo - Sistema de Ouvidoria')

@section('header-subtitle', 'Acompanhamento da Manifestação')

@section('content')
<div class="protocol-box">
    <p style="margin-bottom: 10px; font-size: 16px; color: #666;">Protocolo:</p>
    <div class="protocol-number">{{ $complaint->protocol }}</div>
    <p style="margin-top: 10px;">
        <span class="status-badge status-{{ $complaint->status }}">
            {{ $complaint->getStatusLabel() }}
        </span>
    </p>
</div>

<div style="background: #f8f9fa; padding: 25px; border-radius: 5px; margin: 20px 0;">
    <h3 style="margin-bottom: 20px; color: #555; border-bottom: 2px solid #667eea; padding-bottom: 10px;">
        Informações da Manifestação
    </h3>

    <div style="display: grid; gap: 15px;">
        <div>
            <strong style="color: #666;">Tipo:</strong>
            <p style="margin: 5px 0;">{{ $complaint->getTypeLabel() }}</p>
        </div>

        <div>
            <strong style="color: #666;">Assunto:</strong>
            <p style="margin: 5px 0;">{{ $complaint->subject }}</p>
        </div>

        <div>
            <strong style="color: #666;">Descrição:</strong>
            <p style="margin: 5px 0; white-space: pre-wrap;">{{ $complaint->description }}</p>
        </div>

        <div>
            <strong style="color: #666;">Data de Registro:</strong>
            <p style="margin: 5px 0;">{{ $complaint->created_at->format('d/m/Y \à\s H:i') }}</p>
        </div>

        <div>
            <strong style="color: #666;">Nome do Solicitante:</strong>
            <p style="margin: 5px 0;">{{ $complaint->name }}</p>
        </div>

        <div>
            <strong style="color: #666;">E-mail:</strong>
            <p style="margin: 5px 0;">{{ $complaint->email }}</p>
        </div>

        @if($complaint->phone)
        <div>
            <strong style="color: #666;">Telefone:</strong>
            <p style="margin: 5px 0;">{{ $complaint->phone }}</p>
        </div>
        @endif
    </div>
</div>

@if($complaint->status === 'respondida' && $complaint->response)
<div style="background: #d1e7dd; padding: 25px; border-radius: 5px; border-left: 4px solid #28a745; margin: 20px 0;">
    <h3 style="margin-bottom: 15px; color: #0f5132;">
        Resposta da Ouvidoria
    </h3>

    <div style="background: white; padding: 15px; border-radius: 5px; margin-top: 10px;">
        <p style="white-space: pre-wrap; margin: 0;">{{ $complaint->response }}</p>
    </div>

    @if($complaint->responded_at)
    <p style="margin-top: 15px; font-size: 14px; color: #0f5132;">
        <strong>Respondido em:</strong> {{ $complaint->responded_at->format('d/m/Y \à\s H:i') }}
    </p>
    @endif
</div>
@else
<div class="alert alert-info">
    @if($complaint->status === 'pendente')
        <strong>Status:</strong> Sua manifestação está aguardando análise inicial. Em breve nossa equipe irá avaliar seu caso.
    @elseif($complaint->status === 'em_analise')
        <strong>Status:</strong> Sua manifestação está sendo analisada pela nossa equipe. Você receberá a resposta em breve no e-mail cadastrado.
    @elseif($complaint->status === 'arquivada')
        <strong>Status:</strong> Esta manifestação foi arquivada. Se tiver dúvidas, entre em contato através de uma nova manifestação.
    @endif
</div>
@endif

<div style="margin-top: 30px;">
    <h4 style="margin-bottom: 15px; color: #555;">Linha do Tempo</h4>

    <div style="position: relative; padding-left: 30px;">
        <div style="position: absolute; left: 9px; top: 0; bottom: 0; width: 2px; background: #e0e0e0;"></div>

        <div style="position: relative; margin-bottom: 20px;">
            <div style="position: absolute; left: -26px; width: 16px; height: 16px; background: #667eea; border-radius: 50%; border: 3px solid white;"></div>
            <div>
                <strong>Manifestação Registrada</strong>
                <p style="color: #666; margin: 5px 0;">{{ $complaint->created_at->format('d/m/Y \à\s H:i') }}</p>
            </div>
        </div>

        @if($complaint->status !== 'pendente')
        <div style="position: relative; margin-bottom: 20px;">
            <div style="position: absolute; left: -26px; width: 16px; height: 16px; background: #0d6efd; border-radius: 50%; border: 3px solid white;"></div>
            <div>
                <strong>Em Análise</strong>
                <p style="color: #666; margin: 5px 0;">Manifestação sendo avaliada</p>
            </div>
        </div>
        @endif

        @if($complaint->status === 'respondida' && $complaint->responded_at)
        <div style="position: relative; margin-bottom: 20px;">
            <div style="position: absolute; left: -26px; width: 16px; height: 16px; background: #28a745; border-radius: 50%; border: 3px solid white;"></div>
            <div>
                <strong>Respondida</strong>
                <p style="color: #666; margin: 5px 0;">{{ $complaint->responded_at->format('d/m/Y \à\s H:i') }}</p>
            </div>
        </div>
        @endif

        @if($complaint->status === 'arquivada')
        <div style="position: relative; margin-bottom: 20px;">
            <div style="position: absolute; left: -26px; width: 16px; height: 16px; background: #6c757d; border-radius: 50%; border: 3px solid white;"></div>
            <div>
                <strong>Arquivada</strong>
                <p style="color: #666; margin: 5px 0;">Manifestação finalizada</p>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="text-center" style="margin-top: 40px;">
    <a href="{{ route('complaints.track') }}" class="btn btn-secondary">
        Consultar Outro Protocolo
    </a>

    <a href="{{ route('complaints.create') }}" class="btn btn-primary" style="margin-left: 10px;">
        Nova Manifestação
    </a>
</div>

<div class="info-box" style="margin-top: 30px;">
    <strong>Importante:</strong> Se houver atualizações no status da sua manifestação, você será notificado por e-mail.
</div>
@endsection
