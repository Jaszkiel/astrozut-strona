# Strona SKN Astronomii — wersja 0

Statyczna strona koła zbudowana w [Astro](https://astro.build). Treści to zwykłe pliki Markdown w katalogu `src/content/`; nie ma bazy danych ani backendu. Przy budowaniu powstaje katalog `dist/` z gotowym HTML, który wystarczy wgrać na serwer.

## Uruchomienie

Potrzebny Node.js 22 lub nowszy.

```bash
npm install
npm run dev      # podgląd na żywo: http://localhost:4321
npm run build    # gotowa strona w katalogu dist/
npm run preview  # podgląd zbudowanej strony
```

## Gdzie co jest

```
src/
  site.config.ts       nazwa koła, e-mail, media społecznościowe, miejsce obserwacji (mapa nieba)
  i18n/ui.ts           wszystkie napisy interfejsu po polsku i angielsku
  styles/global.css    kolory, czcionki, odstępy (tokeny na górze pliku)
  content/
    posts/<slug>/index.pl.md   wpisy i artykuły (+ index.en.md, jeśli jest tłumaczenie)
    events/<slug>/index.pl.md  wydarzenia
    projects/<slug>/...        projekty
    photos/<slug>/index.md     astrofotografie (jedno zdjęcie = jeden katalog)
  components/          elementy strony (mapa nieba, karty, galeria, kalendarz Księżyca)
  pages/[lang]/        podstrony; [lang] to pl albo en
public/admin/          panel redakcyjny (Sveltia CMS) — wymaga konfiguracji, patrz niżej
scripts/               skrypt generujący dane gwiazd dla mapy nieba
```

## Jak dodać wpis

**Przez panel (docelowo):** wejdź na `/admin/`, zaloguj się kontem koła na GitHubie/GitLabie, wybierz „Wpisy i artykuły” → „Nowy”. Panel zapisze plik w repozytorium, a strona przebuduje się sama.

**Ręcznie:** utwórz katalog `src/content/posts/moj-wpis/` i w nim plik `index.pl.md`:

```markdown
---
title: Tytuł wpisu
description: Jedno–dwa zdania na listę wpisów.
date: 2026-11-01
author: Imię Nazwisko
kind: news            # news | article | report
tags: [obserwacje]
cover: ./zdjecie.jpg  # opcjonalnie, plik w tym samym katalogu
coverAlt: Co widać na zdjęciu
---

Treść w Markdown. Wzory jak w LaTeX: $E = mc^2$, a wzór w osobnej linii:

$$
m_\text{lim} \approx 2{,}7 + 5 \log_{10} D
$$
```

Wersję angielską zapisz obok jako `index.en.md`. Gdy jej brakuje, na stronie angielskiej wpis pokazuje się z oznaczeniem „Polish only” i prowadzi do wersji polskiej.

Błędny nagłówek (np. brak daty) zatrzyma budowanie z komunikatem wskazującym plik — strona z błędem nie trafi na serwer.

### Wzory i komponenty

- Wzory renderuje KaTeX przy budowaniu. Wspólne makra (np. `\unit{MHz}`, `\kms`) są w `src/lib/katex-macros.mjs`.
- Plik z rozszerzeniem `.mdx` może zawierać komponenty, np. kalendarz faz Księżyca: `<MoonCalendar year={2026} month={11} lang="pl" />` (przykład: wpis `ksiezyc-w-listopadzie`).

## Funkcje wersji 0

- Strona główna z interaktywną mapą nieba nad miejscem z `site.config.ts` (gwiazdy, gwiazdozbiory, Księżyc, planety; suwak czasu; dotknięcie obiektu pokazuje nazwę).
- „Niebo dziś”: zachód Słońca, koniec zmierzchu, faza Księżyca, planety wieczorem — liczone w przeglądarce.
- Wydarzenia z odliczaniem i plikiem `.ics` do kalendarza, podział na nadchodzące i minione według daty.
- Projekty z filtrowaniem po tagach, galeria z podglądem pełnoekranowym i danymi sesji.
- Dwa języki (`/pl/`, `/en/`), przełącznik na każdej stronie.
- Motyw ciemny/jasny/automatyczny oraz czerwony tryb nocny do używania przy teleskopie.
- Kanał RSS (`/pl/rss.xml`, `/en/rss.xml`), strona `/pl/links/` dla Instagrama.

## Do uzupełnienia przed publikacją

- Dane w `src/site.config.ts`: nazwa, wydział, adres, e-mail, linki do mediów, adres strony (`site` w `astro.config.mjs`), współrzędne miejsca obserwacji.
- Logo (`src/components/Logo.astro`, `public/favicon.svg`) — obecne jest tymczasowe.
- Wszystkie zdjęcia to **grafiki przykładowe** wygenerowane komputerowo (oznaczone `sample: true`). Przykładowe są też treści wpisów, wydarzeń i skład zarządu.
- Panel `/admin/`: w `public/admin/config.yml` wpisać repozytorium; dla GitHuba uruchomić pośrednika logowania (sveltia-cms-auth).

## Wdrożenie na serwer uczelni

`npm run build`, potem skopiować zawartość `dist/` do katalogu WWW, np.:

```bash
rsync -av --delete dist/ uzytkownik@serwer.uczelnia.pl:/var/www/astro/
```

Docelowo robi to automatycznie CI (GitHub Actions / GitLab CI) po każdej zmianie w gałęzi `main`.

## Licencje danych

- Katalog gwiazd i linie gwiazdozbiorów: [d3-celestial](https://github.com/ofrohn/d3-celestial), © Olaf Frohn, licencja BSD-3. Dane w `src/data/sky.json` generuje `npm run data:stars`.
- Efemerydy: [Astronomy Engine](https://github.com/cosinekitty/astronomy), © Don Cross, licencja MIT.
- Czcionki: Syne i Atkinson Hyperlegible Next (SIL Open Font License), dołączone do strony.
