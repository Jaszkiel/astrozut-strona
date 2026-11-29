<?php
require __DIR__ . '/strona/php/elementy.php';
$dok = opracowania();
naglowek('Opracowania', 'opracowania.php', 'Opracowania, prezentacje i materiały koła do pobrania.');
?>
<header class="wrap naglowek-strony">
  <h1>Opracowania</h1>
  <p class="wstep">Prezentacje, opracowania i materiały do pobrania.</p>
</header>
<div class="wrap">
  <?php if ($dok): ?>
    <ul class="dokumenty">
      <?php foreach ($dok as $d): ?>
        <li class="dokument">
          <p class="znaczek" aria-hidden="true"><?= e(strtoupper($d['roz'])) ?></p>
          <div>
            <h2 class="tytul"><a href="<?= e(str_replace('%2F', '/', rawurlencode($d['sciezka']))) ?>" download><?= e($d['tytul']) ?></a></h2>
            <p class="meta"><?= e(strtoupper($d['roz'])) ?>, <?= e(rozmiar($d['rozmiar'])) ?><?php if ($d['data']): ?> · <?= e(strlen($d['data']) === 7 ? miesiac_pl($d['data']) : data_pl($d['czas'])) ?><?php endif; ?><?php if ($d['autor']): ?> · <?= e($d['autor']) ?><?php endif; ?></p>
            <?= markdown($d['opis'], 'tresci/opracowania/', 'prose opis') ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p class="przygaszony">Nie ma jeszcze żadnych materiałów.</p>
  <?php endif; ?>
</div>
<?php stopka();
