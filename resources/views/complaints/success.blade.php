@extends('layouts.app')

@section('title', 'Manifestação Registrada - Sistema de Ouvidoria')

@section('header-subtitle', 'Sua manifestação foi registrada com sucesso')

@section('content')
<div class="text-center">
    <div style="font-size: 72px; color: #28a745; margin-bottom: 20px;">✓</div>
    <h2 style="color: #28a745; margin-bottom: 20px;">Manifestação Registrada com Sucesso!</h2>
</div>

<div class="protocol-box">
    <p style="margin-bottom: 10px; font-size: 16px; color: #666;">Número do Protocolo:</p>
    <div class="protocol-number">{{ $complaint->protocol }}</div>
    <p style="margin-top: 10px; color: #666;">
        <strong>Guarde este número!</strong> Você precisará dele para acompanhar sua manifestação.
    </p>
</div>

<div class="alert alert-info">
    <strong>Próximos Passos:</strong>
    <ul style="margin-top: 10px; margin-left: 20px;">
        <li>Um e-mail de confirmação foi enviado para: <strong>{{ $complaint->email }}</strong></li>
        <li>Sua manifestação será analisada em até 10 dias úteis</li>
        <li>Você pode acompanhar o status usando o número do protocolo e seu e-mail</li>
        <li>Responderemos através do e-mail cadastrado</li>
    </ul>
</div>

<div style="background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;">
    <h3 style="margin-bottom: 15px; color: #555;">Resumo da Manifestação</h3>

    <p style="margin-bottom: 10px;">
        <strong>Tipo:</strong> {{ $complaint->getTypeLabel() }}
    </p>

    <p style="margin-bottom: 10px;">
        <strong>Assunto:</strong> {{ $complaint->subject }}
    </p>

    <p style="margin-bottom: 10px;">
        <strong>Status:</strong>
        <span class="status-badge status-{{ $complaint->status }}">
            {{ $complaint->getStatusLabel() }}
        </span>
    </p>

    <p style="margin-bottom: 10px;">
        <strong>Data de Registro:</strong> {{ $complaint->created_at->format('d/m/Y H:i') }}
    </p>
</div>

<div class="text-center" style="margin-top: 30px;">
    <a href="{{ route('complaints.track') }}" class="btn btn-primary">
        Acompanhar Protocolo
    </a>

    <a href="{{ route('complaints.create') }}" class="btn btn-secondary" style="margin-left: 10px;">
        Nova Manifestação
    </a>
</div>

<div class="info-box" style="margin-top: 30px;">
    <strong>Importante:</strong> Anote ou tire uma foto do número do protocolo. Você precisará dele junto com seu e-mail para consultar o andamento da sua manifestação.
</div>
@endsection

@push('scripts')
<script>
    // Auto-print option
    if (confirm('Deseja imprimir o comprovante do protocolo?')) {
        window.print();
    }
</script>
@endpush
