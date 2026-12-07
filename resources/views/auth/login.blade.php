{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.auth')

@section('title', 'Entrar')

@section('content')
<div class="px-0 card px-sm-6">
    <div class="card-body">

        {{-- Logo --}}
        <div class="mb-6 app-brand justify-content-center">
            <a href="{{ route('system.dashboard.index') }}" class="gap-2 app-brand-link">
                @if(config('site.logo'))
                    <img src="{{ asset(config('site.logo')) }}" alt="{{ config('app.name') }}" style="height:28px" />
                @endif
                <span class="app-brand-text demo text-heading fw-bold">{{ config('app.name') }}</span>
            </a>
        </div>

        <h4 class="mb-1">Bem-vindo! </h4>
        <p class="mb-6 text-muted">Inicie sessão na sua conta para continuar.</p>

        {{-- Erros de sessão --}}
        @if(session('status'))
            <x-ui.alert type="success" :message="session('status')" dismissible class="mb-4" />
        @endif
        @error('email')
            <x-ui.alert type="danger" :message="$message" class="mb-4" />
        @enderror

        <form id="formAuthentication" class="mb-6" action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="o-seu@email.com"
                    autofocus
                    required
                />
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4 form-password-toggle">
                <div class="mb-1 d-flex justify-content-between">
                    <label class="mb-0 form-label" for="password">Password</label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small">
                            Esqueceu a password?
                        </a>
                    @endif
                </div>
                <div class="input-group input-group-merge">
                    <input
                        type="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        name="password"
                        placeholder="············"
                        required
                    />
                    <span class="cursor-pointer input-group-text">
                        <i class="icon-base bx bx-hide"></i>
                    </span>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember"
                           {{ old('remember') ? 'checked' : '' }} />
                    <label class="form-check-label" for="remember">Lembrar-me</label>
                </div>
            </div>

            <button class="btn btn-primary d-grid w-100" type="submit">
                Entrar
            </button>
        </form>

        

    </div>
</div>
@endsection
