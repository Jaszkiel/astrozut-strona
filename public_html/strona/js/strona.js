// Skrypty wspólne dla wszystkich stron: motyw, tryb nocny, menu, treść z Markdown (z wzorami), galeria, e-mail.
// Strona działa także bez JavaScriptu — wtedy treść jest pokazana jako zwykły tekst.
(function () {
  'use strict';
  var html = document.documentElement;
  var zapisz = function (k, v) { try { if (v === null) localStorage.removeItem(k); else localStorage.setItem(k, v); } catch (e) {} };

  /* ---------- Motyw (auto → jasny → ciemny) i tryb nocny ---------- */
  var NAPISY = { auto: 'auto', light: 'jasny', dark: 'ciemny' };
  var KOLEJNY = { auto: 'light', light: 'dark', dark: 'auto' };
  var napiszMotyw = function () {
    document.querySelectorAll('[data-motyw-napis]').forEach(function (n) { n.textContent = NAPISY[html.dataset.theme || 'auto']; });
  };
  document.querySelectorAll('[data-motyw]').forEach(function (b) {
    b.addEventListener('click', function () {
      var nowy = KOLEJNY[html.dataset.theme || 'auto'];
      if (nowy === 'auto') delete html.dataset.theme; else html.dataset.theme = nowy;
      zapisz('motyw', nowy === 'auto' ? null : nowy);
      napiszMotyw();
    });
  });
  napiszMotyw();
  var noc = document.querySelector('[data-noc]');
  if (noc) {
    var napiszNoc = function () { noc.setAttribute('aria-pressed', String(html.hasAttribute('data-night'))); };
    noc.addEventListener('click', function () {
      if (html.hasAttribute('data-night')) { html.removeAttribute('data-night'); zapisz('noc', null); }
      else { html.setAttribute('data-night', ''); zapisz('noc', '1'); }
      napiszNoc();
    });
    napiszNoc();
  }

  /* ---------- Menu: na szerokim ekranie zawsze rozwinięte ---------- */
  var menu = document.querySelector('.menu');
  if (menu) {
    var szeroki = matchMedia('(min-width: 1100px)');
    var dopasuj = function () { menu.open = szeroki.matches; };
    dopasuj();
    szeroki.addEventListener('change', dopasuj);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && menu.open && !szeroki.matches) { menu.open = false; menu.querySelector('summary').focus(); }
    });
    document.addEventListener('click', function (e) {
      if (menu.open && !szeroki.matches && !menu.contains(e.target)) menu.open = false;
    });
  }

  /* ---------- E-mail: link i przycisk kopiowania ---------- */
  document.querySelectorAll('span.email').forEach(function (s) {
    var adres = s.textContent.trim();
    if (!/^[^\s@]+@[^\s@]+$/.test(adres)) return;
    var a = document.createElement('a');
    a.href = 'mailto:' + adres; a.className = 'email'; if (s.id) a.id = s.id;
    // <wbr> przed „@”: jeśli adres się nie mieści, przeniesie się „@domena”, a nie przypadkowa litera
    var at = adres.indexOf('@');
    a.append(adres.slice(0, at), document.createElement('wbr'), adres.slice(at));
    s.replaceWith(a);
  });
  document.querySelectorAll('[data-kopiuj]').forEach(function (b) {
    if (!navigator.clipboard) return;
    b.hidden = false;
    var status = b.parentElement.querySelector('.kopiuj-status');
    b.addEventListener('click', function () {
      var cel = document.getElementById(b.dataset.kopiuj);
      navigator.clipboard.writeText(cel.textContent.trim()).then(function () {
        if (status) status.textContent = 'Skopiowano adres.';
      }, function () { if (status) status.textContent = 'Nie udało się skopiować — zaznacz adres ręcznie.'; });
    });
  });

  /* ---------- Treść w Markdown ---------- */
  var ZDJ = /\.(jpe?g|png|webp|gif)$/i;
  var katexStan = null; // null — nie ładowano, Promise — ładowanie
  function zaladujKatex() {
    if (katexStan) return katexStan;
    katexStan = new Promise(function (ok, blad) {
      var l = document.createElement('link'); l.rel = 'stylesheet'; l.href = 'strona/lib/katex/katex.min.css'; document.head.appendChild(l);
      var s = document.createElement('script'); s.src = 'strona/lib/katex/katex.min.js'; s.onload = ok; s.onerror = blad; document.head.appendChild(s);
    });
    return katexStan;
  }

  // Wzory chowamy przed parserem Markdown (żeby nie zjadł podkreśleń i gwiazdek), potem wstawiamy z powrotem.
  function wyjmijWzory(tekst) {
    var wzory = [];
    var zamien = function (tex, blok) { wzory.push({ tex: tex, blok: blok }); return 'WZORKATEX' + (wzory.length - 1) + 'X'; };
    // bloki kodu zostawiamy w spokoju
    var kawalki = tekst.split(/(```[\s\S]*?```|`[^`\n]*`)/);
    for (var i = 0; i < kawalki.length; i += 2) {
      kawalki[i] = kawalki[i]
        .replace(/\$\$([\s\S]+?)\$\$/g, function (_, t) { return '\n\n' + zamien(t, true) + '\n\n'; })
        .replace(/\\\[([\s\S]+?)\\\]/g, function (_, t) { return '\n\n' + zamien(t, true) + '\n\n'; })
        .replace(/(^|[^\\$])\$(?!\s)([^$\n]*?[^\s$\\])\$(?!\d)/g, function (_, p, t) { return p + zamien(t, false); })
        .replace(/\\\(([\s\S]+?)\\\)/g, function (_, t) { return zamien(t, false); });
    }
    return { tekst: kawalki.join(''), wzory: wzory };
  }

  function wstawWzory(el, wzory) {
    if (!wzory.length) return;
    var wypelnij = function () {
      var walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
      var wezly = [];
      while (walker.nextNode()) if (walker.currentNode.nodeValue.indexOf('WZORKATEX') !== -1) wezly.push(walker.currentNode);
      wezly.forEach(function (w) {
        var frag = document.createDocumentFragment();
        w.nodeValue.split(/(WZORKATEX\d+X)/).forEach(function (cz) {
          var m = /^WZORKATEX(\d+)X$/.exec(cz);
          if (!m) { if (cz) frag.appendChild(document.createTextNode(cz)); return; }
          var wz = wzory[+m[1]];
          var span = document.createElement(wz.blok ? 'div' : 'span');
          if (window.katex) {
            span.innerHTML = window.katex.renderToString(wz.tex, { displayMode: wz.blok, throwOnError: false, output: 'htmlAndMathml' });
          } else {
            span.textContent = wz.blok ? '$$' + wz.tex + '$$' : '$' + wz.tex + '$';
          }
          frag.appendChild(span);
        });
        // wzór blokowy sam w akapicie — zamiast <p> wstawiamy <div>
        var p = w.parentNode;
        if (p.nodeName === 'P' && p.childNodes.length === 1 && frag.childNodes.length === 1 && frag.firstChild.nodeName === 'DIV') p.replaceWith(frag);
        else w.replaceWith(frag);
      });
      przewijane(el);
    };
    zaladujKatex().then(wypelnij, wypelnij);
  }

  function adresMiniatury(sciezka, w) {
    return 'strona/miniatura.php?plik=' + encodeURIComponent(sciezka.replace(/^tresci\//, '')) + '&w=' + w;
  }

  function wzglednyAdres(a) { return a && !/^([a-z][a-z0-9+.-]*:|\/|#|\?)/i.test(a); }
  function sklej(katalog, a) {
    var czesci = (katalog + a.replace(/^\.\//, '')).split('/'), wynik = [];
    czesci.forEach(function (c) { if (c === '..') wynik.pop(); else if (c !== '.') wynik.push(c); });
    return wynik.join('/');
  }

  function poprawSciezki(el, katalog) {
    el.querySelectorAll('img').forEach(function (img) {
      var src = img.getAttribute('src');
      img.loading = 'lazy'; img.decoding = 'async';
      if (wzglednyAdres(src)) {
        var sc = sklej(katalog, decodeURIComponent(src));
        if (ZDJ.test(sc) && !/\.gif$/i.test(sc)) {
          img.src = adresMiniatury(sc, 1200);
          img.srcset = [800, 1200, 1600].map(function (w) { return adresMiniatury(sc, w) + ' ' + w + 'w'; }).join(', ');
          img.sizes = '(min-width: 760px) 700px, 100vw';
        } else {
          img.src = sc;
        }
      }
      // zdjęcie samo w akapicie z tytułem ![opis](plik.jpg "Podpis") → zdjęcie z podpisem
      var p = img.parentNode;
      if (img.title && p.nodeName === 'P' && p.textContent.trim() === '' && p.querySelectorAll('img').length === 1) {
        var fig = document.createElement('figure'), cap = document.createElement('figcaption');
        cap.textContent = img.title; img.removeAttribute('title');
        fig.appendChild(img); fig.appendChild(cap); p.replaceWith(fig);
      }
    });
    el.querySelectorAll('a[href]').forEach(function (a) {
      var h = a.getAttribute('href');
      // linki do plików (np. PDF) są względem katalogu treści; linki do stron (.php) — bez zmian
      if (wzglednyAdres(h) && /\.[a-z0-9]{2,5}$/i.test(h.split(/[?#]/)[0]) && !/\.php$/i.test(h.split(/[?#]/)[0])) a.setAttribute('href', sklej(katalog, h));
    });
  }

  // Szerokie tabele, kod i wzory przewijają się w poziomie — wtedy muszą dać się przewinąć z klawiatury.
  function przewijane(el) {
    el.querySelectorAll('table, pre, .katex-display').forEach(function (n) {
      var box = n.classList.contains('katex-display') ? n : n;
      if (box.scrollWidth > box.clientWidth + 1) {
        box.tabIndex = 0;
        if (!box.hasAttribute('role')) { box.setAttribute('role', 'region'); box.setAttribute('aria-label', n.nodeName === 'TABLE' ? 'Tabela (przewijana)' : 'Przewijany fragment'); }
      } else if (box.getAttribute('role') === 'region') {
        box.removeAttribute('tabindex'); box.removeAttribute('role'); box.removeAttribute('aria-label');
      }
    });
  }

  var bloki = document.querySelectorAll('[data-md]');
  if (bloki.length && window.marked && window.DOMPurify) {
    bloki.forEach(function (el) {
      var zrodlo = el.querySelector('.md-zrodlo');
      if (!zrodlo) return;
      try {
        var w = wyjmijWzory(zrodlo.textContent);
        var kod = window.marked.parse(w.tekst, { gfm: true, breaks: true });
        el.innerHTML = window.DOMPurify.sanitize(kod);
        poprawSciezki(el, el.dataset.obrazki || 'tresci/');
        wstawWzory(el, w.wzory);
        przewijane(el);
      } catch (e) { /* zostaje zwykły tekst */ }
    });
    var czasRozm;
    window.addEventListener('resize', function () {
      clearTimeout(czasRozm);
      czasRozm = setTimeout(function () { bloki.forEach(przewijane); }, 200);
    });
  }

  /* ---------- Galeria: powiększenie zdjęcia ---------- */
  var galeria = document.querySelector('[data-galeria]');
  var okno = document.querySelector('dialog.podglad');
  if (galeria && okno && typeof okno.showModal === 'function') {
    var linki = Array.prototype.slice.call(galeria.querySelectorAll('a.zdjecie'));
    var duze = okno.querySelector('img'), podpis = okno.querySelector('.podglad-podpis'), nr = 0;
    var pokaz = function (i) {
      nr = (i + linki.length) % linki.length;
      var a = linki[nr], mini = a.querySelector('img'), cap = a.parentNode.querySelector('figcaption');
      duze.src = a.dataset.duze || a.href; duze.alt = mini.alt;
      podpis.replaceChildren();
      if (cap) Array.prototype.forEach.call(cap.children, function (c) { podpis.appendChild(c.cloneNode(true)); });
      var orig = document.createElement('a'); orig.href = a.href; orig.textContent = 'Pełny rozmiar';
      podpis.appendChild(orig);
    };
    linki.forEach(function (a, i) {
      a.addEventListener('click', function (e) { e.preventDefault(); pokaz(i); okno.showModal(); });
    });
    okno.querySelector('[data-poprzednie]').addEventListener('click', function () { pokaz(nr - 1); });
    okno.querySelector('[data-nastepne]').addEventListener('click', function () { pokaz(nr + 1); });
    okno.querySelector('[data-zamknij]').addEventListener('click', function () { okno.close(); });
    okno.addEventListener('click', function (e) { if (e.target === okno) okno.close(); });
    okno.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') pokaz(nr - 1);
      else if (e.key === 'ArrowRight') pokaz(nr + 1);
    });
    if (linki.length < 2) { okno.querySelector('[data-poprzednie]').hidden = true; okno.querySelector('[data-nastepne]').hidden = true; }
  }
})();
