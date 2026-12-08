{{-- resources/views/layouts/partials/topbar.blade.php --}}

<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
     id="layout-navbar">

    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
        <a class="px-0 nav-item nav-link me-xl-6" href="javascript:void(0)">
            <i class="icon-base bx bx-menu bx-md"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

        {{-- Search --}}
        <div class="navbar-nav align-items-center">
            <div class="mb-0 nav-item navbar-search-wrapper">
                <a class="px-0 nav-item nav-link search-toggler fw-normal" href="javascript:void(0);">
                    <i class="icon-base bx bx-search bx-md"></i>
                    <span class="d-none d-md-inline-block text-muted fw-normal ms-4">Pesquisar...</span>
                </a>
            </div>
        </div>

        <ul class="flex-row navbar-nav align-items-center ms-auto">

            {{-- Dark/Light toggle --}}
            <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <i class="icon-base bx bx-sun theme-icon-active"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
                    <li>
                        <a class="dropdown-item active" href="javascript:void(0);" data-bs-theme-value="light">
                            <i class="icon-base bx bx-sun icon-md me-3"></i>Claro
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" data-bs-theme-value="dark">
                            <i class="icon-base bx bx-moon icon-md me-3"></i>Escuro
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" data-bs-theme-value="system">
                            <i class="icon-base bx bx-desktop icon-md me-3"></i>Sistema
                        </a>
                    </li>
                </ul>
            </li>
            {{-- Tour / Onboarding — só aparece quando a página actual tem um tour --}}
            @if($sgeTourRoute)
                <li class="nav-item me-2 me-xl-0">
                    <a class="nav-link" href="javascript:void(0);" id="btn-tour-help"
                    data-tour-route="{{ $sgeTourRoute }}" data-tour-context="{{ $sgeTourContext }}"
                    title="Tutorial interactivo desta página" data-bs-toggle="tooltip" data-bs-placement="bottom">
                        <i class="icon-base bx bx-help-circle bx-md"></i>
                    </a>
                </li>
            @endif
            {{-- Unidade activa — só aparece para quem tem vínculo(s) activo(s) --}}
            @php
                $unitAssignments = auth()->user()?->staff_member
                    ?->staff_unit_assignments()
                    ->where('bl_is_active', true)
                    ->with('unit')
                    ->get() ?? collect();
                $currentUnitId = session('current_unit_id');
                $currentUnitAssignment = $unitAssignments->firstWhere('it_id_unit', $currentUnitId)
                    ?? $unitAssignments->first();
            @endphp
            @if($unitAssignments->isNotEmpty())
                <li class="nav-item dropdown me-2 me-xl-0">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" title="Unidade activa">
                        <i class="icon-base bx bx-building-house bx-md"></i>
                        <span class="d-none d-md-inline-block ms-1 small">{{ $currentUnitAssignment?->unit?->vc_name ?? 'Escolher unidade' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-4 py-2 dropdown-header text-muted small">A trabalhar em</li>
                        @foreach($unitAssignments as $assignment)
                            <li>
                                <form method="POST" action="{{ route('system.unit.switch') }}">
                                    @csrf
                                    <input type="hidden" name="unit_id" value="{{ $assignment->it_id_unit }}">
                                    <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between {{ $assignment->it_id_unit == ($currentUnitAssignment->it_id_unit ?? null) ? 'active' : '' }}">
                                        {{ $assignment->unit->vc_name ?? '—' }}
                                        @if($assignment->it_id_unit == ($currentUnitAssignment->it_id_unit ?? null))
                                            <i class="bx bx-check text-primary ms-2"></i>
                                        @endif
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endif
            {{-- Notifications --}}
            <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
                   data-bs-auto-close="outside" aria-expanded="false">
                    @php
                        $recentNotifications = auth()->user()?->unreadNotifications()->latest()->limit(10)->get() ?? collect();
                        $unreadCount = $recentNotifications->count();
                    @endphp
                    <div class="position-relative">
                        <i class="icon-base bx bx-bell bx-md"></i>
                        @if($unreadCount > 0)
                            <span class="border badge rounded-pill bg-danger badge-dot badge-notifications"></span>
                        @endif
                    </div>
                </a>
                <ul class="py-0 dropdown-menu dropdown-menu-end" style="min-width:380px">
                    <li class="px-4 py-3 dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex align-items-center">
                            <h5 class="mb-0 text-body me-auto fw-semibold">Notificações</h5>
                            @if($unreadCount > 0)
                                <span class="badge bg-label-primary rounded-pill">{{ $unreadCount }} novas</span>
                            @endif
                        </div>
                    </li>
                    <li class="dropdown-notifications-list scrollable-container" style="max-height:300px;overflow-y:auto">
                        <ul class="list-group list-group-flush">
                            @forelse($recentNotifications as $notification)
                                <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                    <div class="d-flex">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 dropdown-notifications-title">{{ $notification->data['titulo'] ?? 'Notificação' }}</h6>
                                            <p class="mb-0 dropdown-notifications-text text-body">{{ $notification->data['mensagem'] ?? '' }}</p>
                                            <small class="mb-0 text-body-secondary">{{ $notification->created_at->diffForHumans() }}</small>
                                        </div>
                                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="ms-2">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-icon" title="Marcar como lida">
                                                <i class="bx bx-check text-muted"></i>
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @empty
                                <li class="p-3 text-center text-body-secondary small">Sem notificações por ler.</li>
                            @endforelse
                        </ul>
                    </li>
                    <li class="p-3 text-center dropdown-menu-footer border-top d-flex gap-2">
                        <a href="{{ route('notifications.index') }}" class="btn btn-label-secondary btn-sm flex-grow-1">
                            Ver todas
                        </a>
                        @if($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                Marcar todas como lidas
                            </button>
                        </form>
                        @endif
                    </li>
                </ul>
            </li>

            {{-- User dropdown --}}
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="p-0 nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                   data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        @if(auth()->user()?->profile_photo_url ?? null)
                            <img src="{{ auth()->user()->profile_photo_url }}"
                                 alt="{{ auth()->user()->name }}"
                                 class="h-auto w-px-40 rounded-circle" />
                        @else
                            <span class="avatar-initial rounded-circle bg-label-primary">
                                {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                            </span>
                        @endif
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="mt-0 dropdown-item" href="{{ route('system.profile.show') }}">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online">
                                        @if(auth()->user()?->profile_photo_url ?? null)
                                            <img src="{{ auth()->user()->profile_photo_url }}"
                                                 alt="{{ auth()->user()->name }}"
                                                 class="h-auto w-px-40 rounded-circle" />
                                        @else
                                            <span class="avatar-initial rounded-circle bg-label-primary">
                                                {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ auth()->user()?->name }}</h6>
                                    <small class="text-muted">{{ auth()->user()?->email }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li><div class="my-1 dropdown-divider"></div></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('system.profile.show') }}">
                            <i class="icon-base bx bx-user icon-md me-3"></i>O meu perfil
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('system.profile.show') }}#security">
                            <i class="icon-base bx bx-cog icon-md me-3"></i>Definições
                        </a>
                    </li>
                    <li><div class="my-1 dropdown-divider"></div></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="icon-base bx bx-power-off icon-md me-3"></i>Terminar sessão
                            </button>
                        </form>
                    </li>
                </ul>
            </li>

        </ul>
    </div>
</nav>
