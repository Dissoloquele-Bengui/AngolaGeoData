{{-- resources/views/components/table/tree.blade.php --}}
@props([
    'tableId'       => null,
    'treeUrl',
    'createUrl',
    'editUrlBase',
    'destroyUrlBase',
    'nameField'     => 'name',
    'iconField'     => null,
    'parentField'   => 'parent_id',
    'columns'       => [],
    'sortable'      => false,
    'reorderUrl'    => null,
    'searchable'    => true,
    'defaultExpand' => 1,
    'pageLengths'   => [10, 25, 50, 100],
    'defaultLength' => 10,
    'csrfToken'     => null,
    'onEdit'    => null,  // 'openModalDepartamentoEdit'   — se null usa redirect
    'onCreate'  => null,  // 'openModalDepartamentoCreate' — se null usa redirect
])

@php
    $tid = $tableId ?? 'tree-' . uniqid();
@endphp

<div class="card" id="{{ $tid }}-card">

    {{-- ── Toolbar ─────────────────────────────────────────────────── --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <button type="button"
                    class="btn btn-sm btn-label-secondary"
                    onclick="window['{{ $tid }}'].expandAll()">
                <i class="bx bx-expand-alt me-1"></i> Expandir tudo
            </button>
            <button type="button"
                    class="btn btn-sm btn-label-secondary"
                    onclick="window['{{ $tid }}'].collapseAll()">
                <i class="bx bx-collapse-alt me-1"></i> Colapsar tudo
            </button>
        </div>
        @if($searchable)
        <div class="input-group input-group-sm" style="width: 220px;">
            <span class="input-group-text bg-transparent border-end-0">
                <i class="bx bx-search text-muted"></i>
            </span>
            <input type="text"
                   class="form-control border-start-0 ps-0"
                   placeholder="Pesquisar nó..."
                   oninput="window['{{ $tid }}'].search(this.value)" />
        </div>
        @endif
    </div>

    {{-- ── Tabela ──────────────────────────────────────────────────── --}}
    <div class="table-responsive">
        <table class="table table-hover mb-0" id="{{ $tid }}">
            <thead>
                <tr>
                    <th>Nome</th>
                    @foreach($columns as $col)
                        <th @if(!empty($col['width'])) style="width: {{ $col['width'] }};" @endif>
                            {{ $col['label'] }}
                        </th>
                    @endforeach
                    <th style="width: 120px; text-align: right;">Ações</th>
                </tr>
            </thead>
            <tbody id="{{ $tid }}-body">
                <tr>
                    <td colspan="{{ count($columns) + 2 }}" class="text-center py-4">
                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                        <span class="text-muted">A carregar...</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- ── Footer — paginação + info ───────────────────────────────── --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-3 py-2 border-top">
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">Mostrar</span>
            <select class="form-select form-select-sm"
                    style="width: auto;"
                    onchange="window['{{ $tid }}'].setLength(this.value)">
                @foreach($pageLengths as $len)
                    <option value="{{ $len }}" {{ $len == $defaultLength ? 'selected' : '' }}>
                        {{ $len }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted" id="{{ $tid }}-info"></small>
        </div>
        <nav>
            <ul class="pagination pagination-sm mb-0" id="{{ $tid }}-pager"></ul>
        </nav>
    </div>

</div>

@push('scripts')
<script>
(function () {

    var TID          = @json($tid);
    var TREE_URL     = @json($treeUrl);
    var CREATE_URL   = @json($createUrl);
    var EDIT_BASE    = @json($editUrlBase);
    var DESTROY_BASE = @json($destroyUrlBase);
    var NAME_FIELD   = @json($nameField);
    var PARENT_FIELD = @json($parentField);
    var ICON_FIELD   = @json($iconField);
    var COLUMNS      = @json($columns);
    var DEFAULT_EXP  = @json($defaultExpand);
    var SORTABLE     = @json($sortable);
    var REORDER_URL  = @json($reorderUrl);
    var CSRF         = @json($csrfToken)
                       || (document.querySelector('meta[name="csrf-token"]') || {}).content
                       || '';
    var ON_EDIT   = @json($onEdit);
    var ON_CREATE = @json($onCreate);

    // ── Estado ──────────────────────────────────────────────────────────────
    var allNodes  = [];
    var collapsed = new Set();
    var searchVal = '';
    var pageLen   = @json($defaultLength);
    var page      = 1;

    // ── Helpers ─────────────────────────────────────────────────────────────
    function getChildren(pid) {
        return allNodes.filter(function (n) { return n[PARENT_FIELD] == pid; });
    }
    function hasChildren(id) {
        return allNodes.some(function (n) { return n[PARENT_FIELD] == id; });
    }
    function urlFor(base, id) {
        return base.replace(/__ID__/g, id);
    }
    function escHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ── Construir lista plana ordenada ──────────────────────────────────────
    function buildRows(nodes, depth, ancestors) {
        var rows = [];
        nodes.forEach(function (node, idx) {
            var isLast = idx === nodes.length - 1;
            var kids   = getChildren(node.id);
            var hasC   = kids.length > 0;
            var isColl = collapsed.has(node.id);
            rows.push({ node: node, depth: depth, isLast: isLast, hasC: hasC, isColl: isColl, ancestors: ancestors });
            if (hasC && !isColl) {
                rows = rows.concat(buildRows(kids, depth + 1, ancestors.concat([!isLast])));
            }
        });
        return rows;
    }

    // ── Filtro de pesquisa — inclui ancestrais ───────────────────────────────
    function filterRows(rows) {
        if (!searchVal) return rows;
        var q       = searchVal.toLowerCase();
        var matched = new Set();
        allNodes.forEach(function (n) {
            if ((n[NAME_FIELD] || '').toLowerCase().includes(q)) {
                matched.add(n.id);
                var pid = n[PARENT_FIELD];
                while (pid) {
                    matched.add(pid);
                    var p = allNodes.find(function (x) { return x.id == pid; });
                    pid = p ? p[PARENT_FIELD] : null;
                }
            }
        });
        return rows.filter(function (r) { return matched.has(r.node.id); });
    }

    // ── Renderizar uma linha ─────────────────────────────────────────────────
    function renderRow(r) {
        var node = r.node;
        var name = escHtml(node[NAME_FIELD] || '—');

        // Guias de indentação
        var indentHtml = r.ancestors.map(function (continuing) {
            return '<span style="display:inline-block;width:20px;height:38px;vertical-align:middle;flex-shrink:0;'
                + (continuing ? 'border-left:1px solid var(--bs-border-color);' : '')
                + '"></span>';
        }).join('');

        // Conector do nó actual
        var connectorHtml = r.depth > 0
            ? '<span style="display:inline-block;width:20px;height:38px;vertical-align:middle;flex-shrink:0;'
                + 'border-left:1px solid var(--bs-border-color);">'
                + '<span style="display:block;width:12px;height:1px;background:var(--bs-border-color);margin-top:19px;"></span>'
            + '</span>'
            : '';

        // Botão toggle ou ponto folha
        var toggleHtml = r.hasC
            ? '<button type="button"'
                + ' onclick="window[\'' + TID + '\'].toggle(' + node.id + ')"'
                + ' style="width:20px;height:20px;border-radius:4px;border:0.5px solid var(--bs-border-color);'
                + 'background:var(--bs-tertiary-bg);display:inline-flex;align-items:center;justify-content:center;'
                + 'cursor:pointer;font-size:11px;line-height:1;color:var(--bs-secondary-color);'
                + 'vertical-align:middle;flex-shrink:0;padding:0;"'
                + ' title="' + (r.isColl ? 'Expandir' : 'Colapsar') + '">'
                + (r.isColl ? '+' : '&minus;')
            + '</button>'
            : '<span style="width:20px;height:20px;display:inline-flex;align-items:center;'
                + 'justify-content:center;vertical-align:middle;flex-shrink:0;">'
                + '<span style="width:5px;height:5px;border-radius:50%;background:var(--bs-border-color);display:block;"></span>'
            + '</span>';

        var iconHtml = ICON_FIELD && node[ICON_FIELD]
            ? '<i class="' + node[ICON_FIELD] + ' me-2" style="font-size:15px;vertical-align:middle;color:var(--bs-secondary-color);"></i>'
            : '';

        var nameTd = '<td>'
            + '<div style="display:flex;align-items:center;min-width:160px;">'
                + indentHtml + connectorHtml
                + '<span style="margin-left:4px;display:inline-flex;align-items:center;gap:6px;">'
                    + toggleHtml + iconHtml
                    + '<span style="font-weight:500;font-size:14px;">' + name + '</span>'
                + '</span>'
            + '</div>'
        + '</td>';

        // Colunas extra
        var extraTds = COLUMNS.map(function (col) {
            var val = node[col.key];
            if (val === undefined || val === null || val === '') return '<td><span class="text-muted">—</span></td>';

            if (col.type === 'badge')    return '<td>' + renderBadge(val) + '</td>';
            if (col.type === 'boolean')  return '<td><span class="badge bg-label-' + (val ? 'success' : 'secondary') + '">' + (val ? 'Sim' : 'Não') + '</span></td>';
            if (col.type === 'truncate') {
                var short = String(val).length > 80 ? String(val).substring(0, 80) + '…' : String(val);
                return '<td><small class="text-muted" title="' + escHtml(String(val)) + '">' + escHtml(short) + '</small></td>';
            }
            return '<td><small class="text-muted">' + escHtml(String(val)) + '</small></td>';
        }).join('');

        // Acções
        var actionsTd = '<td style="text-align:right;">'
            + '<div style="display:flex;gap:4px;justify-content:flex-end;padding-right:4px;">'
        
            // ── Editar ──────────────────────────────────────────────────────────
            + (ON_EDIT
                ? '<button type="button" class="btn btn-sm btn-icon btn-label-primary" title="Editar"'
                    + ' data-tree-action="edit"'
                    + ' data-node-id="' + node.id + '"'
                    + ' data-node=\'' + JSON.stringify(node).replace(/'/g, "&#39;") + '\''
                    + '>'
                    + '<i class="bx bx-edit-alt"></i>'
                  + '</button>'
                : '<a href="' + urlFor(EDIT_BASE, node.id) + '"'
                    + ' class="btn btn-sm btn-icon btn-label-primary" title="Editar">'
                    + '<i class="bx bx-edit-alt"></i>'
                  + '</a>'
            )
            
            // ── Criar filho ─────────────────────────────────────────────────────
            + (ON_CREATE
                ? '<button type="button" class="btn btn-sm btn-icon btn-label-success" title="Criar filho"'
                    + ' data-tree-action="create"'
                    + ' data-node-id="' + node.id + '"'
                    + ' data-node-name="' + name.replace(/"/g, '&quot;') + '"'
                    + '>'
                    + '<i class="bx bx-plus"></i>'
                  + '</button>'
                : '<a href="' + CREATE_URL + '?parent_id=' + node.id + '"'
                    + ' class="btn btn-sm btn-icon btn-label-success" title="Criar filho">'
                    + '<i class="bx bx-plus"></i>'
                  + '</a>'
            )
            
            // ── Eliminar ─────────────────────────────────────────────────────────
            + '<button type="button" class="btn btn-sm btn-icon btn-label-danger" title="Eliminar"'
                + ' data-bs-toggle="modal"'
                + ' data-bs-target="#confirmDeleteModal"'
                + ' data-action="' + urlFor(DESTROY_BASE, node.id).replace(/"/g, '&quot;') + '"'
                + ' data-item-id="' + node.id + '"'
                + ' data-item-name="' + escHtml(node[NAME_FIELD] || '') + '"'
                + '>'
                + '<i class="bx bx-trash"></i>'
            + '</button>'
        
            + '</div>'
        + '</td>';

        return '<tr data-id="' + node.id + '" data-depth="' + r.depth + '">' + nameTd + extraTds + actionsTd + '</tr>';
    }

    var STATUS_MAP = {
        active:    { label: 'Activo',    cls: 'bg-label-success'   },
        inactive:  { label: 'Inactivo',  cls: 'bg-label-danger'    },
        pending:   { label: 'Pendente',  cls: 'bg-label-warning'   },
        draft:     { label: 'Rascunho',  cls: 'bg-label-secondary' },
        published: { label: 'Publicado', cls: 'bg-label-primary'   },
    };
    function renderBadge(val) {
        var s = STATUS_MAP[val] || { label: val, cls: 'bg-label-secondary' };
        return '<span class="badge ' + s.cls + '">' + s.label + '</span>';
    }

    // ── Render principal ─────────────────────────────────────────────────────
    function render() {
        var roots = allNodes.filter(function (n) { return !n[PARENT_FIELD]; });
        var rows  = filterRows(buildRows(roots, 0, []));
        var total = rows.length;
        var pages = Math.max(1, Math.ceil(total / pageLen));
        if (page > pages) page = 1;

        var slice = rows.slice((page - 1) * pageLen, page * pageLen);

        var tbody = document.getElementById(TID + '-body');
        if (!slice.length) {
            tbody.innerHTML = '<tr><td colspan="' + (COLUMNS.length + 2) + '">'
                + '<div class="text-center py-4 text-muted"><i class="bx bx-folder-open fs-4 d-block mb-1"></i>Nenhum nó encontrado</div>'
                + '</td></tr>';
        } else {
            tbody.innerHTML = slice.map(renderRow).join('');
        }

        renderInfo(total, pages);
        renderPager(pages);
    }
    document.getElementById(TID + '-body').addEventListener('click', function (e) {
        var btn = e.target.closest('[data-tree-action]');
        if (!btn) return;
    
        var action = btn.dataset.treeAction;
        var nodeId = btn.dataset.nodeId;
        var name   = btn.dataset.nodeName || '';
    
        if (action === 'edit' && ON_EDIT) {
            var node = JSON.parse(btn.dataset.node);
            window[ON_EDIT](nodeId, node);
        }
    
        if (action === 'create' && ON_CREATE) {
            window[ON_CREATE](nodeId, name);
        }
        // delete já não passa por aqui — usa onclick directo
    });
    function renderInfo(total, pages) {
        var el = document.getElementById(TID + '-info');
        if (!el) return;
        var from = total ? (page - 1) * pageLen + 1 : 0;
        var to   = Math.min(page * pageLen, total);
        el.textContent = total
            ? '· A mostrar ' + from + ' a ' + to + ' de ' + total + ' nós'
            : '· Nenhum registo';
    }

    function renderPager(pages) {
        var ul = document.getElementById(TID + '-pager');
        if (!ul) return;
        ul.innerHTML = '';

        function li(label, p, disabled, active) {
            var item = document.createElement('li');
            item.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
            item.innerHTML = '<a class="page-link" href="#">' + label + '</a>';
            if (!disabled && !active) {
                item.querySelector('a').addEventListener('click', function (e) {
                    e.preventDefault(); page = p; render();
                });
            }
            ul.appendChild(item);
        }

        li('‹', page - 1, page <= 1);
        for (var i = 1; i <= pages; i++) {
            if (i === 1 || i === pages || Math.abs(i - page) <= 1) {
                li(i, i, false, i === page);
            } else if (Math.abs(i - page) === 2) {
                li('…', null, true);
            }
        }
        li('›', page + 1, page >= pages);
    }

    // ── Carregar dados ────────────────────────────────────────────────────────
    function load() {
        fetch(TREE_URL, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                allNodes = data;

                // Aplicar defaultExpand
                allNodes.forEach(function (n) {
                    if (hasChildren(n.id)) collapsed.add(n.id);
                });
                if (DEFAULT_EXP !== 0) {
                    function expandLevel(nodes, depth) {
                        if (DEFAULT_EXP > 0 && depth >= DEFAULT_EXP) return;
                        nodes.forEach(function (n) {
                            collapsed.delete(n.id);
                            expandLevel(getChildren(n.id), depth + 1);
                        });
                    }
                    expandLevel(allNodes.filter(function (n) { return !n[PARENT_FIELD]; }), 0);
                }

                render();
            })
            .catch(function (err) {
                var tbody = document.getElementById(TID + '-body');
                if (tbody) tbody.innerHTML = '<tr><td colspan="' + (COLUMNS.length + 2) + '">'
                    + '<div class="alert alert-danger m-3">Erro ao carregar: ' + err.message + '</div>'
                    + '</td></tr>';
            });
    }

    // ── API pública ──────────────────────────────────────────────────────────
    window[TID] = {
        toggle:      function (id) { collapsed.has(id) ? collapsed.delete(id) : collapsed.add(id); page = 1; render(); },
        expandAll:   function () { collapsed.clear(); page = 1; render(); },
        collapseAll: function () { allNodes.forEach(function (n) { if (hasChildren(n.id)) collapsed.add(n.id); }); page = 1; render(); },
        search:      function (val) { searchVal = val; if (val) collapsed.clear(); page = 1; render(); },
        setLength:   function (val) { pageLen = parseInt(val); page = 1; render(); },
        reload:      function () { load(); },
    };

    load();

})();
</script>
@endpush