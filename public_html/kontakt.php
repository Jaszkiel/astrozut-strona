<?php
require __DIR__ . '/strona/php/elementy.php';
$u = ustawienia();
naglowek('Kontakt', 'kontakt.php', 'Jak się z nami skontaktować i dołączyć do koła.');
?>
<header class="wrap naglowek-strony">
  <h1>Kontakt</h1>
</header>
<div class="wrap kontakt">
  <?php if ($u['email']): ?>
    <div class="kontakt-email">
      <p class="przygaszony">Napisz do nas</p>
      <p class="adres"><span class="email" id="email"><?= e($u['email']) ?></span></p>
      <button type="button" class="przycisk-maly" data-kopiuj="email" hidden>Kopiuj adres</button>
      <p class="kopiuj-status" role="status"></p>
    </div>
  <?php endif; ?>
  <?= markdown(czytaj_tekst(TRESCI . '/kontakt.md')) ?>
</div>
<?php stopka();
