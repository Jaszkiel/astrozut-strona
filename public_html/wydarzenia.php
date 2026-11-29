<?php
require __DIR__ . '/strona/php/elementy.php';
$ev = wydarzenia();
naglowek('Wydarzenia', 'wydarzenia.php', 'Nadchodzące wydarzenia koła i historia naszych spotkań, obserwacji i wyjazdów.');
?>
<header class="wrap naglowek-strony">
  <h1>Wydarzenia</h1>
  <p class="wstep">Nadchodzące spotkania, obserwacje i wykłady, a niżej historia tego, co już za nami.</p>
</header>

<section class="wrap sekcja-ciasna" aria-labelledby="nad-h">
  <h2 id="nad-h">Nadchodzące</h2>
  <?php if ($ev['nadchodzace']): ?>
    <div class="wydarzenia-lista"><?php foreach ($ev['nadchodzace'] as $w) karta_wydarzenia($w, 3); ?></div>
  <?php else: ?>
    <p class="przygaszony">Nic nie jest jeszcze zaplanowane.</p>
  <?php endif; ?>
</section>

<?php if ($ev['minione']): ?>
<section class="wrap sekcja-ciasna" aria-labelledby="hist-h">
  <h2 id="hist-h">Historia</h2>
  <?php
  $lata = [];
  foreach ($ev['minione'] as $w) $lata[date('Y', $w['start'])][] = $w;
  foreach ($lata as $rok => $lista): ?>
    <h3 class="rok"><?= e((string) $rok) ?></h3>
    <ol class="os-czasu">
      <?php foreach ($lista as $w): ?>
        <li id="<?= e($w['id']) ?>">
          <p class="os-data"><time datetime="<?= date('Y-m-d', $w['start']) ?>"><?= e(data_pl($w['start'])) ?></time><?php if ($w['miejsce']): ?> · <?= e($w['miejsce']) ?><?php endif; ?></p>
          <h4 class="tytul"><?= e($w['tytul']) ?></h4>
          <?= markdown($w['opis']) ?>
        </li>
      <?php endforeach; ?>
    </ol>
  <?php endforeach; ?>
</section>
<?php endif; ?>
<?php stopka();
