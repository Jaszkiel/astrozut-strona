// Mapa nieba i pas „Niebo dziś”. Wymaga strona/lib/astronomy.min.js (globalny obiekt Astronomy)
// i danych strona/dane/niebo.json. Miejsce obserwacji pochodzi z tresci/ustawienia.txt (atrybuty data-lat, data-lon).
(function () {
  'use strict';
  var A = window.Astronomy;
  if (!A) return;

  var D = Math.PI / 180;
  var STREFA = 'Europe/Warsaw';
  var NAZWY = { Mercury: 'Merkury', Venus: 'Wenus', Mars: 'Mars', Jupiter: 'Jowisz', Saturn: 'Saturn', Moon: 'Księżyc' };
  var KIERUNKI = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
  var godzina = new Intl.DateTimeFormat('pl-PL', { hour: '2-digit', minute: '2-digit', timeZone: STREFA });
  var dzienGodzina = new Intl.DateTimeFormat('pl-PL', { weekday: 'short', hour: '2-digit', minute: '2-digit', timeZone: STREFA });
  var dataDluga = new Intl.DateTimeFormat('pl-PL', { day: 'numeric', month: 'long', timeZone: STREFA });
  var css = function (n) { return getComputedStyle(document.documentElement).getPropertyValue(n).trim(); };
  var przecinek = function (x) { return x.toFixed(1).replace('.', ','); };

  /* ---------- Niebo dziś ---------- */
  var dzis = document.querySelector('.niebo-dzis');
  if (dzis) {
    try {
      var obs0 = new A.Observer(+dzis.dataset.lat, +dzis.dataset.lon, 0);
      var teraz = new Date();
      var start = A.MakeTime(new Date(teraz.getTime() - 6 * 3600e3));
      var kiedy = function (t) { return t ? godzina.format(t.date) : '—'; };
      var ustaw = function (p, v) { var n = dzis.querySelector('[data-p="' + p + '"]'); if (n) n.textContent = v; };
      ustaw('zachod', kiedy(A.SearchRiseSet(A.Body.Sun, obs0, -1, start, 2)));
      ustaw('ciemnosc', kiedy(A.SearchAltitude(A.Body.Sun, obs0, -1, start, 2, -18)));
      var t0 = A.MakeTime(teraz);
      var ulamek = A.Illumination(A.Body.Moon, t0).phase_fraction;
      var przybywa = A.MoonPhase(t0) < 180;
      ustaw('ksiezyc', Math.round(ulamek * 100) + '% tarczy, ' + (przybywa ? 'przybywa' : 'ubywa') + ' · wschód ' + kiedy(A.SearchRiseSet(A.Body.Moon, obs0, +1, start, 2)));
      dzis.querySelector('[data-p="faza"]').setAttribute('d', sciezkaKsiezyca(ulamek, przybywa));
      // planety godzinę po zmierzchu cywilnym
      var cywilny = A.SearchAltitude(A.Body.Sun, obs0, -1, start, 2, -6);
      var tw = A.MakeTime(new Date((cywilny ? cywilny.date : teraz).getTime() + 3600e3));
      var planety = [];
      ['Mercury', 'Venus', 'Mars', 'Jupiter', 'Saturn'].forEach(function (b) {
        var eq = A.Equator(A.Body[b], tw, obs0, true, true);
        var hor = A.Horizon(tw, obs0, eq.ra, eq.dec, 'normal');
        if (hor.altitude > 5) planety.push({ n: NAZWY[b], k: KIERUNKI[Math.round(hor.azimuth / 45) % 8], m: A.Illumination(A.Body[b], tw).mag });
      });
      planety.sort(function (a, b) { return a.m - b.m; });
      ustaw('planety', planety.length ? planety.map(function (p) { return p.n + ' (' + p.k + ')'; }).join(', ') : 'żadnych wysoko nad horyzontem');
      var q = A.SearchMoonQuarter(t0);
      while (q.quarter !== 2) q = A.NextMoonQuarter(q);
      ustaw('pelnia', dataDluga.format(q.time.date));
      dzis.hidden = false;
    } catch (e) { /* bez pasa — strona działa dalej */ }
  }

  function sciezkaKsiezyca(f, przybywa) {
    var r = 20, k = 1 - 2 * f, rx = Math.abs(k) * r;
    var zew = przybywa ? 1 : 0;
    var wew = k > 0 ? (przybywa ? 0 : 1) : (przybywa ? 1 : 0);
    return 'M0 ' + -r + ' A' + r + ' ' + r + ' 0 0 ' + zew + ' 0 ' + r + ' A' + rx.toFixed(2) + ' ' + r + ' 0 0 ' + wew + ' 0 ' + -r + 'Z';
  }

  /* ---------- Mapa nieba ---------- */
  var root = document.querySelector('.niebo');
  if (!root) return;
  var lat = +root.dataset.lat, lon = +root.dataset.lon;
  var obs = new A.Observer(lat, lon, 0);
  var canvas = root.querySelector('canvas');
  var ctx = canvas.getContext('2d');
  var dymek = root.querySelector('.niebo-dymek');
  var uwaga = root.querySelector('.niebo-scena > .niebo-uwaga');
  var suwak = root.querySelector('#niebo-przesuniecie');
  var zegar = root.querySelector('#niebo-zegar');
  var linie = root.querySelector('#niebo-linie');
  var nazwy = root.querySelector('#niebo-nazwy');
  var lista = root.querySelector('.niebo-lista ul');
  var spokojnie = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var niebo = null, size = 0, cx = 0, cy = 0, R = 0, obiekty = [], wypisane = '';
  var pokaz = spokojnie ? 1 : 0; // jedyna animacja: gwiazdy pojawiają się od najjaśniejszych

  fetch('strona/dane/niebo.json').then(function (r) { return r.json(); }).then(function (d) {
    niebo = d;
    new ResizeObserver(rozmiar).observe(canvas.parentElement);
    if (!spokojnie) {
      var t0 = performance.now();
      var krok = function (n) { pokaz = Math.min(1, (n - t0) / 1400); rysuj(); if (pokaz < 1) requestAnimationFrame(krok); };
      requestAnimationFrame(krok);
    }
  }).catch(function () { uwaga.textContent = 'Nie udało się wczytać mapy nieba.'; uwaga.hidden = false; });

  function rozmiar() {
    var b = canvas.parentElement.getBoundingClientRect();
    size = Math.min(b.width, 680);
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = size * dpr; canvas.height = size * dpr;
    canvas.style.width = canvas.style.height = size + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    cx = cy = size / 2; R = size / 2 - 22;
    rysuj();
  }

  /** RA/Dec (stopnie) → x, y albo null pod horyzontem. Wschód po lewej, jak przy patrzeniu w górę. */
  function rzut(ra, dec, lst) {
    var ha = (lst - ra) * D, d = dec * D, p = lat * D;
    var alt = Math.asin(Math.sin(d) * Math.sin(p) + Math.cos(d) * Math.cos(p) * Math.cos(ha));
    if (alt < 0) return null;
    var az = Math.atan2(-Math.sin(ha) * Math.cos(d), Math.sin(d) * Math.cos(p) - Math.cos(d) * Math.sin(p) * Math.cos(ha));
    var r = (1 - alt / (Math.PI / 2)) * R; // rzut azymutalny równoodległy
    return { x: cx - r * Math.sin(az), y: cy - r * Math.cos(az), alt: alt / D };
  }

  function kolor(bv) { return bv < 0 ? '#cfe0ff' : bv < 0.5 ? '#f4f6ff' : bv < 1 ? '#fff1d6' : '#ffd2a1'; }
  function kiedyMapa() { return new Date(Date.now() + +suwak.value * 60e3); }

  function rysuj() {
    if (!size || !niebo) return;
    var when = kiedyMapa(), t = A.MakeTime(when);
    var lst = (A.SiderealTime(t) * 15 + lon + 360) % 360;
    var tekst = css('--m-tekst'), przyg = css('--m-przygaszony'), linia = css('--m-linia'), zloto = css('--m-gold'), turkus = css('--m-turkus');
    var noc = document.documentElement.hasAttribute('data-night');
    var font = css('--font-tekst');
    var sl = A.Equator(A.Body.Sun, t, obs, true, true);
    var wysSlonca = A.Horizon(t, obs, sl.ra, sl.dec, 'normal').altitude;
    var dzien = Math.max(0, Math.min(1, (wysSlonca + 12) / 12)); // 0 noc … 1 dzień

    ctx.clearRect(0, 0, size, size);
    var g = ctx.createRadialGradient(cx, cy, R * 0.1, cx, cy, R);
    g.addColorStop(0, css('--niebo-srodek')); g.addColorStop(1, css('--niebo-brzeg'));
    ctx.fillStyle = g; ctx.beginPath(); ctx.arc(cx, cy, R, 0, 2 * Math.PI); ctx.fill();
    if (dzien > 0) { ctx.fillStyle = noc ? 'rgba(120,10,0,' + 0.35 * dzien + ')' : 'rgba(90,140,220,' + 0.45 * dzien + ')'; ctx.fill(); }
    ctx.strokeStyle = linia; ctx.lineWidth = 1;
    [30, 60].forEach(function (a) { ctx.beginPath(); ctx.arc(cx, cy, (1 - a / 90) * R, 0, 2 * Math.PI); ctx.setLineDash([2, 5]); ctx.stroke(); });
    ctx.setLineDash([]);
    ctx.strokeStyle = css('--przygaszony'); ctx.beginPath(); ctx.arc(cx, cy, R, 0, 2 * Math.PI); ctx.stroke();

    var przyc = 1 - 0.85 * dzien;
    obiekty = [];
    ctx.font = '500 11px ' + font; ctx.textAlign = 'center';
    if (linie.checked) {
      ctx.strokeStyle = linia; ctx.globalAlpha = 0.9 * przyc * pokaz;
      niebo.lines.forEach(function (c) {
        c.l.forEach(function (seg) {
          ctx.beginPath(); var pioro = false;
          seg.forEach(function (pt) {
            var p = rzut(pt[0], pt[1], lst);
            if (!p) { pioro = false; return; }
            if (pioro) ctx.lineTo(p.x, p.y); else ctx.moveTo(p.x, p.y);
            pioro = true;
          });
          ctx.stroke();
        });
      });
      if (nazwy.checked) {
        ctx.fillStyle = przyg;
        niebo.lines.forEach(function (c) { var p = rzut(c.c[0], c.c[1], lst); if (p && p.alt > 8) ctx.fillText(c.n, p.x, p.y); });
      }
      ctx.globalAlpha = 1;
    }
    var gw = niebo.stars, ile = Math.ceil(gw.length * pokaz), limit = 5 - 4.5 * dzien;
    for (var i = 0; i < ile; i++) {
      var s = gw[i], p = rzut(s[0], s[1], lst);
      if (!p || s[2] > limit) continue;
      var r = Math.max(0.5, 3.4 - s[2] * 0.6) * (size / 640 + 0.35);
      ctx.globalAlpha = Math.min(1, (limit - s[2] + 0.6) / 1.5) * Math.max(przyc, 0.35);
      ctx.fillStyle = noc ? tekst : kolor(s[3]);
      ctx.beginPath(); ctx.arc(p.x, p.y, r, 0, 2 * Math.PI); ctx.fill();
      if (s[4]) {
        obiekty.push({ x: p.x, y: p.y, r: r + 8, n: s[4] + ' · ' + s[5] + ' · ' + przecinek(s[2]) + ' mag · wysokość ' + Math.round(p.alt) + '°' });
        if (nazwy.checked && s[2] < 1.6) { ctx.globalAlpha = 0.85 * przyc; ctx.fillStyle = tekst; ctx.textAlign = 'left'; ctx.fillText(s[4], p.x + r + 4, p.y + 4); ctx.textAlign = 'center'; }
      }
    }
    ctx.globalAlpha = 1;
    ['Moon', 'Mercury', 'Venus', 'Mars', 'Jupiter', 'Saturn'].forEach(function (b) {
      var eq = A.Equator(A.Body[b], t, obs, true, true);
      var p = rzut(eq.ra * 15, eq.dec, lst);
      if (!p) return;
      var ks = b === 'Moon', r = ks ? 8 : 4.5;
      ctx.fillStyle = ks ? tekst : zloto;
      ctx.beginPath(); ctx.arc(p.x, p.y, r, 0, 2 * Math.PI); ctx.fill();
      if (!ks) { ctx.strokeStyle = turkus; ctx.lineWidth = 1.25; ctx.beginPath(); ctx.arc(p.x, p.y, r + 3, 0, 2 * Math.PI); ctx.stroke(); }
      if (nazwy.checked) { ctx.fillStyle = zloto; ctx.font = '700 12px ' + font; ctx.textAlign = 'left'; ctx.fillText(NAZWY[b], p.x + r + 6, p.y - 6); ctx.font = '500 11px ' + font; ctx.textAlign = 'center'; }
      obiekty.push({ cialo: true, x: p.x, y: p.y, r: r + 10, n: NAZWY[b] + ' · ' + przecinek(A.Illumination(A.Body[b], t).mag) + ' mag · wysokość ' + Math.round(p.alt) + '°' });
    });
    ctx.fillStyle = css('--tekst'); ctx.font = '700 13px ' + css('--font-naglowki');
    ctx.fillText('N', cx, cy - R - 7); ctx.fillText('S', cx, cy + R + 17);
    ctx.fillText('E', cx - R - 11, cy + 5); ctx.fillText('W', cx + R + 11, cy + 5);

    zegar.textContent = dzienGodzina.format(when);
    // Ta sama informacja co w dymkach, jako tekst — dostępna z klawiatury i dla czytników ekranu.
    var napisy = obiekty.map(function (o) { return o.n; }).join('\n');
    if (napisy !== wypisane && pokaz >= 1) {
      wypisane = napisy;
      var posort = obiekty.slice().sort(function (a, b) { return (b.cialo ? 1 : 0) - (a.cialo ? 1 : 0); });
      lista.replaceChildren.apply(lista, posort.map(function (o) { var li = document.createElement('li'); li.textContent = o.n; return li; }));
    }
    uwaga.hidden = wysSlonca < -6;
    uwaga.textContent = wysSlonca > 0 ? 'Jest dzień — gwiazdy pokazujemy tylko poglądowo.' : 'Zmierzch — widać tylko najjaśniejsze gwiazdy.';
  }

  function wskaz(ev) {
    var b = canvas.getBoundingClientRect(), x = ev.clientX - b.left, y = ev.clientY - b.top, naj = null, nd = Infinity;
    obiekty.forEach(function (o) { var d = Math.hypot(o.x - x, o.y - y); if (d < o.r && d < nd) { naj = o; nd = d; } });
    if (!naj) { dymek.hidden = true; canvas.style.cursor = ''; return; }
    canvas.style.cursor = 'pointer';
    dymek.textContent = naj.n;
    dymek.style.left = Math.max(0, Math.min(naj.x, size - 200)) + 'px';
    dymek.style.top = naj.y + 14 + 'px';
    dymek.hidden = false;
  }

  canvas.addEventListener('pointermove', wskaz);
  canvas.addEventListener('pointerdown', wskaz);
  canvas.addEventListener('pointerleave', function () { dymek.hidden = true; });
  suwak.addEventListener('input', rysuj);
  linie.addEventListener('change', rysuj);
  nazwy.addEventListener('change', rysuj);
  root.querySelector('[data-teraz]').addEventListener('click', function () { suwak.value = '0'; rysuj(); });
  new MutationObserver(rysuj).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme', 'data-night'] });
  setInterval(function () { if (!document.hidden) rysuj(); }, 60e3);
})();
