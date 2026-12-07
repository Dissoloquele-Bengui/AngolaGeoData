/**
 * Tour — Municípios
 * Rota base: geografia.municipio
 *
 * Cada contexto (index / create / show) é activado pelo botão (?)
 * na página correspondente. NÃO corre automaticamente.
 *
 * Gerado automaticamente — não editar manualmente.
 */

window.SGE            = window.SGE            || {};
window.SGE.onboarding = window.SGE.onboarding || {};

window.SGE.onboarding['geografia.municipio'] = {




  /* ════════════════════════════════════════════════════════════════
   * INDEX
   * ════════════════════════════════════════════════════════════════ */
  index: {
    title:       'Municípios — Guia rápido',
    description: 'Aprenda a navegar e gerir municípios.',
    steps: [

      /* ── Título / acções de página ── */
      {
        element:  '.page-actions, h4.page-title, [data-tour="page-title"], .card-header h5',
        popover: {
          title:       'Municípios',
          description: 'Bem-vindo(a) à gestão de <strong>municípios</strong>.'
                     + ' Aqui pode consultar, filtrar e gerir todos os registos.',
          side:        'bottom',
          align:       'start',
        },
      },

      /* ── Botão criar ── */
      {
        element:  '#btn-create, [data-tour="btn-create"], .btn-create, a[href*="create"]:first-of-type',
        popover: {
          title:       'Criar Município',
          description: 'Clique aqui para registar um(a) novo(a) <strong>município</strong>.'
                     + ' Os campos marcados com <strong>*</strong> são obrigatórios.'
                     ,
          side:        'left',
        },
      },

      /* ── Exportar ── */
      {
        element:  '[data-tour="btn-export"], .btn-export, #btn-export',
        popover: {
          title:       'Exportar',
          description: 'Exporta os registos visíveis para <strong>Excel ou CSV</strong>.'
                     + ' Os filtros activos são respeitados — só exporta o que está na tabela.',
          side:        'left',
        },
      },


      /* ── Tabela de dados ── */
      {
        element:  'table.dataTable, #municipio-table, .dataTables_wrapper, table.table',
        popover: {
          title:       'Lista de Municípios',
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


    ],
  },

  /* ════════════════════════════════════════════════════════════════
   * CREATE / EDIT
   * ════════════════════════════════════════════════════════════════ */
  create: {
    title:       'Criar Município',
    description: 'Guia de preenchimento do formulário.',
    steps: [

      /* ── Introdução ao formulário ── */
      {
        element:  'form, .card form, .form-wrapper',
        popover: {
          title:       'Formulário de Município',
          description: 'Preencha os campos para registar um(a) novo(a) <strong>município</strong>.'
                     + ' Os campos marcados com <strong>*</strong> são obrigatórios:'
                     + ' <strong>Província, Nome</strong>.'
                     ,
          side:        'bottom',
          align:       'start',
        },
      },

      /* ── Campos de relação (selects) ── */
      {
        element:  'select.select2, .select2-container, select[name="it_id_provincia"]',
        popover: {
          title:       'Campos de pesquisa',
          description: 'Os campos <strong>Província</strong>'
                     + ' são campos de pesquisa — comece a escrever para filtrar as opções disponíveis.',
          side:        'right',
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
    title:       'Detalhe — Município',
    description: 'Guia da página de detalhe.',
    steps: [

      /* ── Informação geral ── */
      {
        element:  '.card-header, .card.with-tabs .card-header, h4.card-title',
        popover: {
          title:       'Detalhe de Município',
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