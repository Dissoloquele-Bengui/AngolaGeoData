{{-- resources/views/auth/verify-email.blade.php --}}
@extends('layouts.auth')
@section('title', 'Verificar email')

@section('content')
<div class="px-0 card px-sm-6">
    <div class="text-center card-body">

        <div class="mb-6 app-brand justify-content-center">
            <a href="{{ route('system.dashboard.index') }}" class="gap-2 app-brand-link">
                <span class="app-brand-text demo text-heading fw-bold">{{ config('app.name') }}</span>
            </a>
        </div>

        <div class="mx-auto mb-4 avatar avatar-xl bg-label-primary rounded-circle">
            <i class="icon-base bx bx-envelope bx-lg text-primary"></i>
        </div>

        <h4 class="mb-2">Verifique o seu email </h4>
        <p class="mb-4 text-muted">
            Enviámos um link de verificação para <strong>{{ auth()->user()->email }}</strong>.
            Por favor verifique a sua caixa de entrada.
        </p>

        @if(session('status') === 'verification-link-sent')
            <x-ui.alert type="success" message="Um novo link de verificação foi enviado para o seu email." class="mb-4" />
        @endif

        <div class="gap-3 d-flex flex-column">
            <form action="{{ route('verification.send') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary w-100">
                    <i class="icon-base bx bx-envelope me-2"></i>
                    Reenviar email de verificação
                </button>
            </form>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-secondary w-100">
                    <i class="icon-base bx bx-power-off me-2"></i>
                    Terminar sessão
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
