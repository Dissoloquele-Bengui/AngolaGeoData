{{-- resources/views/layouts/partials/sidebar.blade.php --}}
{{--
    Sidebar do backoffice Sneat.
    Os itens de menu vêm de $menuGroups injectado via View Composer:
    App\Http\ViewComposers\MenuComposer

    Cada grupo em $menuGroups:
    [
        'title'  => 'Gestão',
        'items'  => [
            [
                'label'    => 'Utilizadores',
                'icon'     => 'bx bx-user',
                'route'    => 'users.index',
                'active'   => 'users.*',
                'children' => [],   // opcional, para sub-menus
            ]
        ]
    ]
--}}
@php
    $menuGroups = menusByRole();

@endphp
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    {{-- Logo --}}
    <div class="app-brand demo">
        <a href="{{ route('system.dashboard.index') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <span class="text-primary">
                    {{-- Logo SVG do Sneat — substituir pelo logo do projecto --}}
                    <svg width="25" viewBox="0 0 25 42" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <path d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z" id="path-1"></path>
                        </defs>
                        <g stroke="none" fill="none" fill-rule="evenodd">
                            <use fill="currentColor" xlink:href="#path-1"></use>
                        </g>
                    </svg>
                </span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">
                {{ config('app.name') }}
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="align-middle icon-base bx bx-chevron-left bx-sm"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    {{-- Itens de menu --}}
    <ul class="py-1 menu-inner">

        {{-- Dashboard --}}
        <li class="menu-item {{ request()->routeIs('system.dashboard.index') ? 'active' : '' }}">
            <a href="{{ route('system.dashboard.index') }}" class="menu-link">
                <i class="menu-icon icon-base bx bx-home-smile"></i>
                <div>Dashboard</div>
            </a>
        </li>

        {{-- Grupos dinâmicos via View Composer --}}
        @isset($menuGroups)
            @foreach($menuGroups as $module)

                {{-- Cabeçalho de módulo --}}
                <li class="menu-header small text-uppercase">
                    <span class="menu-header-text">
                        @if($module['icon'] ?? null)
                            <i class="bx bx-{{ $module['icon'] }} me-1"></i>
                        @endif
                        {{ $module['label'] }}
                    </span>
                </li>

                @foreach($module['groups'] as $group)
                    @php
                        $groupActive = collect($group['items'])
                            ->contains(fn($i) => request()->routeIs($i['active'] ?? ''));
                    @endphp

                    {{-- Grupo com sub-menu --}}
                    <li class="menu-item {{ $groupActive ? 'active open' : '' }} ">
                        <a href="javascript:void(0)" class="menu-link menu-toggle">
                            @if($group['icon'] ?? null)
                                <i class="menu-icon icon-base {{ $module['icon'] }}"></i>
                            @endif
                            <div>{{ $group['label'] }}</div>
                        </a>

                        <ul class="menu-sub">
                            @foreach($group['items'] as $item)

                                @php
                                    $routeName  = $item['route'] ?? null;
                                    $routeValid = $routeName && Route::has($routeName);
                                    $isActive   = $routeName && request()->routeIs($item['active'] ?? $routeName . '.*');
                                @endphp
                                <li class="menu-item {{ $isActive ? 'active' : '' }}">
                                    <a href="{{ $routeValid ? route($routeName) : '#' }}" class="menu-link">
                                        @if($item['icon'] ?? null)
                                            <i class="menu-icon icon-base {{ $item['icon'] }}"></i>
                                        @endif
                                        <div>{{ $item['label'] }}</div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                @endforeach

            @endforeach
        @endisset

    </ul>
</aside>
