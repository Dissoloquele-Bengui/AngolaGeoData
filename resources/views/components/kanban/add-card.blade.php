{{-- resources/views/components/kanban/add-card.blade.php --}}
{{--
    Botão de adicionar card numa coluna do Kanban.
    Abre um formulário inline ou redirige para create com status pré-definido.

    Uso:
        <x-kanban.add-card
            status="pending"
            :createUrl="route('orders.create', ['status' => 'pending'])"
        />

    Ou com formulário inline:
        <x-kanban.add-card status="pending" :inline="true" :storeUrl="route('orders.store')">
            <x-form.input name="vc_name" label="Título" :required="true" />
        </x-kanban.add-card>
--}}
@props([
    'status',
    'createUrl' => null,
    'storeUrl'  => null,
    'inline'    => false,
    'label'     => 'Adicionar',
    'addId'     => 'kanban-add-' . uniqid(),
])

@if($inline && $storeUrl)
    {{-- Formulário inline colapsável --}}
    <div>
        <button
            type="button"
            class="btn btn-sm btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-1"
            data-bs-toggle="collapse"
            data-bs-target="#{{ $addId }}"
            aria-expanded="false"
        >
            <i class="icon-base bx bx-plus icon-sm"></i>
            {{ $label }}
        </button>

        <div class="collapse mt-2" id="{{ $addId }}">
            <div class="card border p-3">
                <form action="{{ $storeUrl }}" method="POST">
                    @csrf
                    <input type="hidden" name="en_status" value="{{ $status }}" />

                    @if($slot->isNotEmpty())
                        {{ $slot }}
                    @else
                        <div class="mb-3">
                            <input
                                type="text"
                                name="vc_name"
                                class="form-control form-control-sm"
                                placeholder="Título do item..."
                                required
                                autofocus
                            />
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="icon-base bx bx-check me-1"></i> Adicionar
                        </button>
                        <button
                            type="button"
                            class="btn btn-sm btn-label-secondary"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $addId }}"
                        >
                            <i class="icon-base bx bx-x"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@elseif($createUrl)
    {{-- Link para página de criação --}}
    <a
        href="{{ $createUrl }}"
        class="btn btn-sm btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-1"
    >
        <i class="icon-base bx bx-plus icon-sm"></i>
        {{ $label }}
    </a>
@endif
