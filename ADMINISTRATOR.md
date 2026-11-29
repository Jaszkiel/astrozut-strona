# Dokumentacja techniczna strony koła

Dla osoby, która zmienia wygląd, menu lub mechanikę strony. Instrukcja dodawania treści jest w `INSTRUKCJA.md`.

## Założenia

- **Bez budowania i bez bazy danych.** PHP przy każdym żądaniu czyta katalog `tresci/`. Wrzucenie pliku od razu zmienia stronę.
- **Bez zależności zewnętrznych.** Wszystkie biblioteki i czcionki leżą w `strona/lib` i `strona/czcionki`. Strona nie korzysta z CDN, Google Fonts ani zewnętrznych skryptów.
- **Kod PHP jest minimalny** i korzysta tylko z funkcji wbudowanych (`scandir`, `file_get_contents`, `preg_*`, `mb_*`, GD). Wymagania: PHP 8.1 lub nowszy, przetestowane na 8.3, napisane z myślą o 8.4. Rozszerzenia: `mbstring` (wymagane), `gd` i `exif` (opcjonalne), `iconv` (opcjonalne).
- **Markdown renderuje przeglądarka** (marked + DOMPurify, wzory przez KaTeX ładowany tylko wtedy, gdy w tekście jest `$`). PHP wypisuje źródło Markdown jako escapowany tekst (`white-space: pre-line`), więc bez JavaScriptu treść jest czytelna.

## Struktura

```
public_html/
├── index.php            strona główna (wstęp, mapa nieba, Niebo dziś, wydarzenia, wpisy, galeria)
├── wydarzenia.php       nadchodzące + historia (oś czasu, grupowana po latach)
├── wpisy.php            lista wpisów; wpisy.php?wpis=<nazwa-pliku-bez-.md> = pojedynczy wpis
├── opracowania.php      lista plików do pobrania
├── galeria.php          siatka zdjęć + podgląd w <dialog>
├── kontakt.php          e-mail z ustawień + tresci/kontakt.md
├── sprawdz.php          strona kontrolna dla redaktora (noindex, poza menu)
├── 404.php              strona „nie znaleziono” (podpinana przez .htaccess)
├── strona/
│   ├── php/funkcje.php  odczyt treści, daty, nagłówek i stopka, MENU, logo
│   ├── php/elementy.php karta wydarzenia, karta wpisu, mapa nieba, Niebo dziś
│   ├── miniatura.php    zmniejszanie zdjęć (GD) z pamięcią podręczną
│   ├── pamiec/          zmniejszone kopie zdjęć (można w każdej chwili opróżnić)
│   ├── css/strona.css   cały wygląd
│   ├── css/czcionki.css @font-face
│   ├── js/strona.js     motyw, tryb nocny, menu, Markdown, wzory, galeria, e-mail
│   ├── js/niebo.js      mapa nieba i pas Niebo dziś
│   ├── dane/niebo.json  gwiazdy i linie gwiazdozbiorów
│   ├── lib/             marked, DOMPurify, KaTeX, Astronomy Engine
│   ├── czcionki/        Syne, Atkinson Hyperlegible Next (woff2)
│   ├── ikona.svg        ikona karty przeglądarki
│   ├── licencje.txt     licencje bibliotek, danych i czcionek (podlinkowane w stopce)
│   └── htaccess-przyklad.txt
└── tresci/              treści (patrz INSTRUKCJA.md)
```

## Jak działa odczyt treści

Wszystko jest w `strona/php/funkcje.php`:

| Funkcja | Co robi |
|---|---|
| `pliki($katalog, $rozszerzenia)` | Lista plików z `tresci/<katalog>`, bez nazw zaczynających się od `_` i `.`. Sortowanie malejąco po nazwie (czyli po dacie z prefiksu). |
| `data_z_nazwy()` | Prefiks `RRRR-MM-DD` lub `RRRR-MM`. |
| `pola($tekst, $dozwolone)` | Nagłówek „Klucz: wartość” (klucze bez polskich znaków i małymi literami: `Tytuł` → `tytul`). Zwraca `[pola, reszta]`. |
| `czytaj_tekst()` | UTF-8, usuwa BOM, a gdy tekst nie jest poprawnym UTF-8, próbuje Windows-1250. |
| `galeria()`, `opracowania()`, `wpisy()` | Pliki + opisy z `.txt` / nagłówka `.md`. |
| `wydarzenia()` | Dzieli `wydarzenia.md` po liniach `## `, rozpoznaje datę (`DD.MM.RRRR[, GG:MM]` lub `RRRR-MM-DD [GG:MM]`), dzieli na nadchodzące i minione względem `time()`. Strefa czasowa: `Europe/Warsaw` (ustawiana na początku pliku). |
| `markdown($md, $katalog)` | Kontener `div[data-md]` ze źródłem. `data-obrazki` to katalog, względem którego JS rozwiązuje ścieżki obrazków i plików. |
| `naglowek()`, `stopka()` | Wspólny początek i koniec każdej strony. |

## Najczęstsze zmiany

### Menu

Tablica `MENU` na początku `strona/php/funkcje.php`:

```php
const MENU = [
    ['index.php', 'Start'],
    ['wydarzenia.php', 'Wydarzenia'],
    …
];
```

### Nowa podstrona z tekstem

1. Skopiuj `kontakt.php` jako np. `sprzet.php`.
2. Zmień tytuł w `naglowek('Sprzęt', 'sprzet.php', 'opis dla wyszukiwarek')` i plik treści, np. `czytaj_tekst(TRESCI . '/sprzet.md')`. Usuń blok z e-mailem.
3. Dodaj `['sprzet.php', 'Sprzęt']` do `MENU`.
4. Utwórz `tresci/sprzet.md`.

### Logo

Funkcja `logo()` w `funkcje.php` zwraca tymczasowy znak SVG. Podmień jej zawartość na własny kod `<svg>` (z `aria-hidden="true"`, bo obok zawsze jest nazwa koła) albo na `<img src="strona/logo.svg" alt="" width="36" height="36">`. Zaktualizuj też `strona/ikona.svg`.

### Kolory i czcionki

Na początku `strona/css/strona.css` są cztery zestawy zmiennych: ciemny (domyślny), jasny (dwa identyczne bloki: dla ustawienia systemowego i dla wyboru ręcznego) oraz tryb nocny (tylko czerwień). Zmieniaj wartości we wszystkich blokach i sprawdzaj kontrast: tekst co najmniej **4,5:1** z tłem i kartą (np. WebAIM Contrast Checker). Zmienne `--m-*` dotyczą mapy nieba, która zawsze jest nocna.

Po zmianie CSS lub JS podbij numer w adresie (`strona.css?v=2` w `naglowek()`), żeby przeglądarki pobrały nową wersję.

### Mapa nieba

`strona/js/niebo.js` rysuje na `<canvas>` rzut azymutalny równoodległy (zenit w środku, wschód po lewej, jak przy patrzeniu w górę). Pozycje Słońca, Księżyca i planet liczy Astronomy Engine. Gwiazdy (do ok. 5 mag) i linie pochodzą z `strona/dane/niebo.json`, wygenerowanego z danych d3-celestial skryptem `narzedzia/build-star-data.mjs`. Miejsce obserwacji pochodzi z `tresci/ustawienia.txt`. Ta sama informacja co w dymkach jest dostępna jako lista tekstowa (WCAG 1.1.1).

### Miniatury zdjęć

`strona/miniatura.php?plik=galeria/x.jpg&w=800`:

- dozwolone szerokości: 400, 800, 1200, 1600, 2000; plik musi leżeć w `tresci/` (sprawdzane przez `realpath`);
- wynik (WebP, gdy serwer go obsługuje, w innym wypadku JPEG/PNG) trafia do `strona/pamiec/`, a nazwa zależy od daty modyfikacji, więc podmiana zdjęcia daje nową miniaturę;
- gdy brak GD, zdjęcie ma ponad 60 Mpx, jest GIF-em, jest mniejsze niż żądana szerokość albo nie da się zapisać w `pamiec/`, wysyłany jest oryginał lub miniatura bez zapisu. Strona działa w każdym z tych przypadków.

`strona/pamiec/` musi mieć prawo zapisu dla PHP. Na typowym serwerze z PHP-FPM działającym jako właściciel konta wystarcza 755. `sprawdz.php` pokazuje, czy zapis działa.

## Wdrożenie

1. W panelu serwera wybierz PHP 8.3 lub 8.4.
2. Wgraj zawartość `public_html/` przez SFTP do `public_html` na serwerze.
3. Otwórz `/sprawdz.php`.
4. Opcjonalnie: skopiuj `strona/htaccess-przyklad.txt` jako `public_html/.htaccess` (własna strona 404, brak listowania katalogów, pamięć podręczna, przekierowanie na HTTPS). **Jeśli pojawi się błąd 500, serwer nie pozwala na któreś dyrektywy.** Usuń wtedy plik i dodawaj linie po kolei.

Aktualizacja: wgrywasz tylko zmienione pliki. Katalogu `tresci/` z paczki **nie** nadpisuj na działającej stronie, bo zawiera tylko przykładowe treści.

### Test lokalny

```
cd public_html
php -S localhost:8000
```

i otwórz http://localhost:8000. Na Windowsie PHP można zainstalować z php.net lub przez `winget install PHP.PHP.8.3`.

## Dostępność (WCAG 2.2 AA)

Sprawdzone automatycznie (axe-core: wszystkie strony, motyw ciemny, jasny i nocny, szerokość 1280 i 390 px, bez naruszeń) i ręcznie: brak przewijania w poziomie przy 320 px, obsługa klawiaturą (menu, mapa, podgląd zdjęć ze strzałkami i Esc, przewijane tabele i wzory dostępne przez Tab), `prefers-reduced-motion`, link „Przejdź do treści”, `aria-current` w menu.

Co musi pilnować redaktor (tego nie sprawdzi automat):

- opisy zdjęć (`Opis:` w galerii, `![opis]` we wpisach); `sprawdz.php` wskazuje braki;
- sensowne teksty linków („Program spotkania (PDF)”, a nie „kliknij tutaj”);
- dostępne PDF-y (z tagami);
- śródtytuły we wpisach od `##`, bez przeskakiwania poziomów.

## Bezpieczeństwo

- Treści są escapowane w PHP, a HTML z Markdown oczyszcza DOMPurify, więc wklejony `<script>` nie zadziała.
- `miniatura.php` przyjmuje tylko pliki z `tresci/` i tylko ustalone szerokości.
- Strona nie ma formularzy, logowania ani zapisu danych od odwiedzających.
- Pliki `.md` i `.txt` w `tresci/` są publicznie dostępne pod swoim adresem (szkice z `_` też). Przykładowy `.htaccess` może to zablokować.
- Dostęp przez SFTP ma tylko konto koła. Zmieniajcie hasło przy zmianie zarządu.

## Licencje

Kod strony należy do koła. Biblioteki i dane: d3-celestial (BSD-3, Olaf Frohn), Astronomy Engine (MIT, Don Cross), KaTeX (MIT), marked (MIT), DOMPurify (Apache-2.0/MPL-2.0), czcionki Syne i Atkinson Hyperlegible Next (SIL OFL 1.1). Pełne teksty są w `strona/licencje.txt`, podlinkowanym w stopce. **Nie usuwaj tego pliku ani podpisu w stopce**, bo wymagają tego licencje.

## Kopie zapasowe

Raz na semestr pobierz `public_html/` (najważniejsze jest `tresci/`). `strona/pamiec/` można pominąć.
