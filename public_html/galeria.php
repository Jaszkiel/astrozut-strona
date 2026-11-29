<?php
require __DIR__ . '/strona/php/elementy.php';
$zdjecia = galeria();
naglowek('Galeria', 'galeria.php', 'Zdjęcia nieba wykonane przez członków koła.');
?>
<header class="wrap naglowek-strony">
  <h1>Galeria</h1>
  <p class="wstep">Zdjęcia nieba wykonane przez członków koła. Kliknij zdjęcie, żeby je powiększyć.</p>
</header>
<div class="wrap">
  <?php if ($zdjecia): ?>
    <ul class="galeria" data-galeria>
      <?php foreach ($zdjecia as $z):
        $podpis = implode(' · ', array_filter([$z['autor'], $z['data'] ? data_pl($z['czas']) : '', $z['szczegoly']])); ?>
        <li id="<?= e(pathinfo($z['plik'], PATHINFO_FILENAME)) ?>">
          <figure>
            <a class="zdjecie" href="<?= miniatura($z['sciezka'], 2000) ?>" data-duze="<?= miniatura($z['sciezka'], 1600) ?>">
              <img src="<?= miniatura($z['sciezka'], 800) ?>" srcset="<?= srcset($z['sciezka'], [400, 800]) ?>" sizes="(min-width: 900px) 33vw, (min-width: 560px) 50vw, 100vw" alt="<?= e($z['opis'] ?: $z['tytul']) ?>" loading="lazy">
            </a>
            <figcaption>
              <span class="tytul"><?= e($z['tytul']) ?></span>
              <?php if ($podpis): ?><span class="przygaszony"><?= e($podpis) ?></span><?php endif; ?>
            </figcaption>
          </figure>
        </li>
      <?php endforeach; ?>
    </ul>
    <dialog class="podglad" aria-label="Podgląd zdjęcia">
      <img alt="">
      <p class="podglad-podpis"></p>
      <div class="podglad-przyciski">
        <button type="button" class="przycisk-maly" data-poprzednie>Poprzednie</button>
        <button type="button" class="przycisk-maly" data-nastepne>Następne</button>
        <button type="button" class="przycisk-maly" data-zamknij>Zamknij</button>
      </div>
    </dialog>
  <?php else: ?>
    <p class="przygaszony">W galerii nie ma jeszcze zdjęć.</p>
  <?php endif; ?>
</div>
<?php stopka();
