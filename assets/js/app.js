/* ==========================================================================
   app.js — script único, carregado com `defer` em todas as páginas.
   Cada bloco checa se seus elementos existem antes de rodar.
   ========================================================================== */
(function () {
  'use strict';

  document.documentElement.classList.remove('sem-js');

  /* ---------------------------------------------- 1. Marcar página atual */
  function marcarMenu() {
    var atual = location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.menu a:not(.marca)').forEach(function (link) {
      var alvo = link.getAttribute('href');
      if (alvo === atual) link.setAttribute('aria-current', 'page');
    });
  }

  /* -------------------------- 2. Revelar elementos conforme entram na tela */
  function revelar() {
    var alvos = document.querySelectorAll('[data-revelar]');
    if (!alvos.length) return;

    var reduzido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduzido || !('IntersectionObserver' in window)) {
      alvos.forEach(function (el) { el.classList.add('visivel'); });
      return;
    }

    var observador = new IntersectionObserver(function (entradas) {
      entradas.forEach(function (entrada) {
        if (!entrada.isIntersecting) return;
        entrada.target.classList.add('visivel');
        observador.unobserve(entrada.target); // anima uma vez só
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });

    // O atraso em cascata sai do índice, não de nove setTimeout escritos à mão
    alvos.forEach(function (el, i) {
      el.style.setProperty('--atraso', Math.min(i * 90, 540) + 'ms');
      observador.observe(el);
    });
  }

  /* ----------------------------------- 3. Glossário ancorado e acessível */
  function glossario() {
    var termos = document.querySelectorAll('[data-glossario]');
    if (!termos.length) return;

    var aberto = null;

    function fechar(caixa) {
      if (!caixa) return;
      caixa.classList.remove('visivel');
      var t = setTimeout(function () { caixa.hidden = true; }, 200);
      caixa.dataset.timer = String(t);
      if (aberto === caixa) aberto = null;
    }

    function abrir(termo) {
      var caixa = document.getElementById(termo.dataset.glossario);
      if (!caixa) return;
      if (aberto && aberto !== caixa) fechar(aberto);
      clearTimeout(Number(caixa.dataset.timer));

      caixa.hidden = false;
      var r = termo.getBoundingClientRect();
      var largura = caixa.offsetWidth;
      // Trava a caixa dentro da viewport em vez de deixá-la vazar pela direita
      var x = Math.min(r.left + window.scrollX, window.scrollX + document.documentElement.clientWidth - largura - 16);
      caixa.style.left = Math.max(window.scrollX + 16, x) + 'px';
      caixa.style.top = r.bottom + window.scrollY + 10 + 'px';

      requestAnimationFrame(function () { caixa.classList.add('visivel'); });
      aberto = caixa;
    }

    termos.forEach(function (termo) {
      termo.setAttribute('aria-describedby', termo.dataset.glossario);
      // mouse e teclado: quem navega com Tab também vê a definição
      termo.addEventListener('mouseenter', function () { abrir(termo); });
      termo.addEventListener('focus', function () { abrir(termo); });
      termo.addEventListener('mouseleave', function () { fechar(document.getElementById(termo.dataset.glossario)); });
      termo.addEventListener('blur', function () { fechar(document.getElementById(termo.dataset.glossario)); });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') fechar(aberto);
    });
    window.addEventListener('resize', function () { fechar(aberto); });
  }

  /* ------------------------------------------- 4. Botão de download/loja */
  function download() {
    var botao = document.querySelector('[data-download]');
    if (!botao) return;
    botao.addEventListener('click', function () {
      // noopener/noreferrer: a aba aberta não ganha acesso a window.opener
      window.open(botao.dataset.download, '_blank', 'noopener,noreferrer');
    });
  }

  /* -------------------- 5. Recado de erro/sucesso vindo da querystring */
  function recadoDoFormulario() {
    var caixa = document.getElementById('recado');
    if (!caixa) return;
    var estado = new URLSearchParams(location.search).get('estado');
    if (estado === 'erro') {
      caixa.textContent = 'Não deu para salvar seu cadastro. Confira os campos e envie de novo.';
      caixa.hidden = false;
    }
  }

  /* --------------------------- 6. Cards de personagens: virar (flip 3D) */
  function flipCards() {
    var botoes = document.querySelectorAll('.ficha__flip');
    if (!botoes.length) return;

    botoes.forEach(function (botao) {
      var card = botao.closest('.ficha');
      botao.addEventListener('click', function () {
        var virado = card.classList.toggle('ficha--virada');
        botao.setAttribute('aria-expanded', virado ? 'true' : 'false');
      });
      // Esc desvira o card em foco
      botao.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && card.classList.contains('ficha--virada')) {
          card.classList.remove('ficha--virada');
          botao.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  /* --------------- 7. Fallback: some com a foto quebrada e mostra a runa */
  function fotosFicha() {
    var fotos = document.querySelectorAll('.ficha__foto');
    if (!fotos.length) return;

    fotos.forEach(function (img) {
      function falhar() { img.classList.add('ficha__foto--falhou'); }
      img.addEventListener('error', falhar);
      // Imagem que já falhou (ex.: veio do cache) antes do listener entrar
      if (img.complete && img.naturalWidth === 0) falhar();
    });
  }

  marcarMenu();
  revelar();
  glossario();
  download();
  recadoDoFormulario();
  flipCards();
  fotosFicha();
})();
