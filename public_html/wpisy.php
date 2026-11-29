<?php
require __DIR__ . '/strona/php/elementy.php';
$wpisy = wpisy();
$slug = isset($_GET['wpis']) && is_string($_GET['wpis']) ? $_GET['wpis'] : null;

if ($slug !== null) {
    $wpis = null;
    foreach ($wpisy as $w) {
        if ($w['slug'] === $slug) $wpis = $w;
    }
    if (!$wpis) {
        http_response_code(404);
        naglowek('Nie ma takiego wpisu', 'wpisy.php');
        echo '<div class="wrap naglowek-strony"><h1>Nie ma takiego wpisu</h1><p class="wstep">Wpis mógł zostać usunięty albo zmienił nazwę. <a href="wpisy.php">Zobacz wszystkie wpisy</a>.</p></div>';
        stopka();
        exit;
    }
    naglowek($wpis['tytul'], 'wpisy.php', $wpis['zajawka']);
    ?>
    <article class="wrap artykul">
      <header>
        <p class="meta"><a href="wpisy.php">Wszystkie wpisy</a><?php if ($wpis['data']): ?> · <time datetime="<?= e($wpis['data']) ?>"><?= e(data_pl($wpis['czas'])) ?></time><?php endif; ?><?php if ($wpis['autor']): ?> · <?= e($wpis['autor']) ?><?php endif; ?></p>
        <h1><?= e($wpis['tytul']) ?></h1>
      </header>
      <?= markdown($wpis['tresc'], 'tresci/wpisy/') ?>
    </article>
    <?php
    stopka();
    exit;
}

naglowek('Wpisy', 'wpisy.php', 'Wpisy koła: projekty, relacje z obserwacji i artykuły.');
?>
<header class="wrap naglowek-strony">
  <h1>Wpisy</h1>
  <p class="wstep">Nasze projekty, relacje z obserwacji i artykuły.</p>
</header>
<div class="wrap">
  <?php if ($wpisy): ?>
    <ol class="wpisy-lista"><?php foreach ($wpisy as $w) karta_wpisu($w, 2); ?></ol>
  <?php else: ?>
    <p class="przygaszony">Nie ma jeszcze żadnych wpisów.</p>
  <?php endif; ?>
</div>
<?php stopka();
