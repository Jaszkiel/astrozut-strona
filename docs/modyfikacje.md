# Modyfikacje strony

Jak zmieniać menu, podstrony, wygląd, teksty i działanie strony. Przed lekturą przejrzyj [Budowę strony](budowa-strony.md) — tam są nazwy plików, komponentów i klas, do których odwołuje się ten dokument.

- [Jak bezpiecznie wprowadzać zmiany](#jak-bezpiecznie-wprowadzać-zmiany)
- [Dane koła](#dane-koła)
- [Menu i linki w stopce](#menu-i-linki-w-stopce)
- [Nowa podstrona](#nowa-podstrona)
- [Strona główna](#strona-główna)
- [Teksty interfejsu](#teksty-interfejsu)
- [Logo i ikonka](#logo-i-ikonka)
- [Kolory](#kolory)
- [Czcionki](#czcionki)
- [Wygląd pojedynczego elementu](#wygląd-pojedynczego-elementu)
- [Nowy element do wstawiania w tekst](#nowy-element-do-wstawiania-w-tekst)
- [Nowe pole w treści](#nowe-pole-w-treści)
- [Nowy rodzaj treści](#nowy-rodzaj-treści)
- [Mapa nieba i „Niebo dziś”](#mapa-nieba-i-niebo-dziś)
- [Interaktywne dodatki i dane na żywo](#interaktywne-dodatki-i-dane-na-żywo)
- [Języki](#języki)
- [Czego nie ruszać](#czego-nie-ruszać)

## Jak bezpiecznie wprowadzać zmiany

1. **Pracuj lokalnie z podglądem:** `npm run dev`, adres `http://localhost:4321`. Każdy zapis pliku od razu odświeża stronę. Instalacja: [wdrożenie](wdrozenie.md#pierwsze-uruchomienie-na-własnym-komputerze).
2. **Sprawdź zmianę w czterech wariantach:** wersja polska i angielska, motyw ciemny i jasny. Do tego wąski ekran — w przeglądarce F12, ikona telefonu (tryb urządzenia), szerokość ok. 390 px. Strona nie może przewijać się w poziomie.
3. **Zbuduj stronę:** `npm run build`. Jeśli przejdzie bez błędu, zmiana jest technicznie poprawna.
4. **Zapisz zmianę jako osobny commit** z opisem, co i dlaczego zmieniono. Większe zmiany — na osobnej gałęzi z pull requestem, żeby ktoś je przejrzał.
5. **Zaktualizuj dokumentację**, jeśli zmiana zmienia sposób pracy (nowe pole, nowa podstrona, nowy komponent).

Każdą zmianę można cofnąć w historii repozytorium, więc eksperymentuj śmiało — byle nie bezpośrednio na `main`.

## Dane koła

Plik **`src/site.config.ts`**, obiekt `site`:

| Pole | Co to | Gdzie widać |
| --- | --- | --- |
| `name` | Krótka nazwa koła | nagłówek, tytuł karty przeglądarki, stopka |
| `fullName.pl`, `fullName.en` | Pełna nazwa | tytuł strony głównej (h1), stopka |
| `university.pl`, `.en` | Wydział i uczelnia | stopka |
| `email` | Adres kontaktowy | stopka |
| `address` | Adres pocztowy | stopka |
| `observer` | Współrzędne i strefa czasowa miejsca obserwacji | mapa nieba, „Niebo dziś”, kalendarz Księżyca, daty na całej stronie |
| `social` | Lista mediów społecznościowych: `label` (napis) i `url` | stopka, strona Linki |
| `joinUrl` | Adres formularza rekrutacyjnego | przyciski „Dołącz” |

Adres samej strony (potrzebny do linków w RSS i podglądach) jest w **`astro.config.mjs`**, pole `site`.

## Menu i linki w stopce

Menu jest w **`src/site.config.ts`**, na liście `menu`. Kolejność na liście = kolejność w menu.

```ts
export const menu: MenuItem[] = [
  { href: 'blog', label: { pl: 'Wpisy', en: 'Posts' } },
  { href: 'events', label: { pl: 'Wydarzenia', en: 'Events' } },
  { href: 'projects', label: { pl: 'Projekty', en: 'Projects' } },
  { href: 'gallery', label: { pl: 'Galeria', en: 'Gallery' } },
  { href: 'about', label: { pl: 'O nas', en: 'About' } },
];
```

- **`href`** to adres bez języka i bez ukośników: `'sprzet'` prowadzi do `/pl/sprzet/` na stronie polskiej i `/en/sprzet/` na angielskiej.
- **Link do innej strony internetowej:** pełny adres, np. `{ href: 'https://www.uczelnia.pl', label: { pl: 'Uczelnia', en: 'University' } }`.
- **Dodanie pozycji:** dopisz linię w odpowiednim miejscu listy. Pamiętaj o przecinku na końcu linii.
- **Usunięcie pozycji:** usuń całą linię. Strona pod tym adresem nadal istnieje, tylko nie ma do niej linku w menu.
- **Zmiana kolejności:** przestaw linie.
- Pozycja menu jest podświetlona, gdy jesteś na tej stronie lub jej podstronie.

**Ile pozycji:** od szerokości 1100 px menu i przyciski (język, motyw, tryb nocny) są w jednym wierszu; obecnie mieści się tam 6–7 krótkich pozycji. Po dodaniu pozycji sprawdź szerokość 1100 px. Jeśli pasek się zawija, podnieś próg `1100px` w `src/components/Header.astro` (w CSS i w skrypcie). Mniej ważne strony lepiej dać do stopki.

**Linki w stopce** (kolumna „Na stronie”) — lista `footerMenu` w tym samym pliku, ten sam zapis.

Kolumny stopki (dane koła, kontakt, media, „Na stronie”) układa `src/components/Footer.astro`.

## Nowa podstrona

Są trzy sposoby — wybierz najprostszy, który wystarczy.

### 1. Podstrona z tekstem (najczęściej)

Tekst, tabele, zdjęcia, wzory, pliki do pobrania. Nie wymaga programowania.

1. Utwórz `src/content/pages/<adres>/index.pl.md`, np. `src/content/pages/dla-szkol/index.pl.md`:

   ```markdown
   ---
   title: Dla szkół
   description: Pokazy nieba i warsztaty dla klas — jak nas zaprosić.
   ---

   ## Co proponujemy

   …
   ```

2. Opcjonalnie dodaj `index.en.md`. Bez niego strona angielska pokaże tekst polski z oznaczeniem „Polish only”.
3. Dodaj link w `menu` lub `footerMenu` w `src/site.config.ts`: `{ href: 'dla-szkol', label: { pl: 'Dla szkół', en: 'For schools' } }`.

Gotowe przykłady: `src/content/pages/about/` (O nas) i `src/content/pages/sprzet/` (Sprzęt koła, z tabelą, wzorem i PDF-em).

Pola nagłówka i zasady pisania: [Instrukcja redaktora → Podstrona](instrukcja-redaktora.md#podstrona). Zarezerwowanych nazw (`blog`, `events`, `projects`, `gallery`, `links`, `admin`, `pliki`, `interaktywne`) nie wolno użyć.

Jeśli podstrona potrzebuje gotowego elementu (ramka ostrzeżenia, kalendarz), nazwij plik `index.pl.mdx` i wstaw komponent — patrz [MDX](instrukcja-redaktora.md#gotowe-elementy-w-tekście-mdx).

### 2. Podstrona z własnym kodem

Dla stron, które czegoś więcej potrzebują niż tekstu: własnego układu, skryptu, wykresu, formularza. Na przykład przyszła strona z widmem z radioteleskopu.

Utwórz plik `src/pages/[lang]/<adres>.astro`, np. `src/pages/[lang]/widmo.astro` → `/pl/widmo/` i `/en/widmo/`:

```astro
---
// Część wykonywana przy budowaniu strony.
import Base from '../../layouts/Base.astro';
import PageHead from '../../components/PageHead.astro';
import { langs, type Lang } from '../../site.config';

// Utwórz tę stronę w obu językach.
export const getStaticPaths = () => langs.map((lang) => ({ params: { lang } }));
const lang = Astro.params.lang as Lang;
const pl = lang === 'pl';
---
<Base lang={lang} title={pl ? 'Widmo na żywo' : 'Live spectrum'}>
  <PageHead
    title={pl ? 'Widmo na żywo' : 'Live spectrum'}
    intro={pl ? 'Dane z radioteleskopu koła.' : 'Data from our radio telescope.'}
  />
  <section class="wrap">
    <canvas id="widmo" width="800" height="300"></canvas>
    <p class="muted" id="stan">{pl ? 'Łączenie…' : 'Connecting…'}</p>
  </section>
</Base>

<script>
  // Część wykonywana w przeglądarce.
  const stan = document.getElementById('stan');
  // … pobieranie danych, rysowanie wykresu …
</script>

<style>
  /* Wygląd tylko tej strony. */
  canvas { width: 100%; height: auto; background: var(--surface); border-radius: var(--radius); }
</style>
```

Zasady:

- Strona **musi** być w `Base` — wtedy ma nagłówek, stopkę, motywy i poprawne metadane.
- Używaj klas wspólnych (`.wrap`, `.section`, `.btn`, `.muted`) i tokenów (`var(--gold)`), żeby strona pasowała do reszty.
- Ścieżki importów liczą się od pliku: z `src/pages/[lang]/` do komponentów to `../../components/`.
- Plik w `src/pages/[lang]/` ma pierwszeństwo przed podstroną z `src/content/pages/` o tej samej nazwie — nie dubluj nazw.
- Strona tylko w jednym języku: `getStaticPaths = () => [{ params: { lang: 'pl' } }]`. Wtedy przełącznik języka na tej stronie poprowadzi do nieistniejącego adresu, więc przekaż `altHref` do `Base`, np. `altHref="/en/"`.

### 3. Gotowa strona HTML z innego narzędzia

Klikalny prototyp, symulacja, wizualizacja zrobiona osobno (np. wyeksportowana z innego programu albo napisana w czystym HTML/JS):

1. Wrzuć cały folder do `public/interaktywne/<nazwa>/` z plikiem `index.html` w środku.
2. Będzie dostępny pod `/interaktywne/<nazwa>/index.html`.
3. Osadź go na podstronie lub we wpisie (`.mdx` albo `.astro`) w izolowanej ramce:

   ```html
   <iframe
     src="/interaktywne/<nazwa>/index.html"
     title="Opis zawartości dla czytników ekranu"
     sandbox="allow-scripts"
     loading="lazy"
     style="width:100%; aspect-ratio:16/10; border:0; border-radius:10px"
   ></iframe>
   <p>Jeśli ramka się nie wyświetla: <a href="/interaktywne/<nazwa>/index.html">otwórz w osobnym oknie</a>.</p>
   ```

`sandbox` izoluje wstawioną stronę: nie zmieni wyglądu ani nie odczyta danych reszty witryny. Wstawiona strona nie dostanie motywów, tłumaczeń ani trybu nocnego, dlatego dawaj ją tylko na dedykowane podstrony i zawsze z linkiem alternatywnym. Prototyp z Figmy lepiej osadzić oficjalnym kodem osadzania z Figmy niż eksportem.

## Strona główna

Plik **`src/pages/[lang]/index.astro`**. Każda sekcja to blok `<section …> … </section>`.

| Chcesz | Jak |
| --- | --- |
| Zmienić kolejność sekcji | Przenieś cały blok `<section>…</section>` w inne miejsce |
| Usunąć sekcję | Usuń cały blok (np. galerię). Lepiej zakomentuj: `{/* … */}` |
| Zmienić tytuł (h1) | `fullName` w `src/site.config.ts` |
| Zmienić tekst pod tytułem | `'hero.lead'` w `src/i18n/ui.ts` |
| Zmienić „Czym się zajmujemy” | `homeSections` w `src/site.config.ts`: pary `['Nagłówek', 'Opis']` |
| Liczba zdjęć w galerii | `limit={6}` przy `<Gallery …>` |
| Liczba wpisów | `.slice(0, 3)` w linii `const posts = …` |
| Usunąć mapę nieba z hero | Usuń blok `<div class="hero-sky">…</div>` |

Odstępy między sekcjami daje klasa `.section` (`global.css`). Sekcja „Czym się zajmujemy” ma własne tło (`.join` w stylu strony głównej).

## Teksty interfejsu

Wszystkie stałe napisy (przyciski, nagłówki sekcji, etykiety, komunikaty) są w **`src/i18n/ui.ts`**, w dwóch blokach: `pl` i `en`. Każdy napis ma klucz, np.:

```ts
'events.signup': 'Zapisz się',   // w bloku pl
'events.signup': 'Sign up',      // w bloku en
```

- **Zmiana napisu:** popraw tekst w obu blokach. Klucza (po lewej) nie zmieniaj.
- **Nowy napis:** dodaj klucz w obu blokach, a w komponencie użyj `t('twoj.klucz')`.
- **Szukasz, skąd pochodzi napis na stronie?** Wyszukaj ten tekst w całym projekcie (w VS Code Ctrl+Shift+F). Napisy menu są w `site.config.ts`, nie w `ui.ts`.

## Logo i ikonka

- **`src/components/Logo.astro`** — logo w nagłówku, stopce i na stronie Linki. To kod SVG wewnątrz pliku.
- **`public/favicon.svg`** — ikonka w karcie przeglądarki, osobny uproszczony plik.

**Logo w SVG (zalecane):** otwórz plik SVG z logo w edytorze tekstu, skopiuj element `<svg>…</svg>` i wklej w `Logo.astro` w miejsce obecnego. Zachowaj w nowym `<svg>` atrybuty `class="logo"`, `width="36"`, `height="36"` i `aria-hidden="true"`, a atrybut `viewBox` zostaw z pliku logo. Kolory zamień na `currentColor` — wtedy logo samo dopasuje się do motywu jasnego, ciemnego i trybu nocnego. Kolor akcentu możesz ustawić jako `var(--gold)`.

**Logo tylko w PNG:**

```astro
---
import { Image } from 'astro:assets';
import logo from '../assets/logo.png';   // plik w src/assets/logo.png
---
<Image src={logo} alt="" width={36} height={36} class="logo" />
```

PNG nie zmieni koloru z motywem — sprawdź, czy jest czytelne na jasnym i ciemnym tle.

**Ikonka:** podmień `public/favicon.svg` (najlepiej uproszczony znak na pełnym tle, czytelny w 16 px). Kolor paska przeglądarki na telefonie to `theme-color` w `src/layouts/Base.astro`.

## Kolory

Wszystkie kolory to tokeny na górze **`src/styles/global.css`**. Każdy kolor występuje w czterech blokach — dla motywu ciemnego, jasnego (dwa bloki o identycznej zawartości) i trybu nocnego:

```css
:root { --gold: #f3c25b; … }                                    /* ciemny (domyślny) */
@media (prefers-color-scheme: light) {
  :root:not([data-theme='dark']) { --gold: #9a6400; … }         /* jasny według systemu */
}
:root[data-theme='light'] { --gold: #9a6400; … }                /* jasny z przełącznika */
:root[data-night] { --gold: #ff5a3c; … }                        /* tryb nocny */
```

- Zmieniając kolor, zmień go **we wszystkich blokach**, a dwa bloki jasne trzymaj identyczne.
- **Kontrast:** tekst musi być czytelny na tle. Sprawdź parę kolorów (np. `--ink` na `--sky`, `--muted` na `--surface`, `--gold-ink` na `--gold`) w darmowym narzędziu, np. WebAIM Contrast Checker. Minimum: 4,5 : 1 dla zwykłego tekstu.
- W trybie nocnym używaj wyłącznie czerwieni i czerni — inaczej tryb traci sens (adaptacja wzroku do ciemności).
- W komponentach nie wpisuj kolorów na sztywno (`#ff0000`), tylko tokeny (`var(--gold)`). Inaczej element nie zmieni się z motywem.

## Czcionki

Czcionki są dołączone do strony (nie z Google Fonts — szybciej i bez przesyłania danych odwiedzających do Google).

1. Wybierz czcionkę z polskimi znakami na [fontsource.org](https://fontsource.org) i zainstaluj: `npm install @fontsource/<nazwa>`.
2. Na górze `src/styles/global.css` podmień linie `@import '@fontsource/syne/…'` na nową czcionkę. Potrzebne są pliki `latin` i `latin-ext` (polskie znaki) dla każdej używanej grubości.
3. Zmień token `--font-display` (nagłówki) lub `--font-body` (tekst), np. `--font-display: 'Nowa Czcionka', system-ui, sans-serif;`.
4. Odinstaluj starą: `npm uninstall @fontsource/syne`.
5. Sprawdź słowa „Źródło”, „Księżyc”, „żółć” w nagłówkach i tekście.

## Wygląd pojedynczego elementu

1. Znajdź komponent: w przeglądarce kliknij element prawym przyciskiem → „Zbadaj”. Klasa elementu (np. `event`, `shot`) wskaże komponent — tabela klas w [Budowie strony](budowa-strony.md#najważniejsze-klasy-w-komponentach).
2. Otwórz komponent i zmień regułę w jego bloku `<style>`. Zmiana dotyczy tylko tego komponentu.
3. Zmianę dla całej strony (np. zaokrąglenie wszystkich kart) rób przez token w `global.css` (`--radius`).

Przykład: większa data na karcie wydarzenia — w `src/components/EventCard.astro` reguła `.day { font: 800 1.9rem/1 … }`, zmień `1.9rem` na `2.2rem`.

## Nowy element do wstawiania w tekst

Redaktorzy wstawiają komponenty w plikach `.mdx`. Nowy komponent to plik w `src/components/`. Wzór: `src/components/Uwaga.astro` (wyróżniona ramka).

```astro
---
// Parametry podawane przy wstawianiu, np. <Ramka tytul="…">
interface Props { tytul?: string }
const { tytul } = Astro.props;
---
<aside class="ramka">
  {tytul && <p class="t">{tytul}</p>}
  <slot />   <!-- tu trafia tekst wpisany między <Ramka> a </Ramka> -->
</aside>
<style>
  .ramka { border: 1px solid var(--line); border-radius: var(--radius); padding: 16px; background: var(--surface); }
  .t { font-weight: 700; }
</style>
```

Użycie we wpisie `.mdx`:

```markdown
import Ramka from '../../../components/Ramka.astro';

<Ramka tytul="Dobra rada">Zabierz czerwoną latarkę.</Ramka>
```

Dopisz nowy komponent do tabeli w [Instrukcji redaktora](instrukcja-redaktora.md#gotowe-elementy-w-tekście-mdx).

## Nowe pole w treści

Przykład: pole `speaker` (prelegent) w wydarzeniach. Zmiana w czterech miejscach:

1. **Schemat** — `src/content.config.ts`, w kolekcji `events`:

   ```ts
   speaker: z.string().optional(),
   ```

   (`.optional()` = pole nieobowiązkowe; bez tego każde wydarzenie musiałoby je mieć.)

2. **Napis** — `src/i18n/ui.ts`: `'events.speaker': 'Prelegent',` w bloku `pl` i `'events.speaker': 'Speaker',` w bloku `en`.

3. **Wyświetlanie** — `src/pages/[lang]/events/[slug].astro`, w liście `<dl class="facts">`:

   ```astro
   {d.speaker && <div><dt>{t('events.speaker')}</dt><dd>{d.speaker}</dd></div>}
   ```

   (`d.speaker && …` = pokaż tylko wtedy, gdy pole jest wypełnione.)

4. **Panel redakcyjny** — `public/admin/config.yml`, w kolekcji `events`, w `fields`:

   ```yaml
   - { name: speaker, label: Prelegent, widget: string, required: false, i18n: duplicate }
   ```

Na koniec dopisz pole do tabeli w [Instrukcji redaktora](instrukcja-redaktora.md#wydarzenie).

## Nowy rodzaj treści

Przykład: prezentacje z wykładów jako osobna lista (`/pl/talks/`).

1. **Schemat** w `src/content.config.ts`: skopiuj definicję `pages`, zmień nazwę na `talks`, katalog na `loader('talks')`, dodaj potrzebne pola (np. `date`, `speaker`). Dopisz `talks` do `export const collections`.
2. **Typ w** `src/lib/content.ts`: dopisz `'talks'` do `type Localised`.
3. **Katalog** `src/content/talks/` z pierwszą treścią.
4. **Strony:** skopiuj `src/pages/[lang]/projects/` jako `src/pages/[lang]/talks/` i zamień w obu plikach `projects` na `talks` oraz pola na nowe.
5. **Panel:** skopiuj kolekcję w `public/admin/config.yml` i dostosuj.
6. **Menu:** dodaj `talks` do `menu` w `site.config.ts`; dopisz `talks` do listy zarezerwowanych nazw w `src/pages/[lang]/[page].astro`.
7. **Dokumentacja:** dopisz rozdział w Instrukcji redaktora.

## Mapa nieba i „Niebo dziś”

- **Miejsce obserwacji:** `observer` w `src/site.config.ts` — szerokość (`lat`, stopnie, północ dodatnia), długość (`lon`, wschód dodatnia), wysokość n.p.m. (`height`, metry), nazwa miasta (`city`), strefa czasowa (`timeZone`). Strefa wpływa też na wyświetlanie wszystkich dat na stronie.
- **Liczba gwiazd:** w `scripts/build-star-data.mjs` stała `MAG_LIMIT` (obecnie 5,0 — ok. 1600 gwiazd). Po zmianie uruchom `npm run data:stars`, który zapisze nowy `src/data/sky.json`. Więcej gwiazd = większy plik i wolniejsze rysowanie na słabych telefonach.
- **Kolory mapy:** tokeny `--chart-*` w `global.css`.
- **Wyłączenie:** usuń `<SkyChart …>` lub `<SkyToday …>` ze strony głównej.
- Obliczenia „Niebo dziś” są w `src/lib/sky.ts` (biblioteka astronomy-engine).

## Interaktywne dodatki i dane na żywo

Planowane w drugiej fazie (np. widmo z radioteleskopu). Zasady z dokumentu architektury:

- Dane na żywo dostarcza **osobna usługa** (na serwerze z backendem, pod własną subdomeną), a strona ma tylko podstronę `.astro` z wykresem, który się z nią łączy (Server-Sent Events lub WebSocket). Awaria usługi nie psuje reszty strony.
- Podstrona pokazuje stan „brak danych / teleskop nieaktywny od …” zamiast pustego wykresu.
- Biblioteki z npm (np. do wykresów) instaluje się `npm install <nazwa>` i importuje w `<script>` strony — Astro dołączy je tylko do tej jednej podstrony.

## Języki

- **Dodanie języka** (np. ukraińskiego): kod języka w `astro.config.mjs` (`i18n.locales`) i `src/site.config.ts` (`Lang`, `langs`); nowy blok w `src/i18n/ui.ts`; wersje językowe wszystkich pól `{ pl, en }` w `site.config.ts`; wzorzec plików w `src/content.config.ts` (`index.{pl,en,uk}`); przełącznik języka w `Header.astro` (obecnie przełącza między dwoma). To większa zmiana — zrób ją na osobnej gałęzi.
- **Strona tylko po polsku:** prościej zostawić angielski z oznaczeniami „Polish only” niż go usuwać.

## Czego nie ruszać

| Plik / katalog | Dlaczego |
| --- | --- |
| `node_modules/`, `dist/`, `.astro/` | Tworzą się same. Usunięcie jest bezpieczne (`npm install` / `npm run build` odtworzą je), edycja — nie |
| `package-lock.json` | Zmienia się sam przy `npm install`. Commituj go, ale nie edytuj ręcznie |
| `src/data/sky.json` | Generowany przez `npm run data:stars` |
| `trailingSlash` w `astro.config.mjs` | Zmiana zmieni wszystkie adresy na stronie |
| Nazwy katalogów opublikowanych treści | Zmiana adresu psuje udostępnione linki |
