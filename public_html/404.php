<?php
require __DIR__ . '/strona/php/elementy.php';
http_response_code(404);
naglowek('Nie znaleziono strony', '', '', false);
?>
<div class="wrap naglowek-strony">
  <h1>Tej strony nie ma na mapie</h1>
  <p class="wstep">Adres mógł się zmienić albo strona została usunięta.</p>
  <p><a class="przycisk" href="index.php">Strona główna</a></p>
</div>
<?php stopka();
