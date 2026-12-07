{{-- resources/views/components/table/empty.blade.php --}}
@props([
    'title'   => 'Nenhum registo encontrado',
    'message' => 'Não existem registos para mostrar neste momento.',
    'icon'    => 'bx bx-box',
    'action'  => null,
    {{-- $action espera array: ['url' => '...', 'label' => '...', 'icon' => '...'] --}}
])

<div class="text-center py-8 px-4">
    <div class="avatar avatar-xl bg-label-secondary rounded-circle mx-auto mb-4">
        <i class="{{ $icon }} bx-lg"></i>
    </div>

    <h5 class="mb-2">{{ $title }}</h5>
    <p class="text-muted mb-4">{{ $message }}</p>

    @if($action)
        <a href="{{ $action['url'] }}" class="btn btn-primary">
            <i class="{{ $action['icon'] ?? 'bx bx-plus' }} me-1"></i>
            {{ $action['label'] ?? 'Criar novo' }}
        </a>
    @endif
</div>
