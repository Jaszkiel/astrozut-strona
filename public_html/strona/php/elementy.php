<?php
/** Powtarzające się fragmenty stron: karta wydarzenia, karta wpisu, mapa nieba. */
declare(strict_types=1);
require_once __DIR__ . '/funkcje.php';

/** Karta nadchodzącego wydarzenia. $poziom: poziom nagłówka tytułu (2 lub 3). */
function karta_wydarzenia(array $ev, int $poziom = 3, bool $zOpisem = true): void
{
    $h = $poziom === 2 ? 'h2' : 'h3';
    ?>
    <article class="wydarzenie" id="<?= e($ev['id']) ?>">
      <p class="data-kafel" aria-hidden="true">
        <span class="dzien"><?= date('j', $ev['start']) ?></span>
        <span class="mies"><?= e(['sty', 'lut', 'mar', 'kwi', 'maj', 'cze', 'lip', 'sie', 'wrz', 'paź', 'lis', 'gru'][(int) date('n', $ev['start']) - 1]) ?></span>
      </p>
      <div class="wydarzenie-tresc">
        <<?= $h ?> class="tytul"><?= e($ev['tytul']) ?></<?= $h ?>>
        <p class="za"><?= e(kiedy($ev['start'])) ?></p>
        <p class="meta"><?= e(data_pl($ev['start'], true, $ev['godzina'])) ?><?php if ($ev['miejsce']): ?> · <?= e($ev['miejsce']) ?><?php endif; ?></p>
        <?php if ($zOpisem): ?><?= markdown($ev['opis']) ?><?php endif; ?>
        <?php if ($ev['zapisy']): ?><p><a class="przycisk" href="<?= e($ev['zapisy']) ?>">Zapisz się<span class="ukryte"> na: <?= e($ev['tytul']) ?></span></a></p><?php endif; ?>
      </div>
    </article>
    <?php
}

/** Pozycja wpisu na liście. */
function karta_wpisu(array $w, int $poziom = 3): void
{
    $h = $poziom === 2 ? 'h2' : 'h3';
    ?>
    <li class="wpis-karta">
      <div class="wpis-tekst">
        <p class="meta"><?php if ($w['data']): ?><time datetime="<?= e($w['data']) ?>"><?= e(data_pl($w['czas'])) ?></time><?php endif; ?><?php if ($w['autor']): ?> · <?= e($w['autor']) ?><?php endif; ?></p>
        <<?= $h ?> class="tytul"><a href="wpisy.php?wpis=<?= rawurlencode($w['slug']) ?>"><?= e($w['tytul']) ?></a></<?= $h ?>>
        <?php if ($w['zajawka']): ?><p class="przygaszony"><?= e($w['zajawka']) ?></p><?php endif; ?>
      </div>
      <?php if ($w['zdjecie'] && !str_contains($w['zdjecie'], '//')): ?>
        <img class="wpis-miniatura" src="<?= miniatura($w['zdjecie'], 400) ?>" srcset="<?= srcset($w['zdjecie'], [400, 800]) ?>" sizes="(min-width: 700px) 240px, 100vw" alt="" loading="lazy">
      <?php endif; ?>
    </li>
    <?php
}

/** Interaktywna mapa nieba (rysuje strona/js/niebo.js). */
function mapa_nieba(): void
{
    $u = ustawienia();
    ?>
    <figure class="niebo" data-lat="<?= e((string) $u['lat']) ?>" data-lon="<?= e((string) $u['lon']) ?>">
      <div class="niebo-scena">
        <canvas role="img" aria-label="Mapa nieba nad miejscem obserwacji<?= $u['miasto'] ? ': ' . e($u['miasto']) : '' ?>"></canvas>
        <p class="niebo-dymek" role="status" hidden></p>
        <p class="niebo-uwaga" hidden></p>
        <noscript><p class="niebo-uwaga">Mapa nieba wymaga JavaScriptu.</p></noscript>
      </div>
      <figcaption class="niebo-sterowanie">
        <div class="niebo-czas">
          <label for="niebo-przesuniecie">Czas: <output id="niebo-zegar">--:--</output></label>
          <input id="niebo-przesuniecie" type="range" min="-360" max="720" step="10" value="0">
          <button type="button" class="przycisk-maly" data-teraz>Teraz</button>
        </div>
        <div class="niebo-opcje">
          <label><input id="niebo-linie" type="checkbox" checked> Linie gwiazdozbiorów</label>
          <label><input id="niebo-nazwy" type="checkbox" checked> Nazwy</label>
        </div>
        <p class="niebo-podpowiedz">Dotknij gwiazdy lub planety, żeby zobaczyć nazwę. Suwakiem przesuwasz czas.</p>
        <details class="niebo-lista">
          <summary>Lista obiektów nad horyzontem</summary>
          <ul></ul>
        </details>
      </figcaption>
    </figure>
    <?php
}

/** Pas „Niebo dziś” — wypełnia go strona/js/niebo.js. */
function niebo_dzis(): void
{
    $u = ustawienia();
    ?>
    <section class="niebo-dzis" aria-labelledby="dzis-h" data-lat="<?= e((string) $u['lat']) ?>" data-lon="<?= e((string) $u['lon']) ?>" hidden>
      <div class="wrap niebo-dzis-wiersz">
        <h2 id="dzis-h">Niebo dziś<?php if ($u['miasto']): ?><span class="przygaszony"><?= e($u['miasto']) ?></span><?php endif; ?></h2>
        <dl>
          <div><dt>Zachód Słońca</dt><dd data-p="zachod">—</dd></div>
          <div><dt>Pełna ciemność</dt><dd data-p="ciemnosc">—</dd></div>
          <div><dt>Księżyc</dt><dd class="ksiezyc"><svg viewBox="-22 -22 44 44" width="24" height="24" aria-hidden="true"><circle r="20" class="ciemna"/><path data-p="faza" class="jasna" d=""/></svg><span data-p="ksiezyc">—</span></dd></div>
          <div class="szeroki"><dt>Planety wieczorem</dt><dd data-p="planety">—</dd></div>
          <div><dt>Najbliższa pełnia</dt><dd data-p="pelnia">—</dd></div>
        </dl>
      </div>
    </section>
    <?php
}
