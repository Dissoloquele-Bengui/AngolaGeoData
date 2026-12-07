/**
 * Tour — Papéis
 * Rota base: sistema.role
 *
 * Cada contexto (index / create / show) é activado pelo botão (?)
 * na página correspondente. NÃO corre automaticamente.
 *
 * Gerado automaticamente — não editar manualmente.
 */

window.SGE            = window.SGE            || {};
window.SGE.onboarding = window.SGE.onboarding || {};

window.SGE.onboarding['sistema.role'] = {




  /* ════════════════════════════════════════════════════════════════
   * INDEX
   * ════════════════════════════════════════════════════════════════ */
  index: {
    title:       'Papéis — Guia rápido',
    description: 'Aprenda a navegar e gerir papéis.',
    steps: [

      /* ── Título / acções de página ── */
      {
        element:  '.page-actions, h4.page-title, [data-tour="page-title"], .card-header h5',
        popover: {
          title:       'Papéis',
          description: 'Bem-vindo(a) à gestão de <strong>papéis</strong>.'
                     + ' Aqui pode consultar, filtrar e gerir todos os registos.',
          side:        'bottom',
          align:       'start',
        },
      },

      /* ── Botão criar ── */
      {
        element:  '#btn-create, [data-tour="btn-create"], .btn-create, a[href*="create"]:first-of-type',
        popover: {
          title:       'Criar Papel',
          description: 'Clique aqui para registar um(a) novo(a) <strong>papel</strong>.'
                     + ' Os campos marcados com <strong>*</strong> são obrigatórios.'
                     ,
          side:        'left',
        },
      },



      /* ── Tabela de dados ── */
      {
        element:  'table.dataTable, #role-table, .dataTables_wrapper, table.table',
        popover: {
          title:       'Lista de Papéis',
          description: 'A tabela mostra todos os registos de forma paginada.'
                     + ' <ul style="margin:6px 0 0 16px; padding:0">'
                     + '<li>Use a caixa de <strong>pesquisa</strong> para filtrar em tempo real.</li>'
                     + '<li>Clique num <strong>cabeçalho de coluna</strong> para ordenar.</li>'
                     + '<li>Use os <strong>botões de paginação</strong> no rodapé.</li>'
                     + '</ul>',
          side:        'top',
          align:       'start',
        },
      },


      /* ── Coluna de acções ── */
      {
        element:  'table.dataTable td:last-child, table.table td:last-child, td.actions, .table-actions',
        popover: {
          title:       'Acções por registo',
          description: 'Cada linha tem botões de acção:'
                     + ' <ul style="margin:6px 0 0 16px; padding:0">'
                     + '<li><i class="bx bx-show"></i> <strong>Ver</strong> — abre o detalhe completo</li>'
                     + '<li><i class="bx bx-edit"></i> <strong>Editar</strong> — abre o formulário de edição</li>'
                     + '<li><i class="bx bx-trash"></i> <strong>Eliminar</strong> — move para o lixo (reversível)</li>'
                     + '</ul>',
          side:        'left',
        },
      },

      /* ── Arrastar para reordenar ── */
      {
        element:  '.sort-handle, [data-sortable], td.sort-handle',
        popover: {
          title:       'Reordenar',
          description: 'Arraste uma linha pelo ícone <strong>⠿</strong> para alterar a sua posição.'
                     + ' A ordem é guardada automaticamente.',
          side:        'right',
        },
      },

    ],
  },

  /* ════════════════════════════════════════════════════════════════
   * CREATE / EDIT
   * ════════════════════════════════════════════════════════════════ */
  create: {
    title:       'Criar Papel',
    description: 'Guia de preenchimento do formulário.',
    steps: [

      /* ── Introdução ao formulário ── */
      {
        element:  'form, .card form, .form-wrapper',
        popover: {
          title:       'Formulário de Papel',
          description: 'Preencha os campos para registar um(a) novo(a) <strong>papel</strong>.'
                     + ' Os campos marcados com <strong>*</strong> são obrigatórios:'
                     + ' <strong>Nome</strong>.'
                     ,
          side:        'bottom',
          align:       'start',
        },
      },





      /* ── Botão de submissão ── */
      {
        element:  'button[type="submit"], [data-tour="btn-submit"], .btn-submit, form .btn-primary',
        popover: {
          title:       'Guardar',
          description: 'Clique para guardar o registo.'
                     + ' Se existirem erros de validação, serão destacados em vermelho nos campos correspondentes.',
          side:        'top',
          align:       'end',
        },
      },

    ],
  },

  /* ════════════════════════════════════════════════════════════════
   * SHOW
   * ════════════════════════════════════════════════════════════════ */
  show: {
    title:       'Detalhe — Papel',
    description: 'Guia da página de detalhe.',
    steps: [

      /* ── Informação geral ── */
      {
        element:  '.card-header, .card.with-tabs .card-header, h4.card-title',
        popover: {
          title:       'Detalhe de Papel',
          description: 'Esta página mostra toda a informação do registo.'
                     ,
          side:        'bottom',
          align:       'start',
        },
      },



      /* ── Botões de editar / eliminar ── */
      {
        element:  '[data-tour="record-actions"], .data-card-actions, .card-footer .btn, .btn-edit',
        popover: {
          title:       'Acções do registo',
          description: '<ul style="margin:4px 0 0 16px; padding:0">'
                     + '<li><strong>Editar</strong> — altera os dados do registo</li>'
                     + '<li><strong>Eliminar</strong> — move para o lixo (pode ser restaurado)</li>'
                     + '<li><strong>Voltar</strong> — regressa à listagem</li>'
                     + '</ul>',
          side:        'top',
        },
      },






    ],
  },

};