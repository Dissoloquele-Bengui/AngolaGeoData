/**
 * SGE Onboarding — Motor Driver.js
 *
 * IMPORTANTE: O tour NÃO inicia automaticamente.
 * É sempre activado pelo utilizador via botão de ajuda (?) no header.
 *
 * API pública:
 *   SGE.tours.start(route, context)   — inicia o tour
 *   SGE.tours.reset(route, context)   — remove flag "já visto"
 *   SGE.tours.resetAll()              — remove todos os flags
 *
 * Gerado automaticamente — não editar manualmente.
 */

(function () {
  'use strict';

  window.SGE       = window.SGE       || {};
  window.SGE.tours = window.SGE.tours || {};

  /* ── Chave de localStorage ────────────────────────────────────────────── */
  function _key(route, context) {
    return 'sge_tour__' + route.replace(/\./g, '_') + '__' + context;
  }

  /* ── Filtrar steps cujo elemento não existe na DOM ───────────────────── */
  function _stepsValidos(steps) {
    return (steps || []).filter(function (s) {
      if (!s.element) return true;
      return !!document.querySelector(s.element);
    });
  }

  /* ── Iniciar tour ─────────────────────────────────────────────────────── */
  window.SGE.tours.start = function (route, context) {
    var config = (window.SGE.onboarding || {})[route];
    if (!config) {
      console.warn('[SGE Tour] Configuração não encontrada:', route);
      return;
    }
    var ctx = config[context];
    if (!ctx || !ctx.steps || ctx.steps.length === 0) {
      console.warn('[SGE Tour] Contexto sem steps:', route, '/', context);
      return;
    }

    var steps = _stepsValidos(ctx.steps);
    if (steps.length === 0) {
      console.warn('[SGE Tour] Nenhum elemento encontrado na página para:', route, '/', context);
      return;
    }

    var driverFn = (window.driver && window.driver.js && window.driver.js.driver)
                    ? window.driver.js.driver
                    : window.driver;

    if (typeof driverFn !== 'function') {
      console.error('[SGE Tour] Driver.js não foi carregado.');
      return;
    }

    var tour = driverFn({
      showProgress:     true,
      showButtons:      ['next', 'previous', 'close'],
      nextBtnText:      'Seguinte →',
      prevBtnText:      '← Anterior',
      doneBtnText:      'Concluir ✓',
      progressText:     'Passo  de ',
      popoverClass:     'sge-tour-popover',
      allowClose:       true,
      overlayOpacity:   0.4,
      stagePadding:     6,
      animate:          true,
      onDestroyStarted: function () {
        tour.destroy();
        /* Marcar como visto apenas ao concluir ou fechar */
        try { localStorage.setItem(_key(route, context), '1'); } catch (e) {}
      },
      steps: steps,
    });

    tour.drive();
  };

  /* ── Verificar se já foi visto ────────────────────────────────────────── */
  window.SGE.tours.wasSeen = function (route, context) {
    try { return localStorage.getItem(_key(route, context)) === '1'; } catch (e) { return false; }
  };

  /* ── Reset de um tour específico ─────────────────────────────────────── */
  window.SGE.tours.reset = function (route, context) {
    try { localStorage.removeItem(_key(route, context)); } catch (e) {}
  };

  /* ── Reset de todos os tours ─────────────────────────────────────────── */
  window.SGE.tours.resetAll = function () {
    try {
      Object.keys(localStorage)
        .filter(function (k) { return k.startsWith('sge_tour__'); })
        .forEach(function (k) { localStorage.removeItem(k); });
    } catch (e) {}
  };

  /* ── Mapa de rotas disponíveis (para botão de ajuda global) ──────────── */
  window.SGE.tourRoutes = {
    'sistema.role': {
      label:    'Papéis',
      contexts: ['index'],
    },
    'geografia.provincia': {
      label:    'Províncias',
      contexts: ['index', 'create', 'show'],
    },
    'sistema.user': {
      label:    'Utilizadores',
      contexts: ['index', 'create', 'show'],
    },
    'geografia.municipio': {
      label:    'Municípios',
      contexts: ['index', 'create', 'show'],
    },
    'geografia.governador': {
      label:    'Governadores',
      contexts: ['index', 'create', 'show'],
    },
    'geografia.vice_governador': {
      label:    'Vice-Governadores',
      contexts: ['index', 'create', 'show'],
    },
    'geografia.comuna': {
      label:    'Comunas',
      contexts: ['index', 'create', 'show'],
    },
    'geografia.distrito': {
      label:    'Distritos',
      contexts: ['index', 'create', 'show'],
    },
  };

  /* ── Inicializar botão de ajuda (?) no header quando a DOM estiver pronta ── */
  document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('btn-tour-help');
    if (!btn) return;

    btn.addEventListener('click', function () {
      var route   = btn.dataset.tourRoute;
      var context = btn.dataset.tourContext;
      if (!route || !context) return;

      /* Mostrar badge "Novo" se nunca visto */
      window.SGE.tours.start(route, context);
    });

    /* Mostrar badge visual se o tour nunca foi visto */
    var route   = btn.dataset.tourRoute;
    var context = btn.dataset.tourContext;
    if (route && context && !window.SGE.tours.wasSeen(route, context)) {
      var badge = document.createElement('span');
      badge.className   = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger';
      badge.style.fontSize = '0.6rem';
      badge.textContent = 'Novo';
      btn.style.position = 'relative';
      btn.appendChild(badge);
    }
  });

}());