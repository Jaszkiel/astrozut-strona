# Dokumentacja strony SKN Astronomii

Ta dokumentacja jest dla osób, które będą prowadzić stronę po nas. Nie zakłada znajomości tworzenia stron internetowych. Zakłada tylko, że umiesz otworzyć plik tekstowy i trzymać się instrukcji.

## Od czego zacząć

| Kim jesteś | Przeczytaj |
| --- | --- |
| Redaktor: dodajesz wpisy, wydarzenia, zdjęcia | [Instrukcja redaktora](instrukcja-redaktora.md) |
| Administrator: zmieniasz menu, wygląd, podstrony | [Budowa strony](budowa-strony.md), potem [Modyfikacje](modyfikacje.md) |
| Osoba odpowiedzialna za serwer i publikację | [Uruchomienie i wdrożenie](wdrozenie.md) |
| Nowy zarząd przejmujący stronę | [Utrzymanie i przekazanie](utrzymanie.md), zacznij od listy kontrolnej przekazania |

## Szybkie odpowiedzi

| Chcę… | Gdzie | Szczegóły |
| --- | --- | --- |
| dodać wpis lub artykuł | `src/content/posts/<nazwa>/index.pl.md` | [Instrukcja redaktora → Wpis](instrukcja-redaktora.md#wpis-lub-artykuł) |
| wstawić zdjęcie do artykułu | plik obok wpisu, w treści `![opis](./zdjecie.jpg "podpis")` | [Zdjęcia w artykule](instrukcja-redaktora.md#zdjęcia-w-artykule) |
| udostępnić PDF do pobrania | `public/pliki/<rok>/plik.pdf` + pole `files` | [Pliki do pobrania](instrukcja-redaktora.md#pliki-do-pobrania-pdf-prezentacje) |
| dodać wydarzenie | `src/content/events/<data>-<nazwa>/index.pl.md` | [Wydarzenie](instrukcja-redaktora.md#wydarzenie) |
| dodać zdjęcie do galerii | `src/content/photos/<nazwa>/index.md` | [Astrofotografia](instrukcja-redaktora.md#zdjęcie-do-galerii-astrofotografia) |
| zrobić nową podstronę | `src/content/pages/<adres>/index.pl.md` | [Modyfikacje → Nowa podstrona](modyfikacje.md#nowa-podstrona) |
| zmienić menu | `src/site.config.ts`, lista `menu` | [Modyfikacje → Menu](modyfikacje.md#menu-i-linki-w-stopce) |
| zmienić nazwę koła, e-mail, linki do mediów | `src/site.config.ts` | [Modyfikacje → Dane koła](modyfikacje.md#dane-koła) |
| zmienić napis na przycisku lub w nagłówku | `src/i18n/ui.ts` | [Modyfikacje → Teksty](modyfikacje.md#teksty-interfejsu) |
| zmienić kolory | `src/styles/global.css`, górny blok | [Modyfikacje → Kolory](modyfikacje.md#kolory) |
| podmienić logo | `src/components/Logo.astro`, `public/favicon.svg` | [Modyfikacje → Logo](modyfikacje.md#logo-i-ikonka) |
| wiedzieć, czemu strona się nie buduje | — | [Rozwiązywanie problemów](utrzymanie.md#rozwiązywanie-problemów) |

## Jak działa strona w trzech zdaniach

1. Wszystkie treści to zwykłe pliki tekstowe (Markdown) w katalogu `src/content/`. Nie ma bazy danych.
2. Program Astro czyta te pliki i składa z nich gotowe strony HTML w katalogu `dist/`. Ten krok to **budowanie** (`npm run build`).
3. Zawartość `dist/` kopiuje się na serwer uczelni. Serwer tylko wysyła gotowe pliki, nic nie przelicza.

Dlatego strona jest szybka, tania i trudna do zepsucia, a cała jej historia jest w repozytorium Git. Żeby cokolwiek zmienić na stronie, zmieniasz plik i stronę trzeba przebudować — robi to automat (patrz [wdrożenie](wdrozenie.md)).

## Słowniczek

| Pojęcie | Znaczenie |
| --- | --- |
| **Repozytorium (repo)** | Folder z całą stroną i historią wszystkich zmian, przechowywany na GitHubie lub GitLabie koła |
| **Commit** | Zapisana zmiana w repozytorium, z opisem, kto i co zmienił. Każdy commit można cofnąć |
| **Gałąź `main`** | Główna wersja repozytorium. To, co w niej jest, trafia na stronę |
| **Pull request / merge request** | Propozycja zmiany do przejrzenia przez drugą osobę przed włączeniem do `main` |
| **Budowanie (build)** | Zamiana plików źródłowych na gotową stronę w katalogu `dist/` |
| **Markdown** | Prosty sposób pisania sformatowanego tekstu znakami, np. `**pogrubienie**`, `## Nagłówek` |
| **MDX** | Markdown, w którym można wstawiać gotowe elementy strony (komponenty), np. kalendarz faz Księżyca |
| **Nagłówek (frontmatter)** | Blok między liniami `---` na początku pliku. Zawiera dane wpisu: tytuł, datę, autora |
| **Slug** | Nazwa katalogu z treścią, która staje się częścią adresu, np. `radioteleskop-start` → `/pl/blog/radioteleskop-start/` |
| **Komponent** | Plik `.astro` z jednym elementem strony (np. karta wydarzenia), wielokrotnie używany |
| **Kolekcja** | Rodzaj treści o wspólnym zestawie pól: wpisy, wydarzenia, projekty, zdjęcia, podstrony |
| **Token (CSS)** | Nazwana wartość, np. `--gold` dla koloru złotego. Zmiana tokenu zmienia kolor na całej stronie |
| **Panel redakcyjny (CMS)** | Strona `/admin/`, w której redaktor wypełnia formularz zamiast edytować pliki |

## Spis dokumentów

1. [Instrukcja redaktora](instrukcja-redaktora.md) — dodawanie i edycja treści, zdjęcia, PDF-y, wzory, tłumaczenia
2. [Budowa strony](budowa-strony.md) — katalogi, adresy, hierarchia elementów, komponenty, klasy CSS, skrypty
3. [Modyfikacje](modyfikacje.md) — menu, podstrony, wygląd, teksty, nowe elementy i pola
4. [Uruchomienie i wdrożenie](wdrozenie.md) — instalacja, budowanie, serwer, automatyczna publikacja, panel `/admin/`
5. [Utrzymanie i przekazanie](utrzymanie.md) — przekazanie kadencji, aktualizacje, kopie, problemy, prawo, decyzje projektowe

Dokumentacja opisuje wersję 0 strony. Kiedy coś zmienisz w działaniu strony, popraw też odpowiedni dokument w tym samym commicie.
