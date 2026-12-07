{{--
    resources/views/components/modals/entity-form.blade.php
    ────────────────────────────────────────────────────────────────────────────
    Componente Blade reutilizável: modal Bootstrap 5 para Create/Edit.
    Toda a lógica JS vive no entity-modal.js (inline no layout).

    Props obrigatórias:
      entityName, entityLabel, snakeCase, crudType,
      storeUrl, updateUrlPattern, fieldsPartial

    Props opcionais:
      createUrl, editUrlPattern, belongsToFields, nomeRegistro,
      hasTreeParent, size, tableId, treeId
────────────────────────────────────────────────────────────────────────────── --}}

@props([
    'entityName'       => 'Entity',
    'entityLabel'      => 'Registo',
    'snakeCase'        => 'entity',
    'crudType'         => 'full',
    'storeUrl'         => '#',
    'updateUrlPattern' => '#/__ID__',
    'createUrl'        => '#',
    'editUrlPattern'   => '#/__ID__/edit',
    'fieldsPartial'    => '',
    'belongsToFields'  => [],
    'nomeRegistro'     => 'vc_nome',
    'hasTreeParent'    => false,
    'size'             => 'lg',
    'tableId'          => '',
    'treeId'           => '',
])

@php
    $modalId = 'modal' . $entityName . 'CreateEdit';
    $sizeClass = match($size) {
        'sm' => 'modal-sm',
        'md' => '',
        'xl' => 'modal-xl',
        default => 'modal-lg',
    };
@endphp

<div
    class="modal fade"
    id="{{ $modalId }}"
    tabindex="-1"
    aria-labelledby="{{ $modalId }}Label"
    aria-hidden="true"
    {{-- ── data-* attributes consumidos pelo entity-modal.js ─────────── --}}
    data-entity="{{ $entityName }}"
    data-snake="{{ $snakeCase }}"
    data-crud-type="{{ $crudType }}"
    data-nome-registro="{{ $nomeRegistro }}"
    data-belongs-to="{{ json_encode($belongsToFields) }}"
    data-store-url="{{ $storeUrl }}"
    data-update-url="{{ $updateUrlPattern }}"
    data-create-url="{{ $createUrl }}"
    data-edit-url="{{ $editUrlPattern }}"
    data-table-id="{{ $tableId }}"
    data-tree-id="{{ $treeId }}"
    data-has-tree-parent="{{ $hasTreeParent ? 'true' : 'false' }}"
>
    <div class="modal-dialog {{ $sizeClass }} modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            {{-- ── Header ──────────────────────────────────────────────── --}}
            <div class="modal-header">
                <h5 class="modal-title js-modal-title" id="{{ $modalId }}Label">
                    Novo {{ $entityLabel }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            {{-- ══════════════════════════════════════════════════════════
                 O <form> envolve body + footer para que o botão submit
                 (no footer) dispare o evento submit do formulário.
            ══════════════════════════════════════════════════════════════ --}}
            <form action="{{ $storeUrl }}" method="POST">
                @csrf
                <input type="hidden" name="_method" value="POST" class="js-modal-method">

                {{-- ── Body ────────────────────────────────────────────── --}}
                <div class="modal-body">
                    {{-- Alerta de erros de validação --}}
                    <div class="alert alert-danger d-none js-modal-errors">
                        <ul class="mb-0 js-modal-error-list"></ul>
                    </div>

                    {{-- Campos do formulário (partial) --}}
                    @if($fieldsPartial)
                        <div class="row">
                            @include($fieldsPartial, ['item' => null])
                        </div>
                    @else
                        <p class="text-muted text-center py-3">
                            <em>Nenhum partial de campos configurado.</em>
                        </p>
                    @endif
                </div>

                {{-- ── Footer ──────────────────────────────────────────── --}}
                <div class="modal-footer">
                    {{-- Link para página dedicada (só crudType != embedded) --}}
                    @if($crudType !== 'embedded')
                        <a href="{{ $createUrl }}" class="btn btn-label-secondary js-modal-full-link">
                            <i class="bx bx-link-external me-1"></i> Abrir página
                        </a>
                    @endif

                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary js-modal-submit">
                        <i class="bx bx-save me-1"></i>
                        <span class="js-modal-submit-label">Criar {{ $entityLabel }}</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>