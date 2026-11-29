<?php
require __DIR__ . '/strona/php/elementy.php';
$u = ustawienia();
$ev = wydarzenia();
$wpisy = array_slice(wpisy(), 0, 3);
$zdjecia = array_slice(galeria(), 0, 4);
naglowek('Start', 'index.php');
?>
<section class="hero wrap">
  <div class="hero-tekst">
    <h1><?= e($u['pelna']) ?></h1>
    <?= markdown(czytaj_tekst(TRESCI . '/start.md'), 'tresci/', 'prose wstep') ?>
    <p class="cta">
      <a class="przycisk" href="kontakt.php">Dołącz do nas</a>
      <?php if ($ev['nadchodzace']): $n = $ev['nadchodzace'][0]; ?>
        <a class="najblizej" href="wydarzenia.php#<?= e($n['id']) ?>">
          <span class="przygaszony">Najbliżej, <?= e(kiedy($n['start'])) ?></span>
          <strong><?= e($n['tytul']) ?></strong>
        </a>
      <?php endif; ?>
    </p>
  </div>
  <div class="hero-niebo">
    <p class="niebo-etykieta">Niebo teraz<?= $u['miasto'] ? ' · ' . e($u['miasto']) : '' ?></p>
    <?php mapa_nieba(); ?>
  </div>
</section>

<?php niebo_dzis(); ?>

<section class="sekcja wrap" aria-labelledby="wyd-h">
  <div class="sekcja-naglowek">
    <h2 id="wyd-h">Najbliższe wydarzenia</h2>
    <a class="wiecej" href="wydarzenia.php">Wszystkie wydarzenia i historia</a>
  </div>
  <?php if ($ev['nadchodzace']): ?>
    <div class="wydarzenia-siatka">
      <?php foreach (array_slice($ev['nadchodzace'], 0, 3) as $w) karta_wydarzenia($w, 3, false); ?>
    </div>
  <?php else: ?>
    <p class="przygaszony">Nic nie jest jeszcze zaplanowane. Zajrzyj wkrótce.</p>
  <?php endif; ?>
  <?php if ($ev['minione']): ?>
    <h3 class="podtytul">Ostatnio</h3>
    <ul class="ostatnio">
      <?php foreach (array_slice($ev['minione'], 0, 3) as $w): ?>
        <li><a href="wydarzenia.php#<?= e($w['id']) ?>"><?= e($w['tytul']) ?></a> <span class="przygaszony">— <?= e(data_pl($w['start'])) ?></span></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<?php if ($wpisy): ?>
<section class="sekcja wrap" aria-labelledby="wpisy-h">
  <div class="sekcja-naglowek">
    <h2 id="wpisy-h">Ostatnie wpisy</h2>
    <a class="wiecej" href="wpisy.php">Wszystkie wpisy</a>
  </div>
  <ol class="wpisy-lista"><?php foreach ($wpisy as $w) karta_wpisu($w, 3); ?></ol>
</section>
<?php endif; ?>

<?php if ($zdjecia): ?>
<section class="sekcja wrap" aria-labelledby="gal-h">
  <div class="sekcja-naglowek">
    <h2 id="gal-h">Z galerii</h2>
    <a class="wiecej" href="galeria.php">Cała galeria</a>
  </div>
  <ul class="galeria-skrot">
    <?php foreach ($zdjecia as $z): ?>
      <li><a href="galeria.php#<?= e(pathinfo($z['plik'], PATHINFO_FILENAME)) ?>">
        <img src="<?= miniatura($z['sciezka'], 400) ?>" srcset="<?= srcset($z['sciezka'], [400, 800]) ?>" sizes="(min-width: 900px) 25vw, 50vw" alt="<?= e($z['opis'] ?: $z['tytul']) ?>" loading="lazy">
        <span class="podpis"><?= e($z['tytul']) ?></span>
      </a></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>
<script src="strona/lib/astronomy.min.js" defer></script>
<script src="strona/js/niebo.js?v=1" defer></script>
<?php stopka();
