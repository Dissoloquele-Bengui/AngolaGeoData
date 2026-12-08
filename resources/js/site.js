// AngolaGeoData — site público (tema, realce de JSON, copiar, experimentar).

const raiz = document.documentElement;

// ── Tema escuro / claro ─────────────────────────────────────────────────
document.querySelectorAll('[data-alternar-tema]').forEach((botao) => {
    botao.addEventListener('click', () => {
        const claro = raiz.dataset.tema !== 'claro';
        if (claro) raiz.dataset.tema = 'claro';
        else delete raiz.dataset.tema;
        localStorage.setItem('agd-tema', claro ? 'claro' : 'escuro');
        botao.setAttribute('aria-pressed', String(claro));
    });
});

// ── Menu do cabeçalho (telemóvel) ───────────────────────────────────────
const botaoMenu = document.querySelector('[data-alternar-menu]');
const menu = document.getElementById('menu-principal');
if (botaoMenu && menu) {
    const definir = (aberto) => {
        menu.classList.toggle('aberto', aberto);
        botaoMenu.setAttribute('aria-expanded', String(aberto));
        botaoMenu.setAttribute('aria-label', aberto ? 'Fechar o menu' : 'Abrir o menu');
    };
    botaoMenu.addEventListener('click', () => definir(!menu.classList.contains('aberto')));
    menu.addEventListener('click', (e) => e.target.closest('a') && definir(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && menu.classList.contains('aberto')) {
            definir(false);
            botaoMenu.focus();
        }
    });
    document.addEventListener('click', (e) => {
        if (menu.classList.contains('aberto') && !menu.contains(e.target) && !botaoMenu.contains(e.target)) definir(false);
    });
}

// ── Realce de JSON (chaves em teal, textos em âmbar) ────────────────────
const escapar = (t) => t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

export function realcar(json) {
    return escapar(json).replace(
        /("(?:\\u[a-fA-F0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(?:true|false|null)\b|-?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?)/g,
        (m) => {
            let classe = 'j-numero';
            if (m.startsWith('"')) classe = m.trimEnd().endsWith(':') ? 'j-chave' : 'j-texto';
            else if (/true|false|null/.test(m)) classe = 'j-literal';
            return `<span class="${classe}">${m}</span>`;
        },
    );
}

document.querySelectorAll('pre[data-json]').forEach((pre) => {
    pre.innerHTML = realcar(pre.textContent);
});

// ── Copiar ──────────────────────────────────────────────────────────────
document.querySelectorAll('[data-copiar]').forEach((botao) => {
    botao.addEventListener('click', async () => {
        const alvo = document.getElementById(botao.dataset.copiar);
        try {
            await navigator.clipboard.writeText(alvo.textContent.trim());
            botao.textContent = 'Copiado';
        } catch {
            botao.textContent = 'Erro';
        }
        setTimeout(() => (botao.textContent = 'Copiar'), 1600);
    });
});

// ── Experimentar: chama a API a partir do browser ───────────────────────
document.querySelectorAll('[data-experimentar]').forEach((botao) => {
    botao.addEventListener('click', async () => {
        const url = botao.dataset.experimentar;
        const destino = document.getElementById(botao.dataset.destino);
        const estado = document.getElementById(botao.dataset.estado);
        botao.disabled = true;
        estado.textContent = 'A pedir…';
        const inicio = performance.now();
        try {
            const resposta = await fetch(url, { headers: { Accept: 'application/json' } });
            const ms = Math.round(performance.now() - inicio);
            const dados = await resposta.json();
            destino.innerHTML = realcar(JSON.stringify(dados, null, 2));
            estado.innerHTML = `<span class="${resposta.ok ? 'ok' : 'erro'}">${resposta.status} ${escapar(resposta.statusText || '')}</span> · ${ms} ms · resposta real da API`;
        } catch (e) {
            estado.innerHTML = `<span class="erro">Falhou</span> · ${escapar(String(e.message || e))}`;
        } finally {
            botao.disabled = false;
        }
    });
});

// ── Índice da documentação: marca a secção visível ──────────────────────
const ligacoes = new Map(
    [...document.querySelectorAll('.docs-indice a[href^="#"]')].map((a) => [a.getAttribute('href').slice(1), a]),
);
if (ligacoes.size && 'IntersectionObserver' in window) {
    const observador = new IntersectionObserver(
        (entradas) => {
            entradas.forEach((e) => {
                if (!e.isIntersecting) return;
                ligacoes.forEach((a) => a.classList.remove('activo'));
                const activo = ligacoes.get(e.target.id);
                if (!activo) return;
                activo.classList.add('activo');
                // No telemóvel o índice é uma barra horizontal: mantém a secção à vista.
                const barra = activo.parentElement;
                if (barra.scrollWidth > barra.clientWidth) {
                    barra.scrollTo({ left: activo.offsetLeft - barra.clientWidth / 2 + activo.offsetWidth / 2, behavior: 'smooth' });
                }
            });
        },
        { rootMargin: '-90px 0px -70% 0px' },
    );
    ligacoes.forEach((_, id) => {
        const alvo = document.getElementById(id);
        if (alvo) observador.observe(alvo);
    });
}
