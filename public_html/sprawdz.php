<?php
/**
 * Strona kontrolna: po wgraniu zmian otwórz /sprawdz.php — pokaże, co poprawić w treściach.
 * Nie ma jej w menu, a wyszukiwarki jej nie indeksują.
 */
require __DIR__ . '/strona/php/elementy.php';

$problemy = []; // [waga, gdzie, co, jak naprawić]
$dodaj = function (string $waga, string $gdzie, string $co, string $jak) use (&$problemy) {
    $problemy[] = [$waga, $gdzie, $co, $jak];
};
$MB = 1048576;

// Serwer
$gd = function_exists('imagecreatetruecolor');
$pamiec = __DIR__ . '/strona/pamiec';
$zapis = is_dir($pamiec) ? is_writable($pamiec) : (!file_exists($pamiec) && is_writable(dirname($pamiec)));
if (!$gd) $dodaj('uwaga', 'Serwer', 'Brak biblioteki GD — zdjęcia nie są zmniejszane.', 'Strona działa, ale galeria ładuje pełne zdjęcia. Zmniejszaj zdjęcia przed wgraniem do ok. 2000 px.');
if ($gd && !$zapis) $dodaj('uwaga', 'Serwer', 'Nie da się zapisywać miniatur w strona/pamiec/.', 'Nadaj katalogowi strona/pamiec prawo zapisu (np. w WinSCP: Właściwości → 755 lub 775).');

// Ustawienia
$u = ustawienia();
if (!is_file(TRESCI . '/ustawienia.txt')) $dodaj('błąd', 'tresci/ustawienia.txt', 'Brak pliku ustawień.', 'Przywróć plik z kopii — bez niego strona używa nazw zastępczych.');
if ($u['email'] === '') $dodaj('uwaga', 'tresci/ustawienia.txt', 'Brak adresu e-mail.', 'Dopisz linię „E-mail: adres@…”.');

// Wydarzenia
$ev = wydarzenia();
foreach ($ev['bledy'] as $n) $dodaj('błąd', 'tresci/wydarzenia.md', "Nie rozumiem daty w nagłówku: „## {$n}”. To wydarzenie nie jest widoczne na stronie.", 'Zacznij nagłówek od daty, np. „## 17.11.2026, 23:00 — Tytuł” albo „## 17.11.2026 — Tytuł”.');
if (!is_file(TRESCI . '/wydarzenia.md')) $dodaj('uwaga', 'tresci/wydarzenia.md', 'Brak pliku z wydarzeniami.', 'Utwórz plik — wzór jest w INSTRUKCJA.md.');

// Pliki: nazwy, rozmiary, nieobsługiwane typy
$obslugiwane = ['galeria' => array_merge(ZDJECIA, ['txt']), 'opracowania' => array_merge(DOKUMENTY, ['txt']), 'wpisy' => array_merge(ZDJECIA, ['md', 'txt'])];
foreach ($obslugiwane as $kat => $roz) {
    foreach (scandir(TRESCI . "/$kat") ?: [] as $f) {
        if ($f[0] === '.' || is_dir(TRESCI . "/$kat/$f")) continue;
        $gdzie = "tresci/$kat/$f";
        $r = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if ($f[0] === '_') { $dodaj('informacja', $gdzie, 'Plik zaczyna się od „_”, więc jest ukryty (szkic).', 'Usuń „_” z początku nazwy, żeby go opublikować.'); continue; }
        if (!in_array($r, $roz, true)) $dodaj('uwaga', $gdzie, "Ten rodzaj pliku (.$r) nie jest wyświetlany w tym katalogu.", 'Sprawdź, czy plik trafił do właściwego katalogu.');
        if (preg_match('/[^A-Za-z0-9._-]/', $f)) $dodaj('informacja', $gdzie, 'Nazwa zawiera spacje, polskie znaki lub znaki specjalne.', 'Działa, ale bezpieczniej używać małych liter, cyfr i myślników, np. 2026-01-18-m42.jpg.');
        $size = filesize(TRESCI . "/$kat/$f") ?: 0;
        if (in_array($r, ZDJECIA, true) && $size > 8 * $MB) $dodaj('uwaga', $gdzie, 'Zdjęcie ma ' . rozmiar($size) . '.', 'Zmniejsz je przed wgraniem (dłuższy bok ok. 2500 px).');
        if (in_array($r, DOKUMENTY, true) && $size > 30 * $MB) $dodaj('uwaga', $gdzie, 'Plik ma ' . rozmiar($size) . '.', 'Duże pliki lepiej trzymać w zewnętrznym serwisie i podać link we wpisie.');
        if ($r === 'txt' && $kat !== 'wpisy') {
            $para = false;
            foreach (($kat === 'galeria' ? ZDJECIA : DOKUMENTY) as $x) $para = $para || is_file(TRESCI . "/$kat/" . pathinfo($f, PATHINFO_FILENAME) . ".$x");
            if (!$para) $dodaj('uwaga', $gdzie, 'Opis bez pliku o tej samej nazwie.', 'Nazwa pliku .txt musi być taka sama jak nazwa zdjęcia lub dokumentu (bez rozszerzenia).');
        }
    }
}

// Galeria: opisy dla niewidomych
foreach (galeria() as $z) {
    if (!$z['ma_opis']) $dodaj('uwaga', $z['sciezka'], 'Zdjęcie nie ma pliku z opisem — tytuł powstał z nazwy pliku.', 'Dodaj obok plik ' . pathinfo($z['plik'], PATHINFO_FILENAME) . '.txt z liniami „Tytuł:”, „Opis:”, „Autor:”.');
    elseif ($z['opis'] === '') $dodaj('uwaga', $z['sciezka'], 'Brak „Opis:” — opisu zdjęcia dla osób niewidomych.', 'Dopisz w pliku .txt linię „Opis: co widać na zdjęciu”.');
}

// Wpisy: tytuł i obrazki
foreach (wpisy() as $w) {
    $gdzie = 'tresci/wpisy/' . $w['plik'];
    if (!preg_match('/^\s*#\s+\S/', czytaj_tekst(TRESCI . '/wpisy/' . $w['plik']))) $dodaj('uwaga', $gdzie, 'Wpis nie zaczyna się od tytułu „# …”.', 'Pierwsza linia: # Tytuł wpisu');
    if (!$w['data']) $dodaj('informacja', $gdzie, 'Nazwa pliku nie zaczyna się od daty — wpis nie ma daty.', 'Nazwij plik np. 2026-11-29-tytul.md.');
    preg_match_all('/!\[([^\]]*)\]\(\s*<?([^)\s>]+)/u', $w['tresc'], $obr, PREG_SET_ORDER);
    foreach ($obr as [, $alt, $src]) {
        if (preg_match('#^(https?:)?//#', $src)) continue;
        if (!is_file(TRESCI . '/wpisy/' . ltrim(preg_replace('#^\./#', '', rawurldecode($src)), '/'))) $dodaj('błąd', $gdzie, "Brak zdjęcia „{$src}” użytego we wpisie.", 'Wgraj zdjęcie do katalogu tresci/wpisy/ albo popraw nazwę (wielkość liter ma znaczenie).');
        if (trim($alt) === '') $dodaj('uwaga', $gdzie, "Zdjęcie „{$src}” nie ma opisu w nawiasach kwadratowych.", 'Wpisz, co jest na zdjęciu: ![opis](plik.jpg).');
    }
}

$waga = ['błąd' => 0, 'uwaga' => 1, 'informacja' => 2];
usort($problemy, fn($a, $b) => $waga[$a[0]] <=> $waga[$b[0]]);
$liczba = array_count_values(array_column($problemy, 0));

naglowek('Sprawdzenie treści', '', '', false);
?>
<header class="wrap naglowek-strony">
  <h1>Sprawdzenie treści</h1>
  <p class="wstep"><?= $problemy ? 'Do poprawy — błędy: ' . ($liczba['błąd'] ?? 0) . ', uwagi: ' . ($liczba['uwaga'] ?? 0) . ', informacje: ' . ($liczba['informacja'] ?? 0) . '.' : 'Wszystko w porządku.' ?></p>
</header>
<div class="wrap">
  <?php if ($problemy): ?>
    <ul class="kontrola">
      <?php foreach ($problemy as [$w, $gdzie, $co, $jak]): ?>
        <li class="kontrola-<?= $w === 'błąd' ? 'blad' : ($w === 'uwaga' ? 'uwaga' : 'info') ?>">
          <p><strong><?= e(ucfirst($w)) ?>:</strong> <code><?= e($gdzie) ?></code></p>
          <p><?= e($co) ?></p>
          <p class="przygaszony"><?= e($jak) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <h2 class="podtytul">Serwer</h2>
  <ul class="przygaszony">
    <li>PHP <?= e(PHP_VERSION) ?></li>
    <li>Miniatury zdjęć: <?= $gd ? ($zapis ? 'działają' : 'działają bez zapamiętywania') : 'wyłączone (brak GD)' ?></li>
    <li>Wydarzenia: <?= count($ev['nadchodzace']) ?> nadchodzących, <?= count($ev['minione']) ?> minionych</li>
    <li>Wpisy: <?= count(wpisy()) ?>, zdjęcia: <?= count(galeria()) ?>, opracowania: <?= count(opracowania()) ?></li>
    <li>Czas serwera: <?= e(data_pl(time(), true, true)) ?></li>
  </ul>
</div>
<?php stopka();
