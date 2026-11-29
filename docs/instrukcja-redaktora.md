# Instrukcja redaktora

Jak dodawać i zmieniać treści na stronie: wpisy, artykuły ze zdjęciami, pliki PDF, wydarzenia, projekty, zdjęcia do galerii i podstrony. Nie musisz znać HTML.

- [Dwa sposoby pracy](#dwa-sposoby-pracy)
- [Zasada: jeden katalog = jedna treść](#zasada-jeden-katalog--jedna-treść)
- [Nagłówek pliku (frontmatter)](#nagłówek-pliku-frontmatter)
- [Wpis lub artykuł](#wpis-lub-artykuł)
- [Zdjęcia w artykule](#zdjęcia-w-artykule)
- [Pliki do pobrania (PDF, prezentacje)](#pliki-do-pobrania-pdf-prezentacje)
- [Formatowanie tekstu (Markdown)](#formatowanie-tekstu-markdown)
- [Wzory (LaTeX)](#wzory-latex)
- [Gotowe elementy w tekście (MDX)](#gotowe-elementy-w-tekście-mdx)
- [Wydarzenie](#wydarzenie)
- [Projekt](#projekt)
- [Zdjęcie do galerii (astrofotografia)](#zdjęcie-do-galerii-astrofotografia)
- [Podstrona](#podstrona)
- [Wersja angielska](#wersja-angielska)
- [Szkice i podgląd przed publikacją](#szkice-i-podgląd-przed-publikacją)
- [Zmiana adresu i usuwanie treści](#zmiana-adresu-i-usuwanie-treści)
- [Lista kontrolna przed publikacją](#lista-kontrolna-przed-publikacją)
- [Gdy budowanie się nie udaje](#gdy-budowanie-się-nie-udaje)

## Dwa sposoby pracy

**Panel redakcyjny (docelowo, dla większości redaktorów).** Wchodzisz na `https://<adres-strony>/admin/`, logujesz się kontem GitHub lub GitLab z dostępem do repozytorium koła i wypełniasz formularz. Panel sam tworzy pliki opisane niżej, a strona przebudowuje się automatycznie. Panel trzeba najpierw skonfigurować — patrz [wdrożenie](wdrozenie.md#panel-redakcyjny-admin).

**Bezpośrednio w plikach (zawsze działa).** Edytujesz pliki w repozytorium: na stronie GitHuba/GitLaba (przycisk „Edit”/„Add file”) albo na swoim komputerze w edytorze, np. VS Code. Ten sposób daje pełną kontrolę i jest opisany w tej instrukcji krok po kroku. Panel robi dokładnie to samo za ciebie, więc ta wiedza przyda się też przy pracy w panelu.

## Zasada: jeden katalog = jedna treść

Każdy wpis, wydarzenie, projekt czy podstrona to **osobny katalog**. W nim:

- `index.pl.md` — wersja polska (wymagana),
- `index.en.md` — wersja angielska (opcjonalna),
- zdjęcia używane w tej treści.

Nazwa katalogu staje się adresem strony:

```
src/content/posts/radioteleskop-start/index.pl.md   →   /pl/blog/radioteleskop-start/
src/content/posts/radioteleskop-start/index.en.md   →   /en/blog/radioteleskop-start/
```

**Zasady nazw katalogów i plików:** małe litery, cyfry i myślniki. Bez spacji, polskich znaków, wielkich liter i kropek. Dobrze: `noc-perseidow-2027`. Źle: `Noc Perseidów 2027`. Nazwę wybierz starannie — zmiana później psuje linki udostępnione w mediach społecznościowych.

| Rodzaj treści | Katalog | Adres na stronie |
| --- | --- | --- |
| Wpisy i artykuły | `src/content/posts/<nazwa>/` | `/pl/blog/<nazwa>/` |
| Wydarzenia | `src/content/events/<rrrr-mm-dd-nazwa>/` | `/pl/events/<rrrr-mm-dd-nazwa>/` |
| Projekty | `src/content/projects/<nazwa>/` | `/pl/projects/<nazwa>/` |
| Zdjęcia do galerii | `src/content/photos/<nazwa>/index.md` | w galerii `/pl/gallery/` |
| Podstrony | `src/content/pages/<nazwa>/` | `/pl/<nazwa>/` |
| Pliki do pobrania | `public/pliki/<rok>/` | `/pliki/<rok>/<plik>` |

Najprościej zacząć od skopiowania istniejącego katalogu podobnej treści i podmiany zawartości.

## Nagłówek pliku (frontmatter)

Każdy plik treści zaczyna się blokiem danych między dwiema liniami `---`. Pod nim jest właściwy tekst.

```markdown
---
title: Noc Perseidów 2027
description: Relacja z obozu obserwacyjnego w Bieszczadach.
date: 2027-08-16
author: Sekcja Obserwacyjna
tags: [meteory, relacja]
---

Tu zaczyna się treść wpisu…
```

Zasady zapisu (format YAML), bo tu najczęściej zdarzają się błędy:

- Każde pole to `nazwa: wartość`, nazwa małymi literami, dokładnie jak w tabelach niżej.
- **Jeśli wartość zawiera dwukropek, `#` albo zaczyna się od cudzysłowu lub nawiasu — weź ją w cudzysłów:** `title: "Relacja: noc Perseidów"`.
- Daty zapisuj jako `RRRR-MM-DD`, np. `2027-08-16`.
- Listy zapisuj w nawiasach kwadratowych `[meteory, relacja]` albo w kolejnych liniach z myślnikiem i wcięciem dwiema spacjami.
- Wcięcia robisz spacjami, nigdy tabulatorem.
- Pola opcjonalne możesz po prostu pominąć.

Strona sprawdza nagłówek przy każdym budowaniu. Jeśli brakuje wymaganego pola albo ma zły format, budowanie się zatrzyma i wskaże plik i pole — strona z błędem nie trafi na serwer.

## Wpis lub artykuł

Wpisy pojawiają się na liście `/pl/blog/`, trzy najnowsze także na stronie głównej, i w kanale RSS.

**Krok po kroku**

1. Utwórz katalog `src/content/posts/<nazwa-wpisu>/`.
2. Utwórz w nim plik `index.pl.md` z nagłówkiem i treścią (wzór niżej).
3. Jeśli wpis ma zdjęcia, wrzuć je do tego samego katalogu.
4. Opcjonalnie dodaj `index.en.md` z tłumaczeniem.
5. Zapisz zmianę (commit). Strona przebuduje się sama.

**Wzór**

```markdown
---
title: Budujemy radioteleskop na linię wodoru 21 cm
description: Ruszył nasz największy projekt. Jedno–dwa zdania widoczne na liście wpisów i w podglądzie linku.
date: 2026-10-14
author: Zespół Radio
kind: news
tags: [radio, projekt]
cover: ./okladka.jpg
coverAlt: Czasza anteny na dachu wydziału
---

Pierwszy akapit treści…

## Śródtytuł

Dalsza treść…
```

**Pola wpisu**

| Pole | Wymagane | Co wpisać |
| --- | --- | --- |
| `title` | tak | Tytuł wpisu |
| `description` | tak | 1–2 zdania. Widoczne na liście wpisów, pod tytułem i w podglądzie linku na Facebooku/LinkedIn |
| `date` | tak | Data publikacji, `RRRR-MM-DD`. Wpisy są sortowane od najnowszego |
| `author` | tak | Osoba lub sekcja |
| `kind` | nie | `news` (aktualność, domyślnie), `article` (artykuł popularnonaukowy), `report` (relacja) |
| `tags` | nie | Lista słów kluczowych, np. `[radio, projekt]` |
| `cover` | nie | Zdjęcie główne, np. `./okladka.jpg` (plik w katalogu wpisu) |
| `coverAlt` | nie, ale zalecane przy `cover` | Opis zdjęcia dla osób niewidomych |
| `draft` | nie | `true` ukrywa wpis na opublikowanej stronie (szkic) |
| `files` | nie | Pliki do pobrania — patrz [niżej](#pliki-do-pobrania-pdf-prezentacje) |

W treści zaczynaj śródtytuły od `##`. Pojedynczy `#` to poziom tytułu wpisu, który strona dodaje sama.

## Zdjęcia w artykule

**Gdzie trzymać zdjęcia:** w tym samym katalogu co plik wpisu. Dla wielu zdjęć możesz utworzyć podkatalog, np. `img/`.

```
src/content/posts/perseidy-2027/
├── index.pl.md
├── okladka.jpg          ← zdjęcie główne (pole cover)
├── bolid.jpg            ← zdjęcie w treści
└── img/
    └── mapa-nieba.png
```

**Zdjęcie główne** (nad treścią, na liście wpisów i w podglądzie): w nagłówku `cover: ./okladka.jpg` i `coverAlt: opis`.

**Zdjęcie w treści** — w miejscu, gdzie ma się pojawić, osobny akapit (pusta linia przed i po):

```markdown
![Opis dla osób niewidomych](./bolid.jpg "Podpis widoczny pod zdjęciem.")
```

- Tekst w nawiasach kwadratowych to **opis alternatywny**: co jest na zdjęciu, dla czytników ekranu. Nie zostawiaj go pustego.
- Tekst w cudzysłowie to **podpis** wyświetlany pod zdjęciem. Bez cudzysłowu zdjęcie pojawi się bez podpisu.
- Ścieżka zaczyna się od `./`, czyli „ten sam katalog”. Z podkatalogu: `./img/mapa-nieba.png`.

Przykład działający na stronie: wpis `src/content/posts/radioteleskop-start/` (wykres widma z podpisem).

**Przygotowanie plików**

| | Zalecenie |
| --- | --- |
| Format | JPG dla zdjęć, PNG dla wykresów i zrzutów ekranu, SVG dla rysunków wektorowych |
| Rozmiar | Dłuższy bok do ok. 2400 px, plik do ok. 5 MB. Strona sama zmniejszy i skompresuje zdjęcie (do WebP) |
| Nazwa pliku | Małe litery, bez spacji i polskich znaków: `bolid-13-08.jpg` |
| Prawa | Publikuj tylko zdjęcia własne lub z wyraźną zgodą autora. Podaj autora w podpisie lub w tekście |
| Osoby na zdjęciach | Potrzebna zgoda na publikację wizerunku (RODO) |

**Nie wrzucaj zdjęć do `public/`.** Pliki z `public/` nie są zmniejszane ani kompresowane, więc strona ładowałaby się wolno. `public/` jest tylko dla plików do pobrania.

**Nie wstawiaj zdjęć z cudzych stron przez link** (`![…](https://…)`). Obrazek zniknie, gdy tamta strona go usunie, a to zwykle też naruszenie praw autorskich.

## Pliki do pobrania (PDF, prezentacje)

Pliki do pobrania leżą w katalogu **`public/pliki/`**, w podkatalogach według roku:

```
public/pliki/
└── 2026/
    ├── sciagawka-teleskop.pdf
    └── wyklad-pulsary-slajdy.pdf
```

Wszystko z `public/` trafia na serwer bez zmian, pod tym samym adresem bez słowa `public`:
`public/pliki/2026/sciagawka-teleskop.pdf` → `https://<adres-strony>/pliki/2026/sciagawka-teleskop.pdf`.

Plik możesz podpiąć na dwa sposoby. Można użyć obu naraz.

**1. Ramka „Do pobrania” pod treścią** — w nagłówku wpisu, wydarzenia, projektu lub podstrony:

```yaml
files:
  - title: Ściągawka — parametry teleskopu
    file: /pliki/2026/sciagawka-teleskop.pdf
  - title: Slajdy z wykładu o pulsarach
    file: /pliki/2026/wyklad-pulsary-slajdy.pdf
```

Strona sama dopisze typ i rozmiar pliku, np. „(PDF, 45 kB)”. Jeśli pliku nie ma pod podaną ścieżką, budowanie się zatrzyma z komunikatem „Brak pliku do pobrania” — dzięki temu na stronie nie będzie martwych linków.

**2. Link w tekście:**

```markdown
Wszystkie wzory zebraliśmy na jednej stronie: [pobierz ściągawkę (PDF)](/pliki/2026/sciagawka-teleskop.pdf).
```

Przykład obu sposobów: wpis `ile-swiatla-zbiera-teleskop` i podstrona `sprzet`.

**Zasady**

- Ścieżka zawsze zaczyna się od `/pliki/`.
- Nazwy plików jak katalogi: małe litery, myślniki, bez spacji i polskich znaków.
- Prezentacje publikuj jako **PDF** (w PowerPoincie: Plik → Eksportuj → PDF, z zaznaczoną opcją „Znaczniki struktury dokumentu dla ułatwień dostępu”; w LaTeX/Beamer PDF powstaje od razu, a pakiet `tagpdf` dodaje znaczniki). Otagowany PDF da się przeczytać czytnikiem ekranu. Plików `.pptx`/`.docx` nie publikuj — nie każdy je otworzy, a łatwo w nich zostawić ukryte notatki.
- Pliki powyżej ok. 20 MB (nagrania, surowe dane, duże archiwa) nie powinny trafiać do repozytorium. Wrzuć je do zewnętrznego serwisu (dysk uczelniany, Zenodo dla danych, YouTube dla wideo) i podaj w tekście zwykły link.
- Sprawdź PDF przed publikacją: czy nie zawiera danych osobowych, notatek prelegenta albo cudzych materiałów bez zgody.

## Formatowanie tekstu (Markdown)

| Chcesz | Piszesz | Efekt |
| --- | --- | --- |
| Śródtytuł | `## Śródtytuł` (niższy: `### …`) | nagłówek sekcji |
| Pogrubienie | `**ważne**` | **ważne** |
| Kursywa | `*nazwa łacińska*` | *nazwa łacińska* |
| Link do innej strony | `[tekst](https://example.com)` | link |
| Link wewnątrz strony | `[Sprzęt koła](/pl/sprzet/)` | link (zacznij od `/pl/` lub `/en/`, zakończ `/`) |
| Lista punktowana | `- element` w każdej linii | lista |
| Lista numerowana | `1. krok` w każdej linii | lista |
| Cytat / wyróżnienie | `> tekst` | ramka z linią z lewej |
| Przypis | `tekst[^1]` i na końcu `[^1]: treść przypisu` | przypis na dole |
| Kod | `` `kod` `` lub blok w potrójnych `` ``` `` | czcionka maszynowa |
| Nowy akapit | pusta linia | akapit |

**Tabela:**

```markdown
| Instrument | Średnica | Do czego |
| --- | --- | --- |
| Newton | 200 mm | planety |
| Lornetka 10×50 | 50 mm | meteory |
```

Szeroka tabela na telefonie przewija się w poziomie, więc nie trzeba jej skracać.

## Wzory (LaTeX)

Wzory piszesz jak w LaTeX. Strona zamienia je na gotowy wygląd przy budowaniu.

- W linii tekstu: `$E = mc^2$`
- Jako osobny, wyśrodkowany wzór — w osobnych liniach:

```markdown
$$
v_r = c \, \frac{\nu_0 - \nu}{\nu_0}
$$
```

**Przecinek dziesiętny po polsku:** pisz `2{,}7`, nie `2,7`. Bez nawiasów LaTeX doda po przecinku odstęp jak po przecinku w wyliczeniu.

**Makra wspólne dla całej strony** (zdefiniowane w `src/lib/katex-macros.mjs`):

| Piszesz | Znaczenie |
| --- | --- |
| `\unit{MHz}` | jednostka z odstępem: 1420 MHz |
| `\kms` | km s⁻¹ |
| `\Msun`, `\Lsun` | masa i jasność Słońca |
| `\au`, `\pc` | jednostka astronomiczna, parsek |

**Ograniczenia:** działa matematyczny tryb LaTeX (wzory, indeksy, ułamki, macierze, symbole), ale nie cały LaTeX — bez pakietów, `\documentclass`, TikZ, automatycznego numerowania równań i bibliografii. Pełną pracę napisaną w LaTeX opublikuj jako [PDF do pobrania](#pliki-do-pobrania-pdf-prezentacje), a we wpisie streść ją i pokaż kluczowe wzory.

Znak dolara w zwykłym tekście (np. cena) zapisz jako `\$`.

## Gotowe elementy w tekście (MDX)

Plik z rozszerzeniem **`.mdx`** zamiast `.md` może zawierać gotowe elementy strony (komponenty). Przykład — kalendarz faz Księżyca, który liczy się sam:

```markdown
---
title: Kiedy obserwować w listopadzie
…
---
import MoonCalendar from '../../../components/MoonCalendar.astro';

Zwykły tekst…

<MoonCalendar year={2026} month={11} lang="pl" />

Dalszy tekst…
```

- Linia `import …` stoi zaraz pod nagłówkiem. Ścieżka `../../../components/` jest taka sama dla każdego wpisu, wydarzenia, projektu i podstrony.
- Wzory, zdjęcia z podpisem i cała reszta Markdown działa w MDX tak samo.
- W MDX znaki `<`, `>`, `{` i `}` w zwykłym tekście mają specjalne znaczenie. Jeśli ich potrzebujesz poza wzorami, zostań przy `.md`.

Dostępne komponenty:

| Komponent | Użycie | Co robi |
| --- | --- | --- |
| `MoonCalendar` | `<MoonCalendar year={2026} month={11} lang="pl" />` | Kalendarz faz Księżyca na wybrany miesiąc |
| `Uwaga` | `<Uwaga>Tekst</Uwaga>` lub `<Uwaga rodzaj="ostrzezenie" tytul="Bezpieczeństwo">Tekst</Uwaga>` | Wyróżniona ramka: turkusowa (informacja) albo złota (ostrzeżenie) |

Każdy komponent wymaga własnej linii `import` pod nagłówkiem, np. `import Uwaga from '../../../components/Uwaga.astro';`. Przykład z oboma komponentami: wpis `ksiezyc-w-listopadzie` (`index.pl.mdx`).

Nowe komponenty dodaje administrator — patrz [Modyfikacje](modyfikacje.md#nowy-element-do-wstawiania-w-tekst).

## Wydarzenie

Wydarzenia są na liście `/pl/events/` i w przewijanym pasie na stronie głównej. Najbliższe ma odliczanie. Strona sama dzieli je na nadchodzące i minione według daty i dla każdego tworzy plik do kalendarza (`.ics`).

**Nazwa katalogu:** zacznij od daty, np. `src/content/events/2026-11-17-leonidy/`. Katalogi ułożą się wtedy chronologicznie.

**Wzór**

```markdown
---
title: Leonidy po zachodzie Księżyca
description: Liczymy meteory z roju Leonidów. Księżyc zachodzi ok. 23:00.
kind: observation
start: 2026-11-17T23:00:00+01:00
end: 2026-11-18T03:00:00+01:00
place: Obserwatorium podmiejskie (dojazd wspólny)
signup: https://forms.example.edu.pl/leonidy
weatherDependent: true
---

Szczegóły: miejsce zbiórki, co zabrać, jak dojechać…
```

**Pola wydarzenia**

| Pole | Wymagane | Co wpisać |
| --- | --- | --- |
| `title` | tak | Nazwa wydarzenia |
| `description` | tak | 1–2 zdania na kartę wydarzenia |
| `kind` | tak | `observation` (obserwacje), `lecture` (wykład), `workshop` (warsztaty), `meeting` (spotkanie) |
| `start` | tak | Data i godzina rozpoczęcia, **ze strefą czasową** (niżej) |
| `end` | nie | Data i godzina zakończenia |
| `place` | tak | Miejsce |
| `signup` | nie | Pełny adres formularza zapisów, z `https://` |
| `weatherDependent` | nie | `true` dodaje oznaczenie „Zależy od pogody” |
| `files` | nie | Pliki do pobrania, np. slajdy po wykładzie |

**Godzina i strefa czasowa — ważne.** Zapisuj zawsze z przesunięciem czasu na końcu:

- czas zimowy (od ostatniej niedzieli października do ostatniej niedzieli marca): `+01:00`, np. `2026-11-17T23:00:00+01:00`,
- czas letni: `+02:00`, np. `2027-08-12T21:30:00+02:00`.

Bez przesunięcia godzina zostanie odczytana jako czas uniwersalny i na stronie przesunie się o 1–2 godziny.

**Po wydarzeniu** nie trzeba nic robić — przejdzie do „Minionych” przy najbliższym przebudowaniu strony (automat przebudowuje ją codziennie). Warto dopisać w treści krótką relację albo link do wpisu z relacją i dodać slajdy w `files`.

## Projekt

Projekty są na `/pl/projects/` i na stronie głównej, z filtrowaniem po tagach.

```markdown
---
title: Radioteleskop H I
summary: Czasza 1,2 m i odbiornik SDR na linię wodoru 21 cm.
status: building
tags: [radio, elektronika, dane]
lead: Zespół Radio
cover: ./cover.jpg
order: 1
---

Opis projektu, etapy, jak dołączyć…
```

| Pole | Wymagane | Co wpisać |
| --- | --- | --- |
| `title` | tak | Nazwa projektu |
| `summary` | tak | 1–2 zdania na kartę |
| `status` | tak | `active` (działa), `building` (w budowie), `planned` (planowany), `done` (zakończony) |
| `tags` | nie | Tagi — z nich powstają przyciski filtrowania |
| `lead` | nie | Kto prowadzi |
| `cover` | nie | Zdjęcie na kartę, plik w katalogu projektu |
| `coverAlt` | nie | Opis zdjęcia |
| `order` | nie | Kolejność na liście, mniejsza liczba = wyżej (domyślnie 10) |
| `files` | nie | Pliki do pobrania |

## Zdjęcie do galerii (astrofotografia)

Każde zdjęcie to katalog z plikiem `index.md` (jednym dla obu języków) i plikiem zdjęcia. Sześć najnowszych (według daty sesji) jest na stronie głównej, wszystkie w `/pl/gallery/`.

```
src/content/photos/m42-zima/
├── index.md
└── m42.jpg
```

```markdown
---
title:
  pl: Mgławica w Orionie (M42)
  en: Orion Nebula (M42)
object: M42
image: ./m42.jpg
alt:
  pl: Czerwono-turkusowa mgławica emisyjna na tle gwiazd
  en: Red and teal emission nebula against a star field
author: Imię Nazwisko
date: 2026-01-18
optics: Refraktor 80/480 mm
camera: ZWO ASI533MC
exposure: 96 × 60 s
place: Dach wydziału
---
```

| Pole | Wymagane | Co wpisać |
| --- | --- | --- |
| `title` | tak | `pl:` wymagany, `en:` opcjonalny (wcięte dwiema spacjami) |
| `object` | tak | Obiekt, np. `M42`, `Jowisz` |
| `image` | tak | Plik zdjęcia, np. `./m42.jpg` |
| `alt` | tak | Opis zdjęcia, `pl:` i opcjonalnie `en:` |
| `author` | tak | Autor zdjęcia |
| `date` | tak | Data sesji |
| `optics`, `camera`, `exposure`, `place` | nie | Dane sesji widoczne po kliknięciu zdjęcia |
| `sample` | nie | `true` oznacza grafikę przykładową. **Usuń przykładowe zdjęcia przed startem strony** |

Do galerii wrzucaj plik w pełnej jakości (JPG, dłuższy bok 2000–4000 px). Strona przygotuje miniatury sama.

## Podstrona

Zwykła podstrona z tekstem (O nas, Sprzęt koła, Regulamin, Dla szkół…) to katalog w `src/content/pages/`. Nazwa katalogu = adres.

```
src/content/pages/sprzet/index.pl.md   →   /pl/sprzet/
```

```markdown
---
title: Sprzęt koła
description: Teleskopy, kamery i akcesoria, które członkowie mogą wypożyczyć.
---

Treść w Markdown: tabele, zdjęcia, wzory, linki…
```

Pola: `title` i `description` (wymagane), `cover`, `coverAlt`, `files` (opcjonalne).

Podstrona nie pojawi się sama w menu. Żeby dodać do niej link w menu lub w stopce, poproś administratora albo zobacz [Modyfikacje → Menu](modyfikacje.md#menu-i-linki-w-stopce).

Nie nazywaj podstron `blog`, `events`, `projects`, `gallery`, `links`, `admin`, `pliki` ani `interaktywne` — te adresy są zajęte. Strona zgłosi błąd przy budowaniu.

## Wersja angielska

- Tłumaczenie zapisz obok oryginału jako `index.en.md`, z tymi samymi polami w nagłówku (przetłumacz `title`, `description`, `coverAlt` itd.).
- Zdjęcia są wspólne — nie kopiuj ich.
- **Brak tłumaczenia nie jest błędem.** Na stronie angielskiej taka treść pojawi się z oznaczeniem „Polish only” i poprowadzi do wersji polskiej (wpisy) albo pokaże polski tekst (wydarzenia, projekty, podstrony).
- Napisy w menu, na przyciskach i w stopce nie są w plikach treści — zmienia je administrator w `src/i18n/ui.ts` i `src/site.config.ts`.

Zasada koła (do ustalenia przez zarząd): które treści tłumaczymy obowiązkowo. Proponowane minimum: projekty, podstrona O nas, wydarzenia otwarte dla wszystkich.

## Szkice i podgląd przed publikacją

- **Szkic wpisu:** dodaj w nagłówku `draft: true`. Wpis nie pojawi się na opublikowanej stronie, ale jest widoczny w podglądzie lokalnym (`npm run dev`). Usuń linię albo ustaw `false`, żeby opublikować. Pole działa tylko dla wpisów.
- **Podgląd na własnym komputerze:** `npm run dev` i adres `http://localhost:4321` — zmiany widać od razu po zapisaniu pliku. Instalacja: [wdrożenie](wdrozenie.md#pierwsze-uruchomienie-na-własnym-komputerze).
- **Przegląd przez drugą osobę:** zmianę zapisz na osobnej gałęzi i otwórz pull request. Panel `/admin/` zapisuje zmiany od razu na stronę, chyba że administrator ustawił go na osobną gałąź redakcyjną — patrz [wdrożenie](wdrozenie.md#panel-redakcyjny-admin).

## Zmiana adresu i usuwanie treści

- **Zmiana nazwy katalogu zmienia adres.** Stare linki (udostępnione na Facebooku, w RSS, w wyszukiwarce) przestaną działać. Zmieniaj nazwę tylko zaraz po publikacji, zanim link się rozejdzie.
- **Usunięcie treści:** usuń cały katalog. Historia zostaje w repozytorium, więc zawsze można ją przywrócić.
- **Treść nieaktualna, ale wartościowa** (stare relacje, zakończone projekty): nie usuwaj. Projekt oznacz `status: done`, wydarzenia same przejdą do minionych.

## Lista kontrolna przed publikacją

- [ ] Tytuł i opis bez literówek, w obu językach (jeśli jest wersja angielska)
- [ ] Data poprawna; w wydarzeniu godzina ze strefą `+01:00` / `+02:00`
- [ ] Każde zdjęcie ma opis alternatywny; zdjęcia własne lub z zgodą autora; zgody osób widocznych na zdjęciach
- [ ] Linki działają (kliknij każdy w podglądzie)
- [ ] Wzory wyglądają poprawnie
- [ ] PDF-y bez danych osobowych i notatek prelegenta
- [ ] W podglądzie na telefonie nic nie wychodzi poza ekran
- [ ] Po publikacji: link do wpisu w mediach społecznościowych ([plan](utrzymanie.md#publikacja-w-mediach-społecznościowych))

## Gdy budowanie się nie udaje

Strona sprawdza treść przy każdym budowaniu. Błąd nie psuje opublikowanej strony — zostaje poprzednia wersja, a w GitHub Actions/GitLab CI pojawia się czerwony krzyżyk z komunikatem. Najczęstsze komunikaty:

| Komunikat zawiera | Przyczyna | Co zrobić |
| --- | --- | --- |
| `data does not match collection schema` i `author: Required` | Brak wymaganego pola (tu: `author`). Komunikat podaje rodzaj treści i katalog, np. `posts → perseidy-i-zacmienie/index.pl` | Dopisz brakujące pole |
| `Invalid option: expected one of "news"\|"article"\|"report"` | Wartość spoza listy, np. `kind: relacja` | Użyj jednej z wartości wymienionych w komunikacie |
| `Nested mappings are not allowed in compact mappings` | Dwukropek w wartości bez cudzysłowu, np. `title: Relacja: noc` | Weź wartość w cudzysłów: `title: "Relacja: noc"` |
| inny błąd z `yaml` i numerem linii | Wcięcia, tabulator, brak linii `---` | Popraw nagłówek we wskazanej linii |
| `[ImageNotFound] Could not find requested image` | Zła nazwa lub ścieżka zdjęcia | Sprawdź nazwę pliku — **wielkość liter ma znaczenie** (`Cover.jpg` ≠ `cover.jpg`) — i `./` na początku |
| `Brak pliku do pobrania` | Plik z pola `files` nie istnieje | Sprawdź, czy plik jest w `public/pliki/…` i czy ścieżka zaczyna się od `/pliki/` |
| `ma zarezerwowaną nazwę` | Podstrona nazwana np. `blog` | Zmień nazwę katalogu podstrony |

Dwa błędy **nie zatrzymują** budowania, więc sprawdzaj je w podglądzie:

- **Błąd we wzorze** — wzór pojawia się na stronie czerwonym tekstem. Popraw nawiasy `{}` i polecenia.
- **Nieistniejąca data**, np. `2026-13-45` — zostaje „przeliczona” na inną, prawdziwą datę (tu: luty 2027). Sprawdź datę na stronie wydarzenia.

Więcej: [Rozwiązywanie problemów](utrzymanie.md#rozwiązywanie-problemów).
