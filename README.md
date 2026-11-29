# Strona SKN Astronomii

Statyczna strona koła zbudowana w [Astro](https://astro.build). Treści to pliki Markdown w `src/content/`, bez bazy danych i bez backendu. Przy budowaniu powstaje katalog `dist/` z gotowym HTML, który kopiuje się na serwer.

**Pełna dokumentacja i instrukcje: [`docs/`](docs/README.md).**

| Dla kogo | Dokument |
| --- | --- |
| Redaktor (wpisy, zdjęcia, PDF-y, wydarzenia) | [Instrukcja redaktora](docs/instrukcja-redaktora.md) |
| Administrator (menu, podstrony, wygląd) | [Budowa strony](docs/budowa-strony.md), [Modyfikacje](docs/modyfikacje.md) |
| Publikacja i serwer | [Uruchomienie i wdrożenie](docs/wdrozenie.md) |
| Nowy zarząd | [Utrzymanie i przekazanie](docs/utrzymanie.md) |

## Szybki start

Potrzebny Node.js 22.12 lub nowszy.

```bash
npm install
npm run dev      # podgląd na żywo: http://localhost:4321
npm run build    # gotowa strona w dist/
npm run preview  # podgląd zbudowanej strony
```

## Najważniejsze miejsca

| Co | Gdzie |
| --- | --- |
| Dane koła, menu, linki w stopce | `src/site.config.ts` |
| Treści | `src/content/` (wpisy, wydarzenia, projekty, zdjęcia, podstrony) |
| Pliki do pobrania | `public/pliki/` |
| Napisy interfejsu (PL/EN) | `src/i18n/ui.ts` |
| Kolory i czcionki | `src/styles/global.css` |
| Logo | `src/components/Logo.astro`, `public/favicon.svg` |
| Panel redakcyjny | `public/admin/` |

Wersja 0 zawiera dane i grafiki przykładowe. Lista rzeczy do podmiany przed startem: [Utrzymanie → Przed pierwszą publikacją](docs/utrzymanie.md#przed-pierwszą-publikacją-strony).

## Licencje danych

- Katalog gwiazd i linie gwiazdozbiorów: [d3-celestial](https://github.com/ofrohn/d3-celestial), © Olaf Frohn, BSD-3. Dane w `src/data/sky.json` generuje `npm run data:stars`.
- Efemerydy: [Astronomy Engine](https://github.com/cosinekitty/astronomy), © Don Cross, MIT.
- Czcionki: Syne i Atkinson Hyperlegible Next, SIL Open Font License.

Pełne teksty licencji: `public/licencje.txt` (generowany przed każdym budowaniem, link w stopce strony).
