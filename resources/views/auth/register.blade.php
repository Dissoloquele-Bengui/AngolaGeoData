{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.auth')
@section('title', 'Criar conta')

@section('content')
<div class="px-0 card px-sm-6">
    <div class="card-body">

        <div class="mb-6 app-brand justify-content-center">
            <a href="{{ route('system.dashboard.index') }}" class="gap-2 app-brand-link">
                <span class="app-brand-text demo text-heading fw-bold">{{ config('app.name') }}</span>
            </a>
        </div>

        <h4 class="mb-1">Criar conta </h4>
        <p class="mb-6 text-muted">Preencha os dados para criar a sua conta.</p>

        <form id="formRegister" action="{{ route('register') }}" method="POST" class="mb-6">
            @csrf

            <div class="mb-4">
                <label class="form-label" for="name">Nome completo</label>
                <input
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    id="name" name="name"
                    value="{{ old('name') }}"
                    placeholder="O seu nome"
                    autofocus required
                />
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="reg-email">Email</label>
                <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="reg-email" name="email"
                    value="{{ old('email') }}"
                    placeholder="o-seu@email.com"
                    required
                />
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4 form-password-toggle">
                <label class="form-label" for="reg-password">Password</label>
                <div class="input-group input-group-merge">
                    <input
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="reg-password" name="password"
                        placeholder="············" required
                    />
                    <span class="cursor-pointer input-group-text">
                        <i class="icon-base bx bx-hide"></i>
                    </span>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-6 form-password-toggle">
                <label class="form-label" for="reg-password-confirm">Confirmar password</label>
                <div class="input-group input-group-merge">
                    <input
                        type="password"
                        class="form-control"
                        id="reg-password-confirm"
                        name="password_confirmation"
                        placeholder="············" required
                    />
                    <span class="cursor-pointer input-group-text">
                        <i class="icon-base bx bx-hide"></i>
                    </span>
                </div>
            </div>

            <button class="btn btn-primary d-grid w-100" type="submit">Criar conta</button>
        </form>

        <p class="mb-0 text-center">
            <span class="text-muted">Já tem conta?</span>
            <a href="{{ route('login') }}"> Entrar</a>
        </p>

    </div>
</div>
@endsection
