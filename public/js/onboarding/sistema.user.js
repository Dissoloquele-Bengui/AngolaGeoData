/**
 * Tour — Utilizadores
 * Rota base: sistema.user
 *
 * Cada contexto (index / create / show) é activado pelo botão (?)
 * na página correspondente. NÃO corre automaticamente.
 *
 * Gerado automaticamente — não editar manualmente.
 */

window.SGE            = window.SGE            || {};
window.SGE.onboarding = window.SGE.onboarding || {};

window.SGE.onboarding['sistema.user'] = {




  /* ════════════════════════════════════════════════════════════════
   * INDEX
   * ════════════════════════════════════════════════════════════════ */
  index: {
    title:       'Utilizadores — Guia rápido',
    description: 'Aprenda a navegar e gerir utilizadores.',
    steps: [

      /* ── Título / acções de página ── */
      {
        element:  '.page-actions, h4.page-title, [data-tour="page-title"], .card-header h5',
        popover: {
          title:       'Utilizadores',
          description: 'Bem-vindo(a) à gestão de <strong>utilizadores</strong>.'
                     + ' Aqui pode consultar, filtrar e gerir todos os registos.',
          side:        'bottom',
          align:       'start',
        },
      },

      /* ── Botão criar ── */
      {
        element:  '#btn-create, [data-tour="btn-create"], .btn-create, a[href*="create"]:first-of-type',
        popover: {
          title:       'Criar Utilizador',
          description: 'Clique aqui para registar um(a) novo(a) <strong>utilizador</strong>.'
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
        element:  'table.dataTable, #user-table, .dataTables_wrapper, table.table',
        popover: {
          title:       'Lista de Utilizadores',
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
    title:       'Criar Utilizador',
    description: 'Guia de preenchimento do formulário.',
    steps: [

      /* ── Introdução ao formulário ── */
      {
        element:  'form, .card form, .form-wrapper',
        popover: {
          title:       'Formulário de Utilizador',
          description: 'Preencha os campos para registar um(a) novo(a) <strong>utilizador</strong>.'
                     + ' Os campos marcados com <strong>*</strong> são obrigatórios:'
                     + ' <strong>Nome, Email, Password, Estado</strong>.'
                     ,
          side:        'bottom',
          align:       'start',
        },
      },

      /* ── Campos de relação (selects) ── */
      {
        element:  'select.select2, .select2-container, select[name="it_id_role"]',
        popover: {
          title:       'Campos de pesquisa',
          description: 'Os campos <strong>Papel</strong>'
                     + ' são campos de pesquisa — comece a escrever para filtrar as opções disponíveis.',
          side:        'right',
        },
      },

      /* ── Campos enum ── */
      {
        element:  'select[name="en_status"], .select-status',
        popover: {
          title:       'Estado',
          description: 'Seleccione uma das opções disponíveis:'
                     + ' <strong>active, suspended, pending</strong>.',
          side:        'right',
        },
      },

      /* ── Upload de ficheiros ── */
      {
        element:  'input[type="file"], .dropzone, [data-tour="file-upload"]',
        popover: {
          title:       'Upload de Fotografia',
          description: 'Clique ou arraste um ficheiro para fazer o upload.'
                     + ' Formatos aceites dependem do campo. O tamanho máximo é definido nas configurações do servidor.',
          side:        'top',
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
    title:       'Detalhe — Utilizador',
    description: 'Guia da página de detalhe.',
    steps: [

      /* ── Informação geral ── */
      {
        element:  '.card-header, .card.with-tabs .card-header, h4.card-title',
        popover: {
          title:       'Detalhe de Utilizador',
          description: 'Esta página mostra toda a informação do registo.'
                     + ' Use as <strong>tabs</strong> no topo do cartão para navegar entre'
                     + ' <strong>Histórico, Média</strong> e a informação principal.'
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


      /* ── Tab Histórico ── */
      {
        element:  '[href="#tab-historico"], [data-bs-target="#tab-historico"], li a[data-tab="historico"]',
        popover: {
          title:       'Tab: Histórico de alterações',
          description: 'Registo detalhado de <strong>todas as edições</strong> feitas neste registo.'
                     + ' Para cada alteração é mostrado: utilizador, data/hora e os valores antes e depois.',
          side:        'bottom',
        },
      },


      /* ── Tab Média ── */
      {
        element:  '[href="#tab-media"], [data-bs-target="#tab-media"], li a[data-tab="media"]',
        popover: {
          title:       'Tab: Ficheiros',
          description: 'Faça upload de <strong>documentos ou imagens</strong> relacionados com este registo.'
                     + ' Pode reordenar os ficheiros arrastando e eliminá-los individualmente.',
          side:        'bottom',
        },
      },


    ],
  },

};