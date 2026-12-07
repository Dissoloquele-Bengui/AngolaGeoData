/**
 * Tour — Módulos singleton (Dashboards, Relatórios)
 *
 * Ao contrário de tour.js.j2 (gerado por entidade, num loop), estes tours
 * são gerados a partir de `dashboards` e `reports` — ambos LISTAS no
 * contexto (um projecto pode ter mais do que um dashboard). Cada dashboard
 * gera a sua própria chave `dashboard.{{ dash.slug }}`, para não colidir
 * quando há vários.
 * O Calendário NÃO está aqui: é uma vista alternativa por entidade
 * (mesmo padrão de map/cards/kanban), gerada em tour.js.j2.
 *
 * NOTA: assume-se que cada entrada de `dashboards` tem um campo `slug`
 * único — confirmar contra o retorno real de construir_contexto_dashboard().
 *
 * CONTRATO: seletores exclusivamente [data-tour="..."].
 *
 * Gerado automaticamente — não editar manualmente.
 */

window.SGE            = window.SGE            || {};
window.SGE.onboarding = window.SGE.onboarding || {};


/* ════════════════════════════════════════════════════════════════
 * DASHBOARD — dashboard_geral
 * ════════════════════════════════════════════════════════════════ */

window.SGE.onboarding['dashboard.'] = {
  default: {
    title:       'dashboard_geral — Guia rápido',
    description: 'Aprenda a interpretar os indicadores e gráficos.',
    steps: [

      {
        element: '[data-tour="kpi-section"]',
        popover: { title: 'Indicadores-chave', description: 'Resumo dos principais números do negócio, com a variação face ao período anterior.', side: 'bottom', align: 'start' },
      },
      {
        element: '[data-tour="kpi-card"]',
        popover: { title: 'Cartão de indicador', description: 'O valor principal e, quando disponível, a seta/percentagem de variação face ao período anterior.', side: 'bottom' },
      },



    ],
  },
};

