{{-- resources/views/auth/reset-password.blade.php --}}
@extends('layouts.auth')
@section('title', 'Nova password')

@section('content')
<div class="card px-sm-6 px-0">
    <div class="card-body">

        <div class="app-brand justify-content-center mb-6">
            <a href="{{ route('system.dashboard.index') }}" class="app-brand-link gap-2">
                <span class="app-brand-text demo text-heading fw-bold">{{ config('app.name') }}</span>
            </a>
        </div>

        <h4 class="mb-1">Nova password </h4>
        <p class="mb-6 text-muted">A sua nova password deve ser diferente das anteriores.</p>

        <form action="{{ route('password.update') }}" method="POST" class="mb-6">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}" />

            <div class="mb-4">
                <label class="form-label" for="reset-email">Email</label>
                <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="reset-email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    required
                />
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4 form-password-toggle">
                <label class="form-label" for="new-password">Nova password</label>
                <div class="input-group input-group-merge">
                    <input
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="new-password"
                        name="password"
                        placeholder="············"
                        autofocus required
                    />
                    <span class="input-group-text cursor-pointer">
                        <i class="icon-base bx bx-hide"></i>
                    </span>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-6 form-password-toggle">
                <label class="form-label" for="confirm-password">Confirmar password</label>
                <div class="input-group input-group-merge">
                    <input
                        type="password"
                        class="form-control"
                        id="confirm-password"
                        name="password_confirmation"
                        placeholder="············"
                        required
                    />
                    <span class="input-group-text cursor-pointer">
                        <i class="icon-base bx bx-hide"></i>
                    </span>
                </div>
            </div>

            <button class="btn btn-primary d-grid w-100" type="submit">
                Definir nova password
            </button>
        </form>

        <p class="text-center mb-0">
            <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center gap-1">
                <i class="icon-base bx bx-left-arrow-alt"></i> Voltar ao login
            </a>
        </p>

    </div>
</div>
@endsection
