@props([
    'items'            => collect(),
    'columns'          => [],
    'parentId'         => null,
    'entityName'       => '',
    'entityLabel'      => 'Registo',
    'snakeCase'        => '',
    'storeUrl'         => '',
    'updateUrlPattern' => '',
    'deleteRoute'      => '',
    'fieldsPartial'    => '',
    'foreignKey'       => '',
    'emptyMessage'     => 'Sem registos.',
    'model'            => null,
])
@php
    $canCreate = !$model || auth()->user()?->can($model . '.update');
    $canEdit   = !$model || auth()->user()?->can($model . '.update');
    $canDelete = !$model || auth()->user()?->can($model . '.update');
    $modalId   = 'modal' . $entityName . 'CreateEdit';
    $modalKey  = 'embedded_modal_' . $entityName;
@endphp

{{-- ── Toolbar ─────────────────────────────────────────────────────────── --}}
<div class="d-flex justify-content-end mb-3">
    @if($canCreate)
    <button type="button" class="btn btn-primary btn-sm"
            onclick="openModal{{ $entityName }}Create()">
        <i class="bx bx-plus me-1"></i> Adicionar {{ $entityLabel }}
    </button>
    @endif
</div>

{{-- ── Tabela / Estado Vazio ───────────────────────────────────────────── --}}
@if($items->isEmpty())
    <div class="py-4 text-center">
        <p class="mb-3 text-muted small">{{ $emptyMessage }}</p>
        @if($canCreate)
        <button type="button" class="btn btn-outline-primary btn-sm"
                onclick="openModal{{ $entityName }}Create()">
            <i class="bx bx-plus me-1"></i> Adicionar {{ $entityLabel }}
        </button>
        @endif
    </div>
@else
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead>
                <tr>
                    @foreach($columns as $col)
                        <th>{{ $col['label'] }}</th>
                    @endforeach
                    @if($canEdit || $canDelete)
                        <th class="text-end" style="width:120px;">Acções</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($items as $row)
                    <tr>
                        @foreach($columns as $col)
                            <td class="small">{{ $row->{$col['field']} ?? '—' }}</td>
                        @endforeach
                        @if($canEdit || $canDelete)
                        <td class="text-end text-nowrap">
                            {{-- ✅ data-attributes em vez de JSON inline no onclick --}}
                            @if($canEdit)
                            <button type="button"
                                class="btn btn-icon btn-xs btn-outline-primary js-embedded-edit"
                                data-entity="{{ $entityName }}"
                                data-id="{{ $row->id }}"
                                data-row="{{ e(json_encode($row->toArray())) }}"
                                title="Editar"
                            ><i class="bx bx-edit-alt"></i></button>
                            @endif
                            @if($canDelete && $deleteRoute && \Illuminate\Support\Facades\Route::has($deleteRoute))
                            <button type="button"
                                class="btn btn-icon btn-xs btn-outline-danger"
                                title="Eliminar"
                                onclick="embeddedDestroy(
                                    '{{ route($deleteRoute, [$parentId, $row->id]) }}',
                                    '{{ addslashes($row->{$columns[0]['field'] ?? 'id'} ?? $row->id) }}'
                                )"
                            ><i class="bx bx-trash"></i></button>
                            @endif
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- ── Modal ───────────────────────────────────────────────────────────── --}}
{{-- Renderizado directamente no DOM (sem <template>).                    --}}
{{-- O @once garante um único modal por entidade, mesmo com múltiplas     --}}
{{-- embedded-tables do mesmo tipo.                                       --}}
{{-- O script global do layout move-o para document.body, resolvendo      --}}
{{-- o stacking context do Bootstrap dentro de x-card.with-tabs.          --}}
@if($canCreate || $canEdit)
@once($modalKey)
<x-modals.entity-form
    :entityName="$entityName"
    :entityLabel="$entityLabel"
    :snakeCase="$snakeCase"
    crudType="embedded"
    :storeUrl="$storeUrl"
    :updateUrlPattern="$updateUrlPattern"
    createUrl="#"
    editUrlPattern="#"
    :fieldsPartial="$fieldsPartial"
    :belongsToFields="[]"
    size="md"
/>
@endonce
@endif

{{-- ── JS: Delegated Edit Click ───────────────────────────────────────── --}}
@once('embedded-edit-js')
@push('scripts')
<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-embedded-edit');
    if (!btn) return;

    var entity = btn.dataset.entity;
    var id     = btn.dataset.id;
    var row;

    try { row = JSON.parse(btn.dataset.row); }
    catch (_) { row = {}; }

    var fn = window['openModal' + entity + 'Edit'];
    if (typeof fn === 'function') {
        fn(id, row);
    } else {
        console.warn('[embedded-table] openModal' + entity + 'Edit não encontrada.');
    }
});
</script>
@endpush
@endonce

{{-- ── JS: embeddedDestroy ────────────────────────────────────────────── --}}
@once('embedded-destroy-js')
@push('scripts')
<script>
function embeddedDestroy(url, itemName) {
    var doDelete = function () {
        fetch(url, {
            method : 'POST',
            headers: {
                'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                'Accept'       : 'application/json',
                'Content-Type' : 'application/json',
            },
            body: JSON.stringify({ _method: 'DELETE' }),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                if (typeof toastr !== 'undefined') toastr.success('Registo eliminado com sucesso.');
                setTimeout(function () { window.location.reload(); }, 600);
            } else {
                if (typeof toastr !== 'undefined') toastr.error(data.message ?? 'Erro ao eliminar.');
            }
        })
        .catch(function () {
            if (typeof toastr !== 'undefined') toastr.error('Erro de rede.');
        });
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title            : 'Eliminar?',
            text             : 'Tem a certeza que deseja eliminar "' + itemName + '"?',
            icon             : 'warning',
            showCancelButton : true,
            confirmButtonText: 'Sim, eliminar',
            cancelButtonText : 'Cancelar',
            customClass      : {
                confirmButton: 'btn btn-danger me-3 waves-effect waves-light',
                cancelButton : 'btn btn-label-secondary waves-effect',
            },
            buttonsStyling: false,
        }).then(function (r) { if (r.isConfirmed) doDelete(); });
    } else {
        if (confirm('Eliminar "' + itemName + '"?')) doDelete();
    }
}
</script>
@endpush
@endonce