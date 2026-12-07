<!doctype html>
<html data-bs-theme="light"
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    class="layout-navbar-fixed layout-menu-fixed layout-compact"
    dir="ltr"
    data-skin="default"
    data-assets-path="{{ asset('assets') }}/"
    data-template="vertical-menu-template"
>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <meta name="description" content="@yield('description', '')">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    {{-- Core CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    {{-- node-waves — CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/node-waves/0.7.6/waves.min.css" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    {{-- DataTables --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-select-bs5/select.bootstrap5.css') }}" />

    {{-- Select2 --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    {{-- Flatpickr --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />

    {{-- Leaflet --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/leaflet/leaflet.css') }}" />

    {{-- Leaflet MarkerCluster — CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.css" />

    {{-- FullCalendar --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/fullcalendar/fullcalendar.css') }}" />

    {{-- ApexCharts --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />

    {{-- Summernote — CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" />

    {{-- Driver.js — CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/driver.js/1.3.1/driver.css" />

    {{-- FilePond --}}
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
    <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
    <script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>

    {{-- Pickr --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/themes/nano.min.css"/>

    {{-- Page-level styles --}}
    @stack('styles')

    <style>
        body.select2-open,
        body > .select2-container {
            overflow: visible !important;
        }
    </style>
    <style>
        /* ── Select2 — fixes globais ─────────────────────────────────── */
        body {
            overflow-x: hidden !important;
        }
        .select2-container {
            z-index: 1060;
        }
        .select2-dropdown {
            z-index: 1061;
            overflow: hidden;
        }
    
        /* ── Dark mode ────────────────────────────────────────────────── */
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-selection {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
            color: #cfd3ec !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-selection__rendered {
            color: #cfd3ec !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-selection__placeholder {
            color: #7983bb !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-dropdown {
            background-color: #2b2c40 !important;
            border-color: #444564 !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-search__field {
            background-color: #232333 !important;
            border-color: #444564 !important;
            color: #cfd3ec !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-results__option {
            color: #cfd3ec !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-results__option--highlighted {
            background-color: #444564 !important;
            color: #ffffff !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-results__option--selected {
            background-color: #696cff !important;
            color: #ffffff !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-selection__clear {
            color: #7983bb !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
            background-color: #444564 !important;
            border-color: #555778 !important;
            color: #cfd3ec !important;
        }
        [data-skin="dark"] .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
            color: #adb5bd !important;
        }
    </style>
    <style>
        .chat-message-text h1,
        .chat-message-text h2,
        .chat-message-text h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-top: .75rem;
            margin-bottom: .25rem;
        }
        .chat-message-text h3 { font-size: .95rem; }
        .chat-message-text ul,
        .chat-message-text ol {
            padding-left: 1.25rem;
            margin-bottom: .5rem;
        }
        .chat-message-text li { margin-bottom: .2rem; }
        .chat-message-text p  { margin-bottom: .4rem; }
        .chat-message-text p:last-child { margin-bottom: 0; }
        .chat-message-text code {
            background: var(--bs-secondary-bg);
            padding: .1rem .3rem;
            border-radius: .25rem;
            font-size: .85em;
        }
        .chat-message-text pre {
            background: var(--bs-secondary-bg);
            padding: .75rem;
            border-radius: .5rem;
            overflow-x: auto;
            font-size: .85em;
        }
        .chat-message-text blockquote {
            border-left: 3px solid var(--bs-primary);
            padding-left: .75rem;
            color: var(--bs-secondary-color);
            margin: .5rem 0;
        }
        .fmsg-assistant .fmsg-bubble h1,
        .fmsg-assistant .fmsg-bubble h2,
        .fmsg-assistant .fmsg-bubble h3 { font-size: .85rem; font-weight: 600; margin: .4rem 0 .2rem; }
        .fmsg-assistant .fmsg-bubble ul,
        .fmsg-assistant .fmsg-bubble ol  { padding-left: 1rem; margin-bottom: .3rem; }
        .fmsg-assistant .fmsg-bubble li  { margin-bottom: .15rem; font-size: .82rem; }
        .fmsg-assistant .fmsg-bubble p   { margin-bottom: .3rem; font-size: .82rem; }
    </style>
</head>

<body>
    {{-- ── Onboarding (Driver.js) — resolve o tour da página actual, se existir ── --}}
    @php
        $sgeTourRoute   = null;
        $sgeTourContext = null;
        if ($sgeRouteName = request()->route()?->getName()) {
            $sgeSegments = explode('.', $sgeRouteName);
            $sgeAction   = array_pop($sgeSegments);
            $sgeKey      = implode('.', $sgeSegments);
            $sgeContextMap = ['index' => 'index', 'create' => 'create', 'edit' => 'create', 'show' => 'show'];
            if ($sgeKey && isset($sgeContextMap[$sgeAction]) && file_exists(public_path("js/onboarding/{$sgeKey}.js"))) {
                $sgeTourRoute   = $sgeKey;
                $sgeTourContext = $sgeContextMap[$sgeAction];
            }
        }
    @endphp

    {{-- Layout wrapper --}}
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            {{-- Sidebar --}}
            @include('layouts.partials.sidebar')

            {{-- Layout page --}}
            <div class="layout-page">

                {{-- Topbar --}}
                @include('layouts.partials.topbar')

                {{-- Content wrapper --}}
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>

                    {{-- Footer --}}
                    @include('layouts.partials.footer')

                    <div class="content-backdrop fade"></div>
                </div>

            </div>

        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
        <div class="drag-target"></div>
    </div>


    {{-- ── Modais globais ──────────────────────────────────────────────── --}}
    <x-modals.confirm-delete />
    <x-modals.confirm-transition />
    <x-modals.reject-form />
    <x-media.lightbox />

    {{-- ── Stack para modais de páginas/componentes ────────────────────── --}}
    {{-- O embedded-table e outras views podem empurrar modais para cá.   --}}
    @stack('modals')

    {{-- Toast --}}
    <x-ui.toast />

    {{-- ══════════════════════════════════════════════════════════════════
         CORE JS
    ══════════════════════════════════════════════════════════════════ --}}
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>

    {{-- node-waves — CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/node-waves/0.7.6/waves.min.js"></script>

    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/pickr.min.js"></script>
    <script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>

    {{-- DataTables --}}
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

    {{-- Select2 --}}
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

    {{-- Flatpickr --}}
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/l10n/pt.js"></script>

    {{-- SortableJS --}}
    <script src="{{ asset('assets/vendor/libs/sortablejs/sortable.js') }}"></script>

    {{-- FilePond CSS (deve estar no head mas fica aqui como fallback) --}}
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet" />
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet" />

    {{-- Summernote — CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

    {{-- ApexCharts --}}
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    {{-- ChartJS — CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

    {{-- Leaflet --}}
    <script src="{{ asset('assets/vendor/libs/leaflet/leaflet.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/leaflet.markercluster.js"></script>

    {{-- FullCalendar --}}
    <script src="{{ asset('assets/vendor/libs/fullcalendar/fullcalendar.js') }}"></script>

    {{-- Driver.js — CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/driver.js/1.3.1/driver.js.iife.js"></script>

    {{-- Cleave.js — CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>

    {{-- Marked.js --}}
    <script src="https://cdn.jsdelivr.net/npm/marked@9.1.6/marked.min.js"></script>

    {{-- Main JS --}}
    <script src="{{ asset('assets/js/main.js') }}"></script>

    {{-- App JS (Vite) — resolve o ficheiro com hash via manifest.json, em vez de um caminho fixo que 404 a cada build --}}
    @vite(['resources/js/app.js'])
    {{-- Alpine.js --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

   

    {{-- ══════════════════════════════════════════════════════════════════
         ONBOARDING (Driver.js) — motor + tour da página actual (se existir)
    ══════════════════════════════════════════════════════════════════ --}}
    <script src="{{ asset('js/onboarding/onboarding.manifest.js') }}"></script>
    @if($sgeTourRoute)
        <script src="{{ asset('js/onboarding/' . $sgeTourRoute . '.js') }}"></script>
    @endif

    {{-- ══════════════════════════════════════════════════════════════════
         SELECT2 — init global
    ══════════════════════════════════════════════════════════════════ --}}
    <script>
    // ── Selects em cascata ──────────────────────────────────────────────────
    // Procura o campo "pai" (data-depends-on) primeiro dentro da mesma linha
    // do repeater (ex: Medicamento → Lote na mesma linha do carrinho) e, se
    // não encontrar, no formulário inteiro (ex: Unidade no cabeçalho a
    // filtrar um select dentro de um item embedded). Cobre os dois casos
    // sem precisar de configuração extra por campo.
    function findDependsOnField(el, dependsOn) {
        var row = el.closest('.repeater-row');
        if (row) {
            var inRow = row.querySelector('[name$="[' + dependsOn + ']"]');
            if (inRow) return inRow;
        }
        var formEl = el.closest('form') || document;
        return formEl.querySelector('[name="' + dependsOn + '"]') || null;
    }

    window.initSelect2 = function(scope) {
        var root = scope || document;

        $(root).find('select[data-placeholder], select[data-ajax-url]').each(function () {
            var el = $(this);

            if (el.hasClass('select2-hidden-accessible')) return;

            var ajaxUrl     = el.data('ajax-url') || el.data('ajaxUrl');
            var placeholder = el.data('placeholder') || 'Seleccionar...';
            var isMultiple  = el.prop('multiple');
            var dependsOn   = el.data('depends-on') || el.data('dependsOn');

            // Detectar se está dentro de um modal
            var modalParent    = el.closest('.modal');
            var dropdownParent = modalParent.length ? modalParent : $(document.body);

            var opts = {
                theme         : 'bootstrap-5',
                width         : '100%',
                allowClear    : !isMultiple,
                placeholder   : placeholder,
                dropdownParent: dropdownParent,
            };

            if (ajaxUrl) {
                opts.minimumInputLength = 0;
                opts.ajax = {
                    url           : ajaxUrl,
                    dataType      : 'json',
                    delay         : 250,
                    data          : function (params) {
                        var data = { q: params.term || '', page: params.page || 1 };
                        if (dependsOn) {
                            var parentEl = findDependsOnField(el[0], dependsOn);
                            if (parentEl && parentEl.value) data[dependsOn] = parentEl.value;
                        }
                        return data;
                    },
                    processResults: function (data)   { return { results: data.results ?? data.data ?? data }; },
                    // Com filtro dinâmico o resultado depende do campo pai, não só do
                    // termo pesquisado — cache:true reutilizaria resultados errados
                    // depois de mudar o campo pai.
                    cache         : !dependsOn,
                };
            }

            el.select2(opts);

            // Ao mudar o campo pai, limpa a selecção actual (deixava de ser
            // necessariamente válida) para forçar nova pesquisa filtrada.
            if (dependsOn) {
                var parentEl = findDependsOnField(el[0], dependsOn);
                if (parentEl && !parentEl._cascadeBound) {
                    parentEl._cascadeBound = true;
                    $(parentEl).on('change', function () {
                        el.val(null).trigger('change');
                    });
                }
            }
        });
    };
    </script>
    <script>
    (function () {
        'use strict';
    
        function initEntityModal(modalEl) {
            // Evitar re-inicialização
            if (modalEl._entityModalInit) return;
            modalEl._entityModalInit = true;
    
            var cfg = {
                entity       : modalEl.dataset.entity || 'Entity',
                snake        : modalEl.dataset.snake || 'entity',
                crudType     : modalEl.dataset.crudType || 'full',
                nomeReg      : modalEl.dataset.nomeRegistro || 'vc_nome',
                belongsTo    : (function () {
                    try { return JSON.parse(modalEl.dataset.belongsTo || '[]'); }
                    catch (e) { return []; }
                })(),
                storeUrl     : modalEl.dataset.storeUrl || '#',
                updateUrl    : modalEl.dataset.updateUrl || '#/__ID__',
                createUrl    : modalEl.dataset.createUrl || '#',
                editUrl      : modalEl.dataset.editUrl || '#/__ID__/edit',
                tableId      : modalEl.dataset.tableId || '',
                treeId       : modalEl.dataset.treeId || '',
                hasTreeParent: modalEl.dataset.hasTreeParent === 'true',
            };
    
            // ── SEM var bsModal aqui — instância sempre obtida no momento da chamada ──
            // Evita o erro "Cannot read properties of null (reading 'defaultPrevented')"
            // que ocorre quando moveEmbeddedModals() faz dispose() e move o elemento,
            // invalidando a instância guardada anteriormente.
            function getModal() {
                return bootstrap.Modal.getOrCreateInstance(modalEl);
            }
    
            var form      = modalEl.querySelector('form');
            var titleEl   = modalEl.querySelector('.js-modal-title');
            var labelEl   = modalEl.querySelector('.js-modal-submit-label');
            var fullLink  = modalEl.querySelector('.js-modal-full-link');
            var errBox    = modalEl.querySelector('.js-modal-errors');
            var errList   = modalEl.querySelector('.js-modal-error-list');
            var submitBtn = modalEl.querySelector('.js-modal-submit');
    
            if (!form) return;
    
            function hideErrors() {
                if (errBox) errBox.classList.add('d-none');
                if (errList) errList.innerHTML = '';
                form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
                form.querySelectorAll('.invalid-feedback').forEach(function (el) { el.textContent = ''; });
            }
    
            function showErrors(errors) {
                if (!errList) return;
                errList.innerHTML = '';
                Object.entries(errors).forEach(function (entry) {
                    var field    = entry[0];
                    var messages = entry[1];
                    var input = form.querySelector('[name="' + field + '"]');
                    if (input) {
                        input.classList.add('is-invalid');
                        var fb = input.closest('.mb-3')?.querySelector('.invalid-feedback');
                        if (fb) fb.textContent = Array.isArray(messages) ? messages[0] : messages;
                    }
                    (Array.isArray(messages) ? messages : [messages]).forEach(function (msg) {
                        var li = document.createElement('li');
                        li.textContent = msg;
                        errList.appendChild(li);
                    });
                });
                if (errBox) errBox.classList.remove('d-none');
            }
    
            function setSelect2Value(name, id, text) {
                if (!window.jQuery) return;
                var sel = form.querySelector('[name="' + name + '"]');
                if (!sel || !jQuery(sel).data('select2')) return;
                if (id) {
                    jQuery(sel).append(new Option(text || '#' + id, id, true, true)).trigger('change');
                } else {
                    jQuery(sel).val(null).trigger('change');
                }
            }
    
            function resetForm() {
                form.reset();
                hideErrors();
                if (window.jQuery) {
                    form.querySelectorAll('select').forEach(function (s) {
                        if (jQuery(s).data('select2')) jQuery(s).val(null).trigger('change');
                    });
                }
                form.querySelectorAll('[data-flatpickr]').forEach(function (inp) {
                    if (inp._flatpickr) inp._flatpickr.clear();
                });
            }
    
            function formatLabel(str) {
                if (typeof str !== 'string') return 'Entidade';
                return str.replace(/([A-Z])/g, ' $1').trim();
            }
    
            function setMode(mode, id) {
                var label = formatLabel(cfg.entity);
                if (mode === 'edit') {
                    form.action = cfg.updateUrl.replace('__ID__', id);
                    var m = form.querySelector('[name="_method"]');
                    if (m) m.value = 'POST';
                    if (titleEl) titleEl.textContent = 'Editar ' + label;
                    if (labelEl) labelEl.textContent = 'Guardar alterações';
                    if (fullLink) fullLink.href = cfg.editUrl.replace('__ID__', id);
                } else {
                    form.action = cfg.storeUrl;
                    var m2 = form.querySelector('[name="_method"]');
                    if (m2) m2.value = 'POST';
                    if (titleEl) titleEl.textContent = 'Novo ' + label;
                    if (labelEl) labelEl.textContent = 'Criar ' + label;
                    if (fullLink) fullLink.href = cfg.createUrl;
                }
            }
    
            function fillFields(data) {
                if (!data || typeof data !== 'object') return;
            
                // inputs de texto e textareas
                form.querySelectorAll('input:not([name="_token"]):not([name="_method"]):not([type="checkbox"]), textarea').forEach(function (inp) {
                    if (data[inp.name] !== undefined) inp.value = data[inp.name] ?? '';
                });
            
                // checkboxes — valor 1/true = checked
                form.querySelectorAll('input[type="checkbox"]').forEach(function (chk) {
                    if (data[chk.name] !== undefined) {
                        chk.checked = data[chk.name] == 1 || data[chk.name] === true;
                    }
                });
            
                // selects
                form.querySelectorAll('select').forEach(function (sel) {
                    var val = data[sel.name];
                    if (val === undefined) return;
                    if (window.jQuery && jQuery(sel).data('select2') && !sel.dataset.ajaxUrl) {
                        sel.value = val; jQuery(sel).trigger('change');
                    } else if (!window.jQuery || !jQuery(sel).data('select2')) {
                        sel.value = val;
                    }
                });
            
                if (Array.isArray(cfg.belongsTo)) {
                    cfg.belongsTo.forEach(function (rel) {
                        if (data[rel.foreign_key]) {
                            setSelect2Value(rel.foreign_key, data[rel.foreign_key], data[rel.display_field] || '');
                        }
                    });
                }
                if (cfg.hasTreeParent && data['it_id_parent']) {
                    setSelect2Value('it_id_parent', data['it_id_parent'], data[cfg.snake + '_' + cfg.nomeReg] || '');
                }
            }
            function reloadList() {
                if (cfg.crudType === 'embedded') {
                    setTimeout(function () { window.location.reload(); }, 600);
                    return;
                }
                if (cfg.crudType === 'tree') {
                    var treeEl = document.getElementById(cfg.treeId);
                    if (treeEl && window.jQuery && jQuery(treeEl).data('jstree')) {
                        jQuery(treeEl).jstree(true).refresh();
                    }
                    return;
                }
                var dt = window['dt_' + cfg.tableId];
                if (dt && typeof dt.ajax?.reload === 'function') {
                    dt.ajax.reload(null, false);
                }
            }
    
            // ── API pública ──────────────────────────────────────────────────────
            window['openModal' + cfg.entity + 'Create'] = function (parentId, parentName) {
                resetForm();
                setMode('create');
                if (cfg.hasTreeParent && parentId) {
                    if (fullLink) fullLink.href = cfg.createUrl + '?parent_id=' + parentId;
                    setSelect2Value('it_id_parent', parentId, parentName || '#' + parentId);
                }
                getModal().show();
            };
    
            window['openModal' + cfg.entity + 'Edit'] = function (id, data) {
                resetForm();
                setMode('edit', id);
                fillFields(data || {});
                getModal().show();
            };
    
            // ── Submit (intercept via fetch) ─────────────────────────────────────
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                hideErrors();
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>A guardar…';
                }
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN'    : document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept'          : 'application/json',
                    },
                    body: new FormData(form),
                })
                .then(function (res) {
                    if (res.status === 422) return res.json().then(function (j) { throw { validation: j.errors }; });
                    if (!res.ok) return res.json().then(function (j) { throw new Error(j.message || 'Erro no servidor.'); });
                    return res.json();
                })
                .then(function () {
                    getModal().hide();
                    reloadList();
                    if (window.showToast) {
                        showToast('Registo guardado com sucesso!', 'success');
                    } else if (typeof toastr !== 'undefined') {
                        toastr.success('Registo guardado com sucesso!');
                    }
                })
                .catch(function (err) {
                    if (err.validation) showErrors(err.validation);
                    else showErrors({ '_': [err.message || 'Erro inesperado.'] });
                })
                .finally(function () {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="bx bx-save me-1"></i><span class="js-modal-submit-label">' + (labelEl?.textContent || 'Guardar') + '</span>';
                    }
                });
            });
    
            modalEl.addEventListener('hidden.bs.modal', function () {
                resetForm();
                setMode('create');
            });
    
            modalEl.addEventListener('shown.bs.modal', function () {
                if (window.initSelect2) {
                    window.initSelect2(modalEl);
                }
            });
        }
    
        // ── Inicializar modais já presentes no DOM ───────────────────────────────
        function initAll() {
            document.querySelectorAll('.modal[data-entity]').forEach(initEntityModal);
        }
    
        // ── Observer para modais adicionados dinamicamente ───────────────────────
        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (m) {
                m.addedNodes.forEach(function (node) {
                    if (node.nodeType !== 1) return;
                    if (node.matches && node.matches('.modal[data-entity]')) initEntityModal(node);
                    if (node.querySelectorAll) {
                        node.querySelectorAll('.modal[data-entity]').forEach(initEntityModal);
                    }
                });
            });
        });
        observer.observe(document.body, { childList: true, subtree: true });
    
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAll);
        } else {
            initAll();
        }
    
    })();
    </script>

    {{-- ══════════════════════════════════════════════════════════════════
         TRANSITION STATUS (workflow)
    ══════════════════════════════════════════════════════════════════ --}}
    <script>
    function transitionStatus(url, message) {
        Swal.fire({
            title: 'Confirmar Alteração',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, confirmar!',
            cancelButtonText: 'Cancelar',
            customClass: {
                confirmButton: 'btn btn-primary me-3 waves-effect waves-light',
                cancelButton: 'btn btn-label-secondary waves-effect'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.isConfirmed) {
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(function (response) {
                    return response.json().then(function (data) {
                        if (response.ok) {
                            toastr.success(data.toast_message || 'Estado atualizado com sucesso!');
                            setTimeout(function () { window.location.reload(); }, 1000);
                        } else {
                            Swal.fire({
                                title: 'Erro!',
                                text: data.toast_message || 'Não foi possível alterar o estado.',
                                icon: 'error',
                                customClass: { confirmButton: 'btn btn-primary' },
                                buttonsStyling: false
                            });
                        }
                    });
                })
                .catch(function (error) {
                    toastr.error('Erro de conexão com o servidor.');
                    console.error(error);
                });
            }
        });
    }
    </script>
    <script>
    (function () {
        function moveEmbeddedModals() {
            var seen = {};

            document.querySelectorAll('.modal[data-entity]').forEach(function (modal) {
                var id = modal.id;

                if (seen[id]) {
                    // Duplicado — remove silenciosamente
                    if (modal.parentElement) modal.parentElement.removeChild(modal);
                    return;
                }

                seen[id] = true;

                // Move para o body se ainda não estiver lá
                if (modal.parentElement !== document.body) {
                    if (window.bootstrap && bootstrap.Modal) {
                        var inst = bootstrap.Modal.getInstance(modal);
                        if (inst) inst.dispose();
                    }
                    if (modal.parentElement) modal.parentElement.removeChild(modal);
                    document.body.appendChild(modal);
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', moveEmbeddedModals);
        } else {
            moveEmbeddedModals();
        }
    })();
    </script>

    {{-- ── Page-level scripts ──────────────────────────────────────────── --}}
    @stack('scripts')

    {{-- ══════════════════════════════════════════════════════════════════
         SELECT2 — init on ready + dark mode sync
    ══════════════════════════════════════════════════════════════════ --}}
    <script>
    $(document).ready(function () {
        window.initSelect2(document);
    });

    // Sincronizar Select2 com mudanças de tema em runtime
    (function () {
        var htmlEl = document.documentElement;
        var themeObserver = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                if (mutation.attributeName === 'data-skin') {
                    document.querySelectorAll('.select2-dropdown').forEach(function (el) {
                        el.style.display = 'none';
                        setTimeout(function () { el.style.display = ''; }, 0);
                    });
                }
            });
        });
        themeObserver.observe(htmlEl, { attributes: true });
    })();
    </script>

</body>
</html>