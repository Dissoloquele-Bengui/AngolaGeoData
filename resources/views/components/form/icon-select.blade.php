{{--
    Componente: <x-form.icon-select>
    Select de ícones com estilização Select2, para campos vc_icon
    
    Uso:
        <x-form.icon-select
            name="vc_icon"
            label="Ícone"
            :value="old('vc_icon', $record->vc_icon ?? '')"
            col="col-md-4"
        />
--}}
@props([
    'name',
    'label'    => 'Ícone',
    'value'    => null,
    'col'      => 'col-md-4',
    'required' => false,
    'placeholder' => 'Seleccionar ícone...',
])

@php
$icons = [
    'Interface' => [
        'bx bx-home'            => 'Home',
        'bx bx-dashboard'       => 'Dashboard',
        'bx bx-layout'          => 'Layout',
        'bx bx-menu'            => 'Menu',
        'bx bx-menu-alt-left'   => 'Menu Alt',
        'bx bx-cog'             => 'Configurações',
        'bx bx-wrench'          => 'Ferramenta',
        'bx bx-slider'          => 'Slider',
        'bx bx-search'          => 'Pesquisar',
        'bx bx-filter'          => 'Filtro',
        'bx bx-bell'            => 'Notificações',
        'bx bx-info-circle'     => 'Informação',
        'bx bx-error'           => 'Erro',
        'bx bx-check-circle'    => 'Sucesso',
        'bx bx-x-circle'        => 'Fechar',
        'bx bx-edit'            => 'Editar',
        'bx bx-trash'           => 'Apagar',
        'bx bx-copy'            => 'Copiar',
        'bx bx-save'            => 'Guardar',
        'bx bx-download'        => 'Download',
        'bx bx-upload'          => 'Upload',
        'bx bx-eye'             => 'Ver',
        'bx bx-eye-slash'       => 'Ocultar',
        'bx bx-sort-alt-2'      => 'Ordenar',
        'bx bx-expand'          => 'Expandir',
        'bx bx-collapse'        => 'Colapsar',
    ],
    'Segurança' => [
        'bx bx-lock'            => 'Bloqueado',
        'bx bx-lock-open'       => 'Desbloqueado',
        'bx bx-key'             => 'Chave',
        'bx bx-shield'          => 'Protecção',
        'bx bx-shield-alt-2'    => 'Protecção Alt',
        'bx bx-fingerprint'     => 'Impressão Digital',
        'bx bx-check-shield'    => 'Verificação',
        'bx bx-alarm-exclamation' => 'Alerta',
    ],
    'Utilizadores' => [
        'bx bx-user'            => 'Utilizador',
        'bx bx-user-circle'     => 'Utilizador Círculo',
        'bx bx-user-plus'       => 'Adicionar Utilizador',
        'bx bx-user-minus'      => 'Remover Utilizador',
        'bx bx-user-check'      => 'Utilizador Verificado',
        'bx bx-group'           => 'Grupo',
        'bx bx-id-card'         => 'Cartão ID',
        'bx bx-badge'           => 'Distintivo',
    ],
    'Negócio' => [
        'bx bx-cart'            => 'Carrinho',
        'bx bx-shopping-bag'    => 'Saco Compras',
        'bx bx-store'           => 'Loja',
        'bx bx-package'         => 'Pacote',
        'bx bx-box'             => 'Caixa',
        'bx bx-receipt'         => 'Recibo',
        'bx bx-dollar'          => 'Dólar',
        'bx bx-money'           => 'Dinheiro',
        'bx bx-credit-card'     => 'Cartão Crédito',
        'bx bx-wallet'          => 'Carteira',
        'bx bx-building'        => 'Edifício',
        'bx bx-briefcase'       => 'Maleta',
        'bx bx-tag'             => 'Etiqueta',
        'bx bx-trending-up'     => 'Tendência Alta',
        'bx bx-trending-down'   => 'Tendência Baixa',
    ],
    'Dados' => [
        'bx bx-bar-chart'       => 'Gráfico Barras',
        'bx bx-line-chart'      => 'Gráfico Linhas',
        'bx bx-pie-chart'       => 'Gráfico Pizza',
        'bx bx-spreadsheet'     => 'Folha Cálculo',
        'bx bx-table'           => 'Tabela',
        'bx bx-file'            => 'Ficheiro',
        'bx bx-folder'          => 'Pasta',
        'bx bx-folder-open'     => 'Pasta Aberta',
        'bx bx-clipboard'       => 'Área Transferência',
        'bx bx-list-ul'         => 'Lista',
        'bx bx-list-check'      => 'Lista Check',
    ],
    'Comunicação' => [
        'bx bx-envelope'        => 'Correio',
        'bx bx-mail-send'       => 'Enviar Correio',
        'bx bx-chat'            => 'Chat',
        'bx bx-message'         => 'Mensagem',
        'bx bx-phone'           => 'Telefone',
        'bx bx-phone-call'      => 'Chamada',
        'bx bx-at'              => 'Arroba',
        'bx bx-wifi'            => 'WiFi',
        'bx bx-globe'           => 'Globo',
    ],
    'Sistema' => [
        'bx bx-power-off'       => 'Desligar',
        'bx bx-log-out'         => 'Sair',
        'bx bx-log-in'          => 'Entrar',
        'bx bx-server'          => 'Servidor',
        'bx bx-terminal'        => 'Terminal',
        'bx bx-code'            => 'Código',
        'bx bx-code-curly'      => 'Código Curly',
        'bx bx-bug'             => 'Bug',
        'bx bx-layer'           => 'Camada',
        'bx bx-git-branch'      => 'Git Branch',
        'bx bx-git-merge'       => 'Git Merge',
        'bx bx-history'         => 'Histórico',
    ],
    'Logística' => [
        'bx bx-truck'           => 'Camião',
        'bx bx-transfer'        => 'Transferência',
        'bx bx-transfer-alt'    => 'Transferência Alt',
        'bx bx-refresh'         => 'Actualizar',
        'bx bx-undo'            => 'Desfazer',
        'bx bx-redo'            => 'Refazer',
        'bx bx-move'            => 'Mover',
        'bx bx-inbox'           => 'Caixa Entrada',
    ],
    'Saúde' => [
        'bx bx-plus-medical'    => 'Plus Médico',
        'bx bx-first-aid'       => 'Primeiros Socorros',
        'bx bx-heart'           => 'Coração',
        'bx bx-capsule'         => 'Cápsula',
        'bx bx-injection'       => 'Injecção',
    ],
    'Outros' => [
        'bx bx-time'            => 'Hora',
        'bx bx-calendar'        => 'Calendário',
        'bx bx-alarm'           => 'Alarme',
        'bx bx-star'            => 'Estrela',
        'bx bx-bookmark'        => 'Marcador',
        'bx bx-chevron-right'   => 'Seta Direita',
        'bx bx-chevron-down'    => 'Seta Baixo',
        'bx bx-plus'            => 'Mais',
        'bx bx-minus'           => 'Menos',
        'bx bx-check'           => 'Verificação',
        'bx bx-x'               => 'Fechar',
        'bx bx-loader-alt'      => 'Carregando',
        'bx bx-cloud'           => 'Nuvem',
    ],
];

$uniqueId = 'icon_select_' . Str::random(6);
@endphp

<div class="{{ $col }}">
    <div class="mb-3">
        <label class="form-label {{ $required ? 'required' : '' }}">
            {{ $label }}
        </label>

        {{-- Preview do ícone seleccionado --}}
        <div class="d-flex align-items-center gap-2 mb-2">
            <div id="{{ $uniqueId }}_preview"
                 class="d-flex align-items-center justify-content-center rounded border bg-light"
                 style="width: 40px; height: 40px; min-width: 40px;">
                <i id="{{ $uniqueId }}_preview_icon"
                   class="{{ $value ?? 'bx bx-image-alt' }} fs-4 {{ $value ? '' : 'text-muted' }}"></i>
            </div>
            <code id="{{ $uniqueId }}_preview_text"
                  class="small text-muted" style="word-break: break-all;">{{ $value ?? 'Nenhum ícone seleccionado' }}</code>
        </div>

        {{-- Select com Select2 --}}
        <select
            name="{{ $name }}"
            id="{{ $uniqueId }}"
            class="form-select select2-icon-picker @error($name) is-invalid @enderror"
            {{ $required ? 'required' : '' }}
            style="width: 100%"
        >
            <option value="">{{ $placeholder }}</option>

            @foreach($icons as $category => $items)
                <optgroup label="{{ $category }}">
                    @foreach($items as $iconClass => $iconLabel)
                        <option
                            value="{{ $iconClass }}"
                            data-icon="{{ $iconClass }}"
                            {{ ($value === $iconClass) ? 'selected' : '' }}
                        >{{ $iconLabel }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>

        @error($name)
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

@once
@push('styles')
<style>
/* Select2 com ícones inline */
.select2-icon-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 4px 0;
}

.select2-icon-option i {
    font-size: 16px;
    width: 20px;
    text-align: center;
    color: #696cff;
    flex-shrink: 0;
}

.select2-results__option .select2-icon-option i {
    color: inherit;
}

.select2-results__option--highlighted .select2-icon-option i {
    color: #fff;
}

.select2-container--default .select2-results__option {
    padding-left: 0;
}

.select2-container {
    z-index: 1060;
}

.select2-dropdown {
    z-index: 1060;
}

/* Estilo da selection atual */
.select2-container--default .select2-selection--single {
    border-color: #dee2e6;
    background-color: #fff;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    padding-left: 8px;
    line-height: 2.5;
}

.select2-container--open .select2-selection--single {
    border-color: #696cff;
    border-bottom: 1px solid transparent;
}

/* Hover */
.select2-results__option--highlighted {
    background-color: #696cff;
    color: #fff;
}

.select2-results__option:hover {
    background-color: #f3f3f3;
}

.select2-results__option--highlighted:hover {
    background-color: #696cff;
}
</style>
@endpush
@endonce

@push('scripts')
<script>
(function () {
    const id      = '#{{ $uniqueId }}';
    const preview = document.getElementById('{{ $uniqueId }}_preview_icon');
    const label   = document.getElementById('{{ $uniqueId }}_preview_text');

    function formatIconOption(option) {
        if (!option.id) return option.text;
        const icon = option.element?.dataset?.icon ?? option.id;
        return $('<span class="select2-icon-option"><i class="' + icon + '"></i><span>' + option.text + '</span></span>');
    }

    function formatIconSelection(option) {
        if (!option.id) return option.text;
        const icon = option.element?.dataset?.icon ?? option.id;
        return $('<span class="select2-icon-option"><i class="' + icon + '"></i><span>' + option.text + '</span></span>');
    }

    // Inicializar Select2
    $(id).select2({
        templateResult:    formatIconOption,
        templateSelection: formatIconSelection,
        placeholder:       '{{ $placeholder }}',
        allowClear:        true,
        width:             '100%',
        language: {
            noResults: function () {
                return 'Nenhum ícone encontrado';
            }
        }
    });

    // Actualizar preview ao mudar
    $(id).on('change', function () {
        const val = $(this).val();
        if (val) {
            preview.className = val + ' fs-4';
            label.textContent = val;
            label.classList.remove('text-muted');
        } else {
            preview.className = 'bx bx-image-alt fs-4 text-muted';
            label.textContent = 'Nenhum ícone seleccionado';
            label.classList.add('text-muted');
        }
    });

    // Inicializar preview se houver valor inicial
    if ('{{ $value }}') {
        preview.className = '{{ $value }} fs-4';
    }
})();
</script>
@endpush