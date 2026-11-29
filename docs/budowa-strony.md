# Budowa strony

Jak strona jest zbudowana: katalogi, adresy, hierarchia elementów, komponenty, klasy CSS i skrypty. Czytaj, zanim zaczniesz coś zmieniać w wyglądzie lub działaniu strony.

- [Jak powstaje strona](#jak-powstaje-strona)
- [Katalogi i pliki](#katalogi-i-pliki)
- [Adresy stron i pliki, które je tworzą](#adresy-stron-i-pliki-które-je-tworzą)
- [Hierarchia elementów](#hierarchia-elementów)
- [Komponenty](#komponenty)
- [Rodzaje treści (kolekcje)](#rodzaje-treści-kolekcje)
- [Style: tokeny, klasy, motywy](#style-tokeny-klasy-motywy)
- [Skrypty działające w przeglądarce](#skrypty-działające-w-przeglądarce)
- [Języki i teksty interfejsu](#języki-i-teksty-interfejsu)
- [Biblioteki](#biblioteki)

## Jak powstaje strona

```mermaid
flowchart LR
  A["Pliki treści<br/>src/content/*.md"] --> C["Astro<br/>npm run build"]
  B["Szablony i style<br/>src/pages, src/components,<br/>src/styles"] --> C
  P["Pliki statyczne<br/>public/"] --> C
  C --> D["Gotowa strona<br/>dist/ (HTML, CSS, JS, obrazy)"]
  D --> S["Serwer uczelni"]
  S --> U["Przeglądarka"]
```

Przy budowaniu Astro:

1. wczytuje wszystkie treści i **sprawdza ich nagłówki** według schematów z `src/content.config.ts` (błąd zatrzymuje budowanie),
2. zamienia Markdown na HTML, w tym **wzory LaTeX** (KaTeX) i **zdjęcia z podpisem** (`src/lib/rehype-figure.mjs`),
3. **zmniejsza i kompresuje zdjęcia** do WebP w kilku rozmiarach,
4. tworzy każdą stronę w obu językach, pliki kalendarza `.ics` i kanały RSS,
5. kopiuje zawartość `public/` bez zmian.

Wynik to zwykłe pliki. Serwer nie uruchamia żadnego programu. Część elementów (mapa nieba, „Niebo dziś”, odliczanie, filtr projektów, podgląd zdjęć, przełączniki motywu) działa dopiero w przeglądarce, przez JavaScript — strona bez JavaScriptu nadal pokazuje całą treść.

**Ważne:** podział wydarzeń na nadchodzące i minione liczony jest przy budowaniu. Dlatego stronę trzeba przebudowywać codziennie, nawet jeśli nikt nic nie zmienił — robi to automat opisany w [wdrożeniu](wdrozenie.md#automatyczna-publikacja).

## Katalogi i pliki

```
skn-astro/
├── .github/                automaty GitHub: sprawdzanie budowania, comiesięczne aktualizacje bibliotek
├── .nvmrc                  wymagana wersja Node.js
├── astro.config.mjs        ustawienia Astro: adres strony, języki, wtyczki Markdown (wzory, podpisy zdjęć)
├── package.json            lista bibliotek i komend (npm run …)
├── package-lock.json       dokładne wersje bibliotek — nie edytuj ręcznie
├── README.md               krótki opis i szybki start
├── docs/                   ta dokumentacja (przyklady/ — gotowe pliki automatycznej publikacji)
├── public/                 pliki kopiowane bez zmian na serwer
│   ├── admin/              panel redakcyjny (Sveltia CMS): index.html i config.yml
│   ├── pliki/              pliki do pobrania (PDF), w podkatalogach według roku
│   ├── licencje.txt        licencje bibliotek i danych (generowany przy budowaniu, link w stopce)
│   └── favicon.svg         ikonka w karcie przeglądarki
├── scripts/
│   ├── build-star-data.mjs generuje dane gwiazd dla mapy nieba (src/data/sky.json)
│   └── build-licenses.mjs  zbiera licencje do public/licencje.txt (uruchamiany przed każdym budowaniem)
└── src/
    ├── site.config.ts      ★ dane koła, menu, linki w stopce, teksty sekcji „Czym się zajmujemy”
    ├── content.config.ts   schematy treści: jakie pola ma wpis, wydarzenie, projekt…
    ├── content/            ★ treści (Markdown) — tu pracują redaktorzy
    │   ├── posts/          wpisy i artykuły
    │   ├── events/         wydarzenia
    │   ├── projects/       projekty
    │   ├── photos/         astrofotografia
    │   └── pages/          podstrony (O nas, Sprzęt…)
    ├── i18n/ui.ts          ★ napisy interfejsu po polsku i angielsku
    ├── styles/global.css   ★ kolory, czcionki, odstępy i klasy wspólne dla całej strony
    ├── layouts/Base.astro  szkielet każdej strony: <head>, nagłówek, stopka
    ├── components/         elementy strony (karty, galeria, mapa nieba…)
    ├── pages/              pliki tworzące adresy stron (patrz niżej)
    ├── lib/                funkcje pomocnicze: daty, adresy, obliczenia nieba, makra LaTeX
    └── data/sky.json       katalog gwiazd i linii gwiazdozbiorów (wygenerowany)
```

Gwiazdką oznaczono pliki, które zmienia się najczęściej. Katalogi `node_modules/`, `dist/` i `.astro/` tworzą się same i nie trafiają do repozytorium.

## Adresy stron i pliki, które je tworzą

W Astro **plik w `src/pages/` = adres na stronie**. Nawias kwadratowy w nazwie oznacza część zmienną: `[lang]` to `pl` albo `en`, `[slug]` to nazwa katalogu treści.

| Adres | Plik | Co pokazuje |
| --- | --- | --- |
| `/` | `src/pages/index.astro` | Przekierowuje do `/pl/` albo `/en/` według języka przeglądarki |
| `/pl/` | `src/pages/[lang]/index.astro` | Strona główna |
| `/pl/blog/` | `src/pages/[lang]/blog/index.astro` | Lista wpisów |
| `/pl/blog/<slug>/` | `src/pages/[lang]/blog/[slug].astro` | Wpis (tylko w językach, w których istnieje) |
| `/pl/events/` | `src/pages/[lang]/events/index.astro` | Nadchodzące i minione wydarzenia |
| `/pl/events/<slug>/` | `src/pages/[lang]/events/[slug].astro` | Wydarzenie |
| `/pl/events/<slug>.ics` | `src/pages/[lang]/events/[slug].ics.ts` | Plik kalendarza dla wydarzenia |
| `/pl/projects/` | `src/pages/[lang]/projects/index.astro` | Projekty z filtrem tagów |
| `/pl/projects/<slug>/` | `src/pages/[lang]/projects/[slug].astro` | Projekt |
| `/pl/gallery/` | `src/pages/[lang]/gallery/index.astro` | Galeria astrofotografii |
| `/pl/links/` | `src/pages/[lang]/links/index.astro` | „Link w bio” dla Instagrama |
| `/pl/rss.xml` | `src/pages/[lang]/rss.xml.ts` | Kanał RSS wpisów |
| `/pl/<nazwa>/` | `src/pages/[lang]/[page].astro` | Podstrona z `src/content/pages/<nazwa>/` (np. `/pl/about/`, `/pl/sprzet/`) |
| `/404.html` | `src/pages/404.astro` | Strona „nie znaleziono” |
| `/admin/` | `public/admin/index.html` | Panel redakcyjny |
| `/pliki/…` | `public/pliki/…` | Pliki do pobrania |

Każdy adres istnieje w wersji `/pl/…` i `/en/…`. Wszystkie adresy kończą się ukośnikiem `/` (ustawienie `trailingSlash: 'always'`).

## Hierarchia elementów

Każda strona składa się tak samo: szkielet `Base` z nagłówkiem i stopką, a w środku treść konkretnej strony.

```mermaid
flowchart TD
  Base["layouts/Base.astro<br/>&lt;html&gt;, &lt;head&gt;, motyw"] --> Header["components/Header.astro<br/>logo, menu, język, motyw, tryb nocny"]
  Base --> Main["&lt;main id=main&gt;<br/>treść strony"]
  Base --> Footer["components/Footer.astro<br/>kontakt, media, linki"]
  Header --> Logo1["Logo.astro"]
  Footer --> Logo2["Logo.astro"]
```

**Strona główna** (`src/pages/[lang]/index.astro`), od góry:

```mermaid
flowchart TD
  H["Hero: section.hero<br/>tytuł, opis, przycisk Dołącz, najbliższe wydarzenie"] --> SC["SkyChart.astro<br/>mapa nieba"]
  H --> ST["SkyToday.astro<br/>pas Niebo dziś"]
  ST --> EV["Najbliższe wydarzenia: ul.strip<br/>EventCard.astro × n + Countdown.astro"]
  EV --> PR["Projekty<br/>ProjectGrid.astro → ProjectCard.astro × n"]
  PR --> GA["Astrofotografia<br/>Gallery.astro (6 najnowszych)"]
  GA --> PO["Z bloga<br/>PostList.astro (3 najnowsze)"]
  PO --> JO["Czym się zajmujemy: section.join<br/>teksty z site.config.ts → homeSections"]
```

**Pozostałe strony**

| Strona | Elementy (od góry) |
| --- | --- |
| Lista wpisów | `PageHead` → `PostList` |
| Wpis | nagłówek wpisu (meta, tytuł, opis, tagi) → zdjęcie `cover` → `div.prose` z treścią → `Downloads` |
| Lista wydarzeń | `PageHead` → nadchodzące (`EventCard` × n) → minione (`EventCard` × n) → `Countdown` |
| Wydarzenie | meta i tytuł → odliczanie → termin i miejsce → przyciski (zapisy, kalendarz) → `div.prose` → `Downloads` |
| Projekty | `PageHead` → `ProjectGrid` |
| Projekt | meta i tytuł → opis → `cover` → `div.prose` → `Downloads` |
| Galeria | `PageHead` → `Gallery` (wszystkie zdjęcia) |
| Podstrona | `PageHead` (tytuł i opis z nagłówka) → `cover` → `div.prose` → `Downloads` |
| Linki | `Logo` → lista przycisków (najbliższe wydarzenie, dołącz, najnowszy wpis, galeria, media) |

## Komponenty

Komponent to plik `.astro` w `src/components/`. Ma trzy części: między `---` kod wykonywany przy budowaniu (dane, obliczenia), potem HTML, na końcu opcjonalnie `<script>` (działa w przeglądarce) i `<style>` (wygląd tylko tego komponentu).

| Komponent | Co robi | Parametry | Gdzie użyty | JS w przeglądarce |
| --- | --- | --- | --- | --- |
| `Header` | Pasek górny: logo, menu z `site.config.ts`, przełącznik języka, motywu i trybu nocnego. Poniżej 1100 px menu rozwijane przyciskiem | `lang`, `altHref` (adres strony w drugim języku) | `Base` | tak: motyw, tryb nocny, menu |
| `Footer` | Stopka: dane koła, e-mail, media, RSS, linki z `footerMenu` | `lang` | `Base` | nie |
| `Logo` | Znak koła (SVG) | — | `Header`, `Footer`, strona Linki | nie |
| `PageHead` | Tytuł strony i opis pod nim | `title`, `intro?`, `lang?` (język tytułu, gdy inny niż strony) + dodatkowa treść w środku | listy, podstrony | nie |
| `SkyChart` | Mapa nieba nad miejscem z `site.config.ts`, suwak czasu, nazwy po dotknięciu, rozwijana lista obiektów nad horyzontem (tekstowa wersja mapy) | `lang` | strona główna | tak (dane `src/data/sky.json`, biblioteka astronomy-engine) |
| `SkyToday` | Zachód Słońca, ciemność, faza Księżyca, planety, najbliższa pełnia | `lang` | strona główna | tak (przelicza na bieżący dzień) |
| `EventCard` | Karta wydarzenia z datą, rodzajem, miejscem | `lang`, `event`, `countdown?`, `level?` | strona główna, wydarzenia | nie (odliczanie robi `Countdown`) |
| `Countdown` | Odlicza czas do wydarzeń oznaczonych `data-countdown` | — | strona główna, wydarzenia | tak |
| `ProjectGrid` | Siatka projektów z przyciskami filtrowania po tagach | `lang`, `projects`, `level?` | strona główna, projekty | tak: filtr |
| `ProjectCard` | Karta projektu ze zdjęciem i statusem | `lang`, `project`, `level?` | `ProjectGrid` | nie |
| `Gallery` | Siatka zdjęć i podgląd pełnoekranowy z danymi sesji | `lang`, `photos`, `limit?` | strona główna, galeria | tak: podgląd, strzałki |
| `PostList` | Lista wpisów z miniaturami | `lang`, `posts`, `level?` (poziom nagłówków tytułów: 2 lub 3) | strona główna, lista wpisów | nie |
| `Downloads` | Ramka „Do pobrania” z rozmiarem plików | `lang`, `files` | wpis, wydarzenie, projekt, podstrona | nie |
| `MoonCalendar` | Kalendarz faz Księżyca na miesiąc | `year`, `month`, `lang` | wpisy MDX | nie |
| `Uwaga` | Wyróżniona ramka w tekście (informacja / ostrzeżenie) | `rodzaj?` (`info`, `ostrzezenie`), `tytul?` + treść w środku | wpisy MDX | nie |

Szkielet `src/layouts/Base.astro` przyjmuje: `lang`, `title?` (tytuł w karcie przeglądarki), `description?` (opis dla wyszukiwarek i podglądu linku), `altHref?` (adres w drugim języku), `image?` (obrazek podglądu linku).

## Rodzaje treści (kolekcje)

Schematy są w `src/content.config.ts`. Szczegółowy opis pól dla redaktorów: [Instrukcja redaktora](instrukcja-redaktora.md).

| Kolekcja | Katalog | Pliki | Pola wymagane | Pola opcjonalne |
| --- | --- | --- | --- | --- |
| `posts` | `src/content/posts/<slug>/` | `index.pl.md(x)`, `index.en.md(x)` | `title`, `description`, `date`, `author` | `kind`, `tags`, `cover`, `coverAlt`, `draft`, `files` |
| `events` | `src/content/events/<slug>/` | jw. | `title`, `description`, `kind`, `start`, `place` | `end`, `signup`, `weatherDependent`, `files` |
| `projects` | `src/content/projects/<slug>/` | jw. | `title`, `summary`, `status` | `tags`, `cover`, `coverAlt`, `lead`, `order`, `files` |
| `pages` | `src/content/pages/<slug>/` | jw. | `title`, `description` | `cover`, `coverAlt`, `files` |
| `photos` | `src/content/photos/<slug>/` | `index.md` (oba języki w polach) | `title.pl`, `object`, `image`, `alt.pl`, `author`, `date` | `title.en`, `alt.en`, `optics`, `camera`, `exposure`, `place`, `sample` |

Funkcja `getLocalised(kolekcja, język)` w `src/lib/content.ts` zwraca treści w danym języku, a brakujące tłumaczenie zastępuje wersją polską z oznaczeniem `fallback: true`. Każdy element dostaje też `slug` (nazwę katalogu) i `available` (listę istniejących języków).

## Style: tokeny, klasy, motywy

### Gdzie są style

- **`src/styles/global.css`** — style wspólne: tokeny (kolory, czcionki, rozmiary), wygląd nagłówków i linków, klasy wspólne, wygląd tekstu artykułów (`.prose`), motywy.
- **`<style>` w każdym komponencie** — wygląd tylko tego komponentu. Astro automatycznie ogranicza te reguły do danego komponentu, więc klasa `.grid` w `Gallery.astro` nie wpływa na `.grid` w `ProjectGrid.astro`. Żeby z komponentu nadać styl elementowi wstawionemu z zewnątrz, używa się `:global(...)` (przykład: `Gallery.astro`, `.lb-info :global(dl)`).

### Tokeny (zmienne CSS)

Zdefiniowane na górze `global.css`, w bloku `:root`. Używane jako `var(--nazwa)`.

| Token | Znaczenie |
| --- | --- |
| `--sky` | Tło strony |
| `--surface`, `--surface-2` | Tło kart, stopki, ramek (jaśniejsze od tła) |
| `--line` | Linie i obramowania |
| `--ink` | Główny kolor tekstu |
| `--muted` | Tekst drugorzędny (opisy, daty) |
| `--gold` | Akcent: przyciski, linki aktywne, daty |
| `--gold-ink` | Tekst na złotym przycisku |
| `--teal` | Drugi akcent: tagi, odliczanie, status „Działa” |
| `--sky-deep`, `--sky-edge` | Gradient tarczy mapy nieba |
| `--chart-*` | Kolory rysunku mapy nieba (zawsze nocne) |
| `--font-display` | Czcionka nagłówków (Syne) |
| `--font-body` | Czcionka tekstu (Atkinson Hyperlegible Next) |
| `--step--1` … `--step-4` | Skala rozmiarów tekstu: mały, podstawowy, h3, h2 w artykule, h2, h1 |
| `--wrap` | Maksymalna szerokość treści (1180 px) |
| `--measure` | Maksymalna szerokość linii tekstu artykułu (68 znaków) |
| `--radius` | Zaokrąglenie rogów kart i zdjęć |
| `--gutter`, `--gutter-r` | Margines boczny (min. 16 px, z uwzględnieniem wycięć ekranu telefonu) |

### Motywy

Ten sam zestaw tokenów ma cztery wersje wartości:

| Motyw | Kiedy działa | Blok w `global.css` |
| --- | --- | --- |
| Ciemny (domyślny) | domyślnie | `:root { … }` |
| Jasny | system użytkownika w trybie jasnym, przełącznik w pozycji „Auto” | `@media (prefers-color-scheme: light) { :root:not([data-theme='dark']) { … } }` |
| Jasny wymuszony | przełącznik „Jasny” → `<html data-theme="light">` | `:root[data-theme='light'] { … }` |
| Tryb nocny (czerwony) | przycisk „Tryb nocny” → `<html data-night>` | `:root[data-night] { … }` |

Wybór motywu i trybu nocnego przeglądarka zapamiętuje w `localStorage` (klucze `theme` i `night`). Skrypt w `Base.astro` ustawia je przed narysowaniem strony, żeby nie mignęła w złych kolorach.

### Klasy wspólne (z `global.css`)

| Klasa | Do czego |
| --- | --- |
| `.wrap` | Kontener: wyśrodkowany, szerokość do `--wrap`, marginesy boczne |
| `.section` | Sekcja strony z odstępem góra/dół |
| `.section-head` | Wiersz nagłówka sekcji: tytuł po lewej, link „Wszystkie…” po prawej |
| `.more` | Link „Wszystkie…” ze złotym podkreśleniem |
| `.btn` + `.btn-primary` | Główny przycisk (złoty) |
| `.btn` + `.btn-ghost` | Przycisk drugorzędny (obramowany) |
| `.chip` | Etykieta w pigułce, np. rodzaj wydarzenia. `data-tone="active"` (turkusowa) lub `"building"` (złota) |
| `.muted` | Tekst w kolorze drugorzędnym |
| `.tnum` | Cyfry o stałej szerokości (daty, godziny w kolumnach) |
| `.prose` | Treść artykułu z Markdown: odstępy akapitów, tabele, cytaty, wzory, zdjęcia z podpisem |
| `.visually-hidden` | Tekst niewidoczny, ale czytany przez czytniki ekranu |

### Najważniejsze klasy w komponentach

| Klasa | Komponent | Element |
| --- | --- | --- |
| `.site-header`, `.bar`, `.brand`, `.menu`, `.tools`, `.lang`, `.tool`, `.night` | `Header` | pasek, logo z nazwą, menu, przyciski |
| `.site-footer`, `.grid`, `.fine` | `Footer` | stopka, kolumny, dolny wiersz |
| `.hero`, `.hero-text`, `.lead`, `.cta`, `.next`, `.hero-sky` | strona główna | sekcja otwierająca |
| `.strip` | strona główna | przewijany poziomo pas wydarzeń |
| `.join`, `.sections` | strona główna | sekcja „Czym się zajmujemy” |
| `.event`, `.when`, `.what`, `.countdown` | `EventCard` | karta wydarzenia |
| `.project`, `.cover`, `.body`, `.tags` | `ProjectCard` | karta projektu |
| `.filters` | `ProjectGrid` | przyciski filtrowania |
| `.shot`, `.cap`, `.lightbox` | `Gallery` | miniatura, podpis, podgląd pełnoekranowy |
| `.posts`, `.post`, `.thumb` | `PostList` | lista wpisów |
| `.downloads` | `Downloads` | ramka plików do pobrania |
| `.sky`, `.sky-stage`, `.sky-controls` | `SkyChart` | mapa nieba i sterowanie |
| `.today` | `SkyToday` | pas „Niebo dziś” |

### Szerokości ekranu (punkty przełamania)

Strona projektowana jest najpierw na telefon. Większe ekrany dostają więcej kolumn:

| Od szerokości | Zmiana |
| --- | --- |
| 480 px | sterowanie mapą nieba w jednym wierszu, pełny kalendarz Księżyca |
| 560 px | miniatura wpisu obok tekstu zamiast nad nim |
| 600 px | w galerii widać dane ekspozycji pod miniaturą |
| 900 px | galeria w 3 kolumnach, pierwsze zdjęcie powiększone; „Niebo dziś” w jednym wierszu |
| 960 px | hero w dwóch kolumnach; trzy wydarzenia obok siebie |
| 1100 px | menu zawsze widoczne zamiast przycisku „Menu” |

## Skrypty działające w przeglądarce

| Skrypt | Gdzie | Działa na | Bez JavaScriptu |
| --- | --- | --- | --- |
| Motyw i tryb nocny | `Header.astro`, `Base.astro` | `[data-theme-toggle]`, `[data-night-toggle]`, atrybuty `data-theme`, `data-night` na `<html>` | motyw według systemu, bez przełączania |
| Menu na dużym ekranie | `Header.astro` | `details.menu` | menu rozwijane przyciskiem |
| Przewijanie szerokich tabel i wzorów z klawiatury | `Base.astro` | `.prose table`, `.prose .katex-display` (dostają `tabindex`, gdy są szersze niż ekran) | przewijanie tylko myszą/palcem |
| Mapa nieba | `SkyChart.astro` | `figure.sky`, `<canvas>` | komunikat „Mapa nieba wymaga JavaScriptu” |
| Niebo dziś | `SkyToday.astro` | `section.today [data-f]` | wartości z dnia budowania strony |
| Odliczanie | `Countdown.astro` | `[data-countdown]` wewnątrz elementu z `data-start` i `data-end` | brak odliczania |
| Filtr projektów | `ProjectGrid.astro` | `[data-project-grid]`, `[data-tags]` | widać wszystkie projekty |
| Podgląd zdjęć | `Gallery.astro` | `[data-gallery]`, `<dialog>` | same miniatury |

## Języki i teksty interfejsu

- Języki: `pl` (domyślny) i `en`, ustawione w `astro.config.mjs` (`i18n`) i `src/site.config.ts` (`langs`).
- **Napisy interfejsu** (przyciski, nagłówki sekcji, etykiety): `src/i18n/ui.ts`, w parach polski/angielski pod tym samym kluczem, np. `'events.signup': 'Zapisz się'`. W kodzie używane jako `t('events.signup')`.
- **Dane koła, menu, stopka, sekcje strony głównej**: `src/site.config.ts`, z wersją `pl` i `en`.
- **Treści**: osobne pliki `index.pl.md` i `index.en.md`.
- Adres strony w drugim języku liczy się sam (zamiana `/pl/` na `/en/`). Wpis bez tłumaczenia prowadzi z wersji angielskiej do listy wpisów.

## Biblioteki

| Biblioteka | Do czego | Licencja |
| --- | --- | --- |
| Astro | Budowanie strony | MIT |
| @astrojs/mdx | Komponenty w treści (`.mdx`) | MIT |
| @astrojs/rss | Kanał RSS | MIT |
| @astrojs/markdown-remark, remark-math, rehype-katex, KaTeX | Markdown i wzory | MIT |
| sharp | Przetwarzanie zdjęć przy budowaniu | Apache 2.0 |
| astronomy-engine | Pozycje Słońca, Księżyca i planet | MIT |
| d3-celestial (tylko dane) | Katalog gwiazd i linie gwiazdozbiorów | BSD-3 (wymaga podania autora — jest w stopce) |
| @fontsource/syne, @fontsource/atkinson-hyperlegible-next | Czcionki dołączone do strony | SIL OFL 1.1 |
| Sveltia CMS (ładowany z unpkg w `/admin/`) | Panel redakcyjny | MIT |

Dokładne wersje są w `package.json`. Aktualizacje: [Utrzymanie](utrzymanie.md#aktualizacje-bibliotek).

Licencje bibliotek i danych, które trafiają do przeglądarki odwiedzających (dane gwiazd, Astronomy Engine, KaTeX, czcionki), są zbierane automatycznie przed każdym budowaniem do `public/licencje.txt` (skrypt `scripts/build-licenses.mjs`). Link „Licencje” w stopce spełnia warunek tych licencji: dołączenie informacji o autorze i treści licencji. Nie usuwaj go. Dodając nową bibliotekę używaną w przeglądarce, dopisz ją w tym skrypcie.
