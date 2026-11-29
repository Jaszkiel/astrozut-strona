<?php
/**
 * Silnik strony koła: odczyt treści z katalogu tresci/ i wspólny układ stron.
 * Redaktorzy nie muszą tu niczego zmieniać. Menu strony jest niżej (stała MENU).
 *
 * Zasady treści (szczegóły w INSTRUKCJA.md):
 *  - pliki i katalogi zaczynające się od „_” albo „.” są pomijane (szkice, pliki systemowe),
 *  - data na początku nazwy pliku (RRRR-MM-DD lub RRRR-MM) ustala kolejność, najnowsze pierwsze,
 *  - plik .txt o tej samej nazwie co zdjęcie lub dokument zawiera jego opis („Klucz: wartość”).
 */
declare(strict_types=1);

date_default_timezone_set('Europe/Warsaw');
ini_set('display_errors', '0');

/** Katalog public_html (główny katalog strony). */
const KORZEN = __DIR__ . '/../..';
const TRESCI = KORZEN . '/tresci';

/** Menu strony: [plik, napis]. Kolejność = kolejność w nagłówku. */
const MENU = [
    ['index.php', 'Start'],
    ['wydarzenia.php', 'Wydarzenia'],
    ['wpisy.php', 'Wpisy'],
    ['opracowania.php', 'Opracowania'],
    ['galeria.php', 'Galeria'],
    ['kontakt.php', 'Kontakt'],
];

const ZDJECIA = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
const DOKUMENTY = ['pdf', 'zip', 'odt', 'ods', 'odp', 'docx', 'xlsx', 'pptx', 'csv', 'ipynb'];

/** Bezpieczne wypisanie tekstu w HTML. */
function e(?string $tekst): string
{
    return htmlspecialchars((string) $tekst, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Czyta plik tekstowy jako UTF-8. Radzi sobie ze znacznikiem BOM, końcami linii z Windows
 * i plikami zapisanymi w starym kodowaniu Windows-1250 (stare wersje Notatnika).
 */
function czytaj_tekst(string $plik): string
{
    if (!is_file($plik) || !is_readable($plik)) {
        return '';
    }
    $t = (string) file_get_contents($plik);
    if (str_starts_with($t, "\xEF\xBB\xBF")) {
        $t = substr($t, 3);
    }
    if (!preg_match('//u', $t)) {
        $z = function_exists('iconv') ? @iconv('Windows-1250', 'UTF-8//IGNORE', $t) : false;
        $t = $z !== false ? $z : mb_convert_encoding($t, 'UTF-8', 'ISO-8859-2');
    }
    return str_replace(["\r\n", "\r"], "\n", $t);
}

/** „Tytuł” → „tytul”: klucze porównujemy bez wielkich liter i polskich znaków. */
function klucz(string $k): string
{
    $k = mb_strtolower(trim($k), 'UTF-8');
    return strtr($k, ['ą' => 'a', 'ć' => 'c', 'ę' => 'e', 'ł' => 'l', 'ń' => 'n', 'ó' => 'o', 'ś' => 's', 'ź' => 'z', 'ż' => 'z']);
}

/**
 * Rozbiera tekst na pola „Klucz: wartość” (z początku tekstu) i resztę.
 * Zwraca [pola, reszta]. Klucz ma najwyżej 40 znaków. Gdy podano $dozwolone, inne klucze kończą pola.
 */
function pola(string $tekst, array $dozwolone = []): array
{
    $pola = [];
    $linie = explode("\n", $tekst);
    $i = 0;
    for (; $i < count($linie); $i++) {
        $l = trim($linie[$i]);
        if ($l === '') {
            if ($pola) {
                $i++;
                break;
            }
            continue;
        }
        // „Klucz: wartość”; linia zaczynająca się od adresu (https://…) nie jest polem
        if (!preg_match('/^([^:\/]{1,40}):\s*(.*)$/u', $l, $m) || str_starts_with($m[2], '//')) {
            break;
        }
        $k = klucz($m[1]);
        if ($dozwolone && !in_array($k, $dozwolone, true)) {
            break;
        }
        $pola[$k] = trim($m[2]);
    }
    return [$pola, trim(implode("\n", array_slice($linie, $i)))];
}

/** Ustawienia strony z tresci/ustawienia.txt (z wartościami domyślnymi). */
function ustawienia(): array
{
    static $u = null;
    if ($u !== null) {
        return $u;
    }
    [$p] = pola(czytaj_tekst(TRESCI . '/ustawienia.txt'));
    $u = [
        'nazwa' => $p['nazwa'] ?? 'Koło naukowe',
        'pelna' => $p['pelna nazwa'] ?? ($p['nazwa'] ?? 'Koło naukowe'),
        'uczelnia' => $p['uczelnia'] ?? '',
        'email' => $p['e-mail'] ?? ($p['email'] ?? ''),
        'miasto' => $p['miejsce obserwacji'] ?? '',
        'lat' => (float) str_replace(',', '.', $p['szerokosc geograficzna'] ?? '52.23'),
        'lon' => (float) str_replace(',', '.', $p['dlugosc geograficzna'] ?? '21.01'),
        'adres' => $p['adres strony'] ?? '',
    ];
    return $u;
}

/** Data z początku nazwy pliku: „2026-01-18-m42.jpg” → [timestamp, „2026-01-18”, reszta nazwy]. */
function data_z_nazwy(string $nazwa): array
{
    $bez = preg_replace('/\.[^.]+$/', '', $nazwa);
    if (preg_match('/^(\d{4})-(\d{2})(?:-(\d{2}))?[-_ ]*(.*)$/', $bez, $m) && checkdate((int) $m[2], (int) ($m[3] ?: 1), (int) $m[1])) {
        $iso = $m[1] . '-' . $m[2] . ($m[3] !== '' ? '-' . $m[3] : '');
        return [mktime(12, 0, 0, (int) $m[2], (int) ($m[3] ?: 1), (int) $m[1]), $iso, $m[4]];
    }
    return [null, null, $bez];
}

/** „sciagawka-teleskop” → „Sciagawka teleskop” (tytuł zastępczy, gdy brak opisu). */
function tytul_z_nazwy(string $reszta): string
{
    $t = trim(preg_replace('/[-_]+/', ' ', $reszta));
    return $t === '' ? 'Bez tytułu' : mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1);
}

/** Lista plików z katalogu treści o podanych rozszerzeniach, najnowsze (wg nazwy) pierwsze. */
function pliki(string $katalog, array $rozszerzenia): array
{
    $sciezka = TRESCI . '/' . $katalog;
    $wynik = [];
    foreach (is_dir($sciezka) ? (scandir($sciezka) ?: []) : [] as $f) {
        if ($f[0] === '.' || $f[0] === '_' || !is_file("$sciezka/$f")) {
            continue;
        }
        $roz = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        if (!in_array($roz, $rozszerzenia, true)) {
            continue;
        }
        [$czas, $iso, $reszta] = data_z_nazwy($f);
        $wynik[] = [
            'plik' => $f,
            'sciezka' => "tresci/$katalog/$f",
            'roz' => $roz,
            'rozmiar' => filesize("$sciezka/$f") ?: 0,
            'czas' => $czas ?? filemtime("$sciezka/$f"),
            'data' => $iso,
            'reszta' => $reszta,
            'opis_plik' => "$sciezka/" . pathinfo($f, PATHINFO_FILENAME) . '.txt',
        ];
    }
    usort($wynik, fn($a, $b) => strcmp($b['plik'], $a['plik']));
    return $wynik;
}

/** Zdjęcia z galerii z opisami z plików .txt. */
function galeria(): array
{
    return array_map(function ($z) {
        [$p, $reszta] = pola(czytaj_tekst($z['opis_plik']));
        $z['tytul'] = $p['tytul'] ?? tytul_z_nazwy($z['reszta']);
        $z['opis'] = $p['opis'] ?? '';
        $z['autor'] = $p['autor'] ?? '';
        $z['szczegoly'] = $p['szczegoly'] ?? $reszta;
        $z['ma_opis'] = is_file($z['opis_plik']);
        return $z;
    }, pliki('galeria', ZDJECIA));
}

/** Dokumenty z opisami. */
function opracowania(): array
{
    return array_map(function ($d) {
        [$p, $reszta] = pola(czytaj_tekst($d['opis_plik']));
        $d['tytul'] = $p['tytul'] ?? tytul_z_nazwy($d['reszta']);
        $d['autor'] = $p['autor'] ?? '';
        $d['opis'] = $p['opis'] ?? $reszta;
        return $d;
    }, pliki('opracowania', DOKUMENTY));
}

/** Wpisy: tytuł z pierwszej linii „# …”, autor z „Autor: …”, zajawka z pierwszego akapitu. */
function wpisy(): array
{
    return array_map(function ($w) {
        $t = czytaj_tekst(TRESCI . '/wpisy/' . $w['plik']);
        $tytul = null;
        if (preg_match('/^\s*#\s+(.+)$/m', $t, $m, PREG_OFFSET_CAPTURE) && trim(substr($t, 0, $m[0][1])) === '') {
            $tytul = trim($m[1][0]);
            $t = substr($t, $m[0][1] + strlen($m[0][0]));
        }
        [$p, $tresc] = pola($t, ['autor', 'data', 'zdjecie', 'opis']);
        $w['tytul'] = $tytul ?? tytul_z_nazwy($w['reszta']);
        $w['autor'] = $p['autor'] ?? '';
        $w['tresc'] = $tresc;
        $w['slug'] = pathinfo($w['plik'], PATHINFO_FILENAME);
        $w['zajawka'] = $p['opis'] ?? zajawka($tresc);
        $w['zdjecie'] = $p['zdjecie'] ?? (preg_match('/!\[[^\]]*\]\(\s*<?([^)\s>]+)/u', $tresc, $z) ? $z[1] : null);
        if ($w['zdjecie'] && !preg_match('#^(https?:)?//#', $w['zdjecie'])) {
            $w['zdjecie'] = 'wpisy/' . ltrim(preg_replace('#^\./#', '', $w['zdjecie']), '/');
        }
        return $w;
    }, pliki('wpisy', ['md', 'txt']));
}

/** Pierwszy akapit tekstu bez formatowania Markdown, do ~220 znaków. */
function zajawka(string $md): string
{
    foreach (preg_split('/\n\s*\n/', $md) as $akapit) {
        $a = trim($akapit);
        if ($a === '' || preg_match('/^(#|!\[|\$\$|\||```|>)/', $a)) {
            continue;
        }
        $a = preg_replace(['/!\[[^\]]*\]\([^)]*\)/', '/\[([^\]]+)\]\([^)]*\)/', '/[*_`]+/', '/\s+/'], ['', '$1', '', ' '], $a);
        return mb_strlen($a) > 220 ? rtrim(mb_substr($a, 0, 215)) . '…' : $a;
    }
    return '';
}

/**
 * Wydarzenia z tresci/wydarzenia.md. Każde zaczyna się linią
 *   ## 17.11.2026, 23:00 — Tytuł
 * (godzina opcjonalna). Pod spodem opcjonalnie „Miejsce:” i „Zapisy:”, potem opis.
 * Zwraca ['nadchodzace' => [...], 'minione' => [...], 'bledy' => [...]].
 * Wydarzenie jest „nadchodzące” do 6 godzin po rozpoczęciu (bez godziny — do końca dnia).
 */
function wydarzenia(?int $teraz = null): array
{
    $teraz ??= time();
    $tekst = czytaj_tekst(TRESCI . '/wydarzenia.md');
    $wynik = ['nadchodzace' => [], 'minione' => [], 'bledy' => []];
    $czesci = preg_split('/^##(?!#)\s*/m', $tekst);
    array_shift($czesci); // tekst przed pierwszym wydarzeniem (np. komentarz) pomijamy
    foreach ($czesci as $nr => $cz) {
        [$naglowek, $reszta] = array_pad(explode("\n", $cz, 2), 2, '');
        $naglowek = trim($naglowek);
        $d = data_wydarzenia($naglowek);
        if (!$d) {
            $wynik['bledy'][] = $naglowek;
            continue;
        }
        [$p, $opis] = pola($reszta, ['miejsce', 'zapisy', 'gdzie', 'link']);
        $ev = [
            'id' => 'w' . date('Ymd', $d['start']) . '-' . $nr,
            'start' => $d['start'],
            'godzina' => $d['godzina'],
            'tytul' => $d['tytul'],
            'miejsce' => $p['miejsce'] ?? ($p['gdzie'] ?? ''),
            'zapisy' => $p['zapisy'] ?? ($p['link'] ?? ''),
            'opis' => $opis,
        ];
        $koniec = $d['godzina'] ? $d['start'] + 6 * 3600 : strtotime('tomorrow', $d['start']);
        $wynik[$koniec > $teraz ? 'nadchodzace' : 'minione'][] = $ev;
    }
    usort($wynik['nadchodzace'], fn($a, $b) => $a['start'] <=> $b['start']);
    usort($wynik['minione'], fn($a, $b) => $b['start'] <=> $a['start']);
    return $wynik;
}

/** Rozbiór linii nagłówka wydarzenia. Akceptuje „17.11.2026, 23:00 — Tytuł” i „2026-11-17 23:00 - Tytuł”. */
function data_wydarzenia(string $n): ?array
{
    $wzor = '/^(?:(\d{1,2})\.(\d{1,2})\.(\d{4})|(\d{4})-(\d{1,2})-(\d{1,2}))(?:\s*,?\s*(?:godz\.?\s*)?(\d{1,2})[:.](\d{2}))?\s*(?:[—–\-:|]\s*)?(.*)$/u';
    if (!preg_match($wzor, $n, $m)) {
        return null;
    }
    [$dz, $mi, $ro] = $m[1] !== '' ? [(int) $m[1], (int) $m[2], (int) $m[3]] : [(int) $m[6], (int) $m[5], (int) $m[4]];
    if (!checkdate($mi, $dz, $ro)) {
        return null;
    }
    $godzina = isset($m[7]) && $m[7] !== '';
    $h = $godzina ? (int) $m[7] : 0;
    $min = $godzina ? (int) $m[8] : 0;
    if ($h > 23 || $min > 59) {
        return null;
    }
    $tytul = trim($m[9] ?? '');
    return ['start' => mktime($h, $min, 0, $mi, $dz, $ro), 'godzina' => $godzina, 'tytul' => $tytul !== '' ? $tytul : 'Wydarzenie'];
}

/** Polskie nazwy miesięcy i dni. */
function data_pl(int $t, bool $zDniem = false, bool $zGodzina = false): string
{
    $mies = ['stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia'];
    $dni = ['niedziela', 'poniedziałek', 'wtorek', 'środa', 'czwartek', 'piątek', 'sobota'];
    $s = (int) date('j', $t) . ' ' . $mies[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
    if ($zDniem) {
        $s = $dni[(int) date('w', $t)] . ', ' . $s;
    }
    if ($zGodzina) {
        $s .= ', godz. ' . date('G:i', $t);
    }
    return $s;
}

function miesiac_pl(string $iso): string
{
    $mies = ['styczeń', 'luty', 'marzec', 'kwiecień', 'maj', 'czerwiec', 'lipiec', 'sierpień', 'wrzesień', 'październik', 'listopad', 'grudzień'];
    [$r, $m] = explode('-', $iso);
    return $mies[(int) $m - 1] . ' ' . $r;
}

/** „za 3 dni”, „jutro”, „dziś” — względem dnia (nie godziny). */
function kiedy(int $start, ?int $teraz = null): string
{
    $teraz ??= time();
    $dni = (int) round((strtotime('today', $start) - strtotime('today', $teraz)) / 86400);
    return match (true) {
        $dni <= 0 => 'dziś',
        $dni === 1 => 'jutro',
        $dni < 14 => "za $dni dni",
        default => 'za ' . (int) round($dni / 7) . ' tyg.',
    };
}

function rozmiar(int $bajty): string
{
    return $bajty >= 1048576 ? str_replace('.', ',', sprintf('%.1f MB', $bajty / 1048576)) : max(1, (int) round($bajty / 1024)) . ' kB';
}

/** Adres miniatury zdjęcia z katalogu tresci/ (szerokość w pikselach). */
function miniatura(string $sciezkaWTresciach, int $szerokosc): string
{
    $s = preg_replace('#^tresci/#', '', $sciezkaWTresciach);
    return 'strona/miniatura.php?plik=' . rawurlencode($s) . '&amp;w=' . $szerokosc;
}

function srcset(string $sciezka, array $szerokosci): string
{
    return implode(', ', array_map(fn($w) => miniatura($sciezka, $w) . " {$w}w", $szerokosci));
}

/** Adres katalogu strony (działa także w podkatalogu, np. /test/). */
function baza(): string
{
    $d = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    return rtrim($d, '/') . '/';
}

/** Treść Markdown do wyrenderowania w przeglądarce; bez JavaScriptu widać zwykły tekst. */
function markdown(string $md, string $katalogObrazkow = 'tresci/', string $klasa = 'prose'): string
{
    if (trim($md) === '') {
        return '';
    }
    return '<div class="' . e($klasa) . ' md" data-md data-obrazki="' . e($katalogObrazkow) . '"><div class="md-zrodlo">'
        . e($md) . '</div></div>';
}

/** Początek strony: <head>, nagłówek z menu. */
function naglowek(string $tytul, string $aktywna, string $opis = '', bool $indeksuj = true): void
{
    $u = ustawienia();
    $pelny = $aktywna === 'index.php' ? $u['nazwa'] . ' — ' . $u['pelna'] : "$tytul · {$u['nazwa']}";
    $opis = $opis !== '' ? $opis : $u['pelna'] . ($u['uczelnia'] ? ', ' . $u['uczelnia'] : '');
    ?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <base href="<?= e(baza()) ?>">
  <title><?= e($pelny) ?></title>
  <meta name="description" content="<?= e($opis) ?>">
<?php if (!$indeksuj): ?>  <meta name="robots" content="noindex">
<?php endif; ?>
  <meta property="og:title" content="<?= e($aktywna === 'index.php' ? $u['nazwa'] : $tytul) ?>">
  <meta property="og:description" content="<?= e($opis) ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pl_PL">
  <meta name="theme-color" content="#0b1030">
  <link rel="icon" href="strona/ikona.png" type="image/png">
  <link rel="apple-touch-icon" href="strona/ikona.png">
  <link rel="stylesheet" href="strona/css/czcionki.css">
  <link rel="stylesheet" href="strona/css/strona.css?v=2">
  <script>
    try {
      const t = localStorage.getItem('motyw');
      if (t) document.documentElement.dataset.theme = t;
      if (localStorage.getItem('noc')) document.documentElement.setAttribute('data-night', '');
    } catch (e) {}
  </script>
  <script src="strona/lib/marked.min.js" defer></script>
  <script src="strona/lib/purify.min.js" defer></script>
  <script src="strona/js/strona.js?v=2" defer></script>
</head>
<body>
<a class="skip" href="<?= e(($_SERVER['REQUEST_URI'] ?? '') ) ?>#tresc">Przejdź do treści</a>
<header class="naglowek">
  <div class="wrap pasek">
    <a class="marka" href="index.php"><?php logo(); ?><span><?= e($u['nazwa']) ?></span></a>
    <details class="menu">
      <summary>Menu</summary>
      <nav aria-label="Menu główne">
        <ul>
          <?php foreach (MENU as [$plik, $napis]): ?>
            <li><a href="<?= e($plik) ?>"<?= $plik === $aktywna ? ' aria-current="page"' : '' ?>><?= e($napis) ?></a></li>
          <?php endforeach; ?>
        </ul>
        <div class="narzedzia">
          <button type="button" class="przycisk-maly" data-motyw>Motyw: <span data-motyw-napis>auto</span></button>
          <button type="button" class="przycisk-maly noc" data-noc aria-pressed="false" title="Czerwone światło nie psuje adaptacji wzroku do ciemności"><span class="kropka" aria-hidden="true"></span>Tryb nocny</button>
        </div>
      </nav>
    </details>
  </div>
</header>
<main id="tresc">
<?php
}

/** Koniec strony: stopka. */
function stopka(): void
{
    $u = ustawienia();
    ?>
</main>
<footer class="stopka">
  <div class="wrap stopka-siatka">
    <div>
      <p class="stopka-marka"><?php logo(); ?> <?= e($u['pelna']) ?></p>
      <?php if ($u['uczelnia']): ?><p class="przygaszony"><?= e($u['uczelnia']) ?></p><?php endif; ?>
    </div>
    <?php if ($u['email']): ?>
    <div>
      <h2 class="stopka-h">Kontakt</h2>
      <p><span class="email"><?= e($u['email']) ?></span></p>
    </div>
    <?php endif; ?>
  </div>
  <div class="wrap drobne przygaszony">
    <p>© <?= date('Y') ?> <?= e($u['nazwa']) ?></p>
    <p>Dane gwiazd: d3-celestial (Olaf Frohn). Efemerydy: Astronomy Engine (Don Cross). <a href="strona/licencje.txt">Licencje</a></p>
  </div>
</footer>
</body>
</html>
<?php
}

function logo(): void
{
    echo '<img class="logo" src="strona/logo.png" alt="" width="36" height="36">';
}
