{{-- resources/views/auth/forgot-password.blade.php --}}
@extends('layouts.auth')
@section('title', 'Recuperar password')

@section('content')
<div class="card px-sm-6 px-0">
    <div class="card-body">

        <div class="app-brand justify-content-center mb-6">
            <a href="{{ route('system.dashboard.index') }}" class="app-brand-link gap-2">
                <span class="app-brand-text demo text-heading fw-bold">{{ config('app.name') }}</span>
            </a>
        </div>

        <h4 class="mb-1">Esqueceu a password? </h4>
        <p class="mb-6 text-muted">Introduza o seu email e enviaremos um link para redefinir a sua password.</p>

        @if(session('status'))
            <x-ui.alert type="success" :message="session('status')" class="mb-4" />
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="mb-6">
            @csrf

            <div class="mb-6">
                <label class="form-label" for="forgot-email">Email</label>
                <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="forgot-email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="o-seu@email.com"
                    autofocus required
                />
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button class="btn btn-primary d-grid w-100" type="submit">
                Enviar link de recuperação
            </button>
        </form>

        <p class="text-center mb-0">
            <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center gap-1">
                <i class="icon-base bx bx-left-arrow-alt"></i>
                Voltar ao login
            </a>
        </p>

    </div>
</div>
@endsection
