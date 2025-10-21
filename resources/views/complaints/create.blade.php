@extends('layouts.app')

@section('title', 'Nova Manifestação - Sistema de Ouvidoria')

@section('header-subtitle', 'Registre sua manifestação')

@section('content')
<div class="info-box">
    <strong>Importante:</strong> Todos os campos marcados com asterisco (*) são obrigatórios. Sua manifestação será registrada e você receberá um número de protocolo para acompanhamento.
</div>

<form method="POST" action="{{ route('complaints.store') }}" id="complaintForm">
    @csrf

    <div class="form-group">
        <label for="name" class="required">Nome Completo</label>
        <input type="text"
               id="name"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}"
               placeholder="Digite seu nome completo">
        @error('name')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="email" class="required">E-mail</label>
        <input type="email"
               id="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}"
               placeholder="seuemail@exemplo.com">
        @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="phone">Telefone</label>
        <input type="tel"
               id="phone"
               name="phone"
               class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone') }}"
               placeholder="(00) 00000-0000">
        @error('phone')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="cpf">CPF</label>
        <input type="text"
               id="cpf"
               name="cpf"
               class="form-control @error('cpf') is-invalid @enderror"
               value="{{ old('cpf') }}"
               placeholder="000.000.000-00"
               maxlength="14">
        @error('cpf')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="type" class="required">Tipo de Manifestação</label>
        <select id="type"
                name="type"
                class="form-control @error('type') is-invalid @enderror">
            <option value="">Selecione...</option>
            <option value="reclamacao" {{ old('type') == 'reclamacao' ? 'selected' : '' }}>Reclamação</option>
            <option value="sugestao" {{ old('type') == 'sugestao' ? 'selected' : '' }}>Sugestão</option>
            <option value="elogio" {{ old('type') == 'elogio' ? 'selected' : '' }}>Elogio</option>
            <option value="denuncia" {{ old('type') == 'denuncia' ? 'selected' : '' }}>Denúncia</option>
        </select>
        @error('type')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="subject" class="required">Assunto</label>
        <input type="text"
               id="subject"
               name="subject"
               class="form-control @error('subject') is-invalid @enderror"
               value="{{ old('subject') }}"
               placeholder="Resumo da sua manifestação">
        @error('subject')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="description" class="required">Descrição Detalhada</label>
        <textarea id="description"
                  name="description"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Descreva sua manifestação de forma clara e detalhada (mínimo 20 caracteres)"
                  rows="6">{{ old('description') }}</textarea>
        @error('description')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="required">Verificação de Segurança</label>
        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
        @error('g-recaptcha-response')
            <span class="invalid-feedback" style="display: block;">{{ $message }}</span>
        @enderror
        @error('recaptcha')
            <span class="invalid-feedback" style="display: block;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group text-center">
        <button type="submit" class="btn btn-primary btn-block">
            Enviar Manifestação
        </button>
    </div>

    <div class="info-box" style="margin-top: 30px;">
        <strong>Privacidade:</strong> Seus dados pessoais serão utilizados apenas para processamento e resposta da sua manifestação, conforme a Lei Geral de Proteção de Dados (LGPD).
    </div>
</form>
@endsection

@push('scripts')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
    // CPF Mask
    document.getElementById('cpf').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length <= 11) {
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            e.target.value = value;
        }
    });

    // Phone Mask
    document.getElementById('phone').addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length <= 11) {
            if (value.length <= 10) {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{4})(\d)/, '$1-$2');
            } else {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{5})(\d)/, '$1-$2');
            }
            e.target.value = value;
        }
    });

    // Form validation
    document.getElementById('complaintForm').addEventListener('submit', function(e) {
        const recaptchaResponse = grecaptcha.getResponse();
        if (!recaptchaResponse) {
            e.preventDefault();
            alert('Por favor, complete a verificação reCAPTCHA.');
            return false;
        }
    });
</script>
@endpush
