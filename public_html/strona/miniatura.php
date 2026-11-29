<?php
/**
 * Miniatury zdjęć z katalogu tresci/: zmniejsza duże zdjęcia i zapamiętuje wynik w strona/pamiec/.
 * Użycie: strona/miniatura.php?plik=galeria/2026-01-18-m42.jpg&w=800
 *
 * Gdy serwer nie ma biblioteki GD albo zdjęcie jest za duże do przetworzenia,
 * wysyła oryginał — strona działa, tylko wolniej. Pamięć podręczną można w każdej
 * chwili usunąć (cały katalog strona/pamiec/): odtworzy się sama.
 */
declare(strict_types=1);
ini_set('display_errors', '0');

const SZEROKOSCI = [400, 800, 1200, 1600, 2000];
const TYPY = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];

$tresci = realpath(__DIR__ . '/../tresci');
$plik = isset($_GET['plik']) && is_string($_GET['plik']) ? $_GET['plik'] : '';
$zrodlo = $tresci ? realpath($tresci . '/' . $plik) : false;
$roz = strtolower(pathinfo((string) $zrodlo, PATHINFO_EXTENSION));

// Tylko zdjęcia z katalogu tresci/ — nic poza nim.
if (!$zrodlo || !str_starts_with($zrodlo, $tresci . DIRECTORY_SEPARATOR) || !isset(TYPY[$roz]) || !is_file($zrodlo)) {
    http_response_code(404);
    exit('Nie ma takiego zdjęcia.');
}

$w = (int) ($_GET['w'] ?? 800);
$w = array_reduce(SZEROKOSCI, fn($c, $s) => abs($s - $w) < abs($c - $w) ? $s : $c, 800);
$mtime = filemtime($zrodlo) ?: 0;
$etag = '"' . md5($zrodlo . $mtime . $w) . '"';

header('Cache-Control: public, max-age=2592000');
header('ETag: ' . $etag);
if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
    http_response_code(304);
    exit;
}

/** Wysyła plik z dysku. */
function wyslij(string $sciezka, string $typ): never
{
    header('Content-Type: ' . $typ);
    header('Content-Length: ' . filesize($sciezka));
    readfile($sciezka);
    exit;
}

$info = @getimagesize($zrodlo);
$gd = function_exists('imagecreatetruecolor');
// Oryginał, gdy: brak GD, GIF (animacje), zdjęcie już małe albo za duże do przetworzenia (ok. 60 Mpx).
if (!$gd || !$info || $roz === 'gif' || $info[0] <= $w || $info[0] * $info[1] > 60_000_000) {
    wyslij($zrodlo, TYPY[$roz]);
}

$webp = function_exists('imagewebp');
$wyjscie = $webp ? 'webp' : ($roz === 'png' ? 'png' : 'jpg');
$pamiec = __DIR__ . '/pamiec';
$cel = $pamiec . '/' . md5($zrodlo . $mtime) . "-$w.$wyjscie";
if (is_file($cel)) {
    wyslij($cel, TYPY[$wyjscie]);
}

@ini_set('memory_limit', '512M');
$obraz = match ($roz) {
    'jpg', 'jpeg' => @imagecreatefromjpeg($zrodlo),
    'png' => @imagecreatefrompng($zrodlo),
    'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($zrodlo) : false,
    default => false,
};
if (!$obraz) {
    wyslij($zrodlo, TYPY[$roz]);
}

// Zdjęcia z telefonu bywają zapisane „na boku” z informacją o obrocie w EXIF.
if (in_array($roz, ['jpg', 'jpeg'], true) && function_exists('exif_read_data')) {
    $obrot = [3 => 180, 6 => -90, 8 => 90][(int) (@exif_read_data($zrodlo)['Orientation'] ?? 1)] ?? 0;
    if ($obrot) {
        $obraz = imagerotate($obraz, $obrot, 0) ?: $obraz;
    }
}

$sz = imagesx($obraz);
$wy = imagesy($obraz);
if ($sz > $w) {
    $nowy = imagecreatetruecolor($w, (int) round($wy * $w / $sz));
    imagealphablending($nowy, false);
    imagesavealpha($nowy, true);
    imagecopyresampled($nowy, $obraz, 0, 0, 0, 0, $w, imagesy($nowy), $sz, $wy);
    $obraz = $nowy;
}

if (!is_dir($pamiec)) {
    @mkdir($pamiec, 0755, true);
}
$tymczasowy = $cel . '.' . getmypid() . '.tmp';
$zapisano = match ($wyjscie) {
    'webp' => @imagewebp($obraz, $tymczasowy, 80),
    'png' => @imagepng($obraz, $tymczasowy, 6),
    default => @imagejpeg($obraz, $tymczasowy, 82),
};
if ($zapisano && @rename($tymczasowy, $cel)) {
    wyslij($cel, TYPY[$wyjscie]);
}

// Nie da się zapisać w pamięci podręcznej (brak uprawnień) — wysyłamy bez zapisywania.
@unlink($tymczasowy);
header('Content-Type: ' . TYPY[$wyjscie]);
match ($wyjscie) {
    'webp' => imagewebp($obraz, null, 80),
    'png' => imagepng($obraz),
    default => imagejpeg($obraz, null, 82),
};
