{{-- resources/views/auth/profile/show.blade.php --}}
@extends('layouts.app')
@section('title', 'O meu perfil')

@section('content')

<x-actions.page-actions
    title="Definições da conta"
    :breadcrumbs="[
        ['label' => 'Dashboard', 'url' => route('system.dashboard.index')],
        ['label' => 'Perfil'],
    ]"
/>

<div class="row">
    <div class="col-md-12">

        {{-- Tabs de navegação (pills estilo Sneat account settings) --}}
        <div class="nav-align-top mb-6">
            <ul class="nav nav-pills flex-column flex-md-row gap-md-0 gap-2 mb-6">
                <li class="nav-item">
                    <a class="nav-link {{ request()->fragment() === '' || !request()->fragment() ? 'active' : '' }}"
                       href="{{ route('profile.show') }}">
                        <i class="icon-base bx bx-user icon-sm me-2"></i>Conta
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->fragment() === 'security' ? 'active' : '' }}"
                       href="{{ route('profile.show') }}#security">
                        <i class="icon-base bx bx-lock-alt icon-sm me-2"></i>Segurança
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->fragment() === 'two-factor' ? 'active' : '' }}"
                       href="{{ route('profile.show') }}#two-factor">
                        <i class="icon-base bx bx-shield icon-sm me-2"></i>2FA
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->fragment() === 'delete' ? 'active' : '' }}"
                       href="{{ route('profile.show') }}#delete">
                        <i class="icon-base bx bx-trash icon-sm me-2"></i>Eliminar conta
                    </a>
                </li>
            </ul>
        </div>

        {{-- Formulário de perfil --}}
        @include('auth.profile.update-profile-form')

        {{-- Alterar password --}}
        <div id="security" class="mt-6">
            @include('auth.profile.update-password-form')
        </div>

        {{-- 2FA --}}
        @if(Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::twoFactorAuthentication()))
            <div id="two-factor" class="mt-6">
                @include('auth.profile.two-factor-form')
            </div>
        @endif

        {{-- Eliminar conta --}}
        <div id="delete" class="mt-6">
            @include('auth.profile.delete-account-form')
        </div>

    </div>
</div>

@endsection
