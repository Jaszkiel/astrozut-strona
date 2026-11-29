# Utrzymanie i przekazanie

Jak utrzymać stronę przy życiu przez kolejne kadencje: przekazanie dostępów, regularne zadania, aktualizacje, kopie zapasowe, rozwiązywanie problemów, sprawy prawne i decyzje projektowe.

- [Przekazanie przy zmianie zarządu](#przekazanie-przy-zmianie-zarządu)
- [Rejestr dostępów](#rejestr-dostępów)
- [Regularne zadania](#regularne-zadania)
- [Aktualizacje bibliotek](#aktualizacje-bibliotek)
- [Kopie zapasowe](#kopie-zapasowe)
- [Publikacja w mediach społecznościowych](#publikacja-w-mediach-społecznościowych)
- [Rozwiązywanie problemów](#rozwiązywanie-problemów)
- [Dostępność](#dostępność)
- [Dane osobowe, prawa autorskie, licencje](#dane-osobowe-prawa-autorskie-licencje)
- [Znane ograniczenia i plany](#znane-ograniczenia-i-plany)
- [Decyzje projektowe](#decyzje-projektowe)
- [Przed pierwszą publikacją strony](#przed-pierwszą-publikacją-strony)

## Przekazanie przy zmianie zarządu

Strony kół naukowych najczęściej umierają nie przez technikę, tylko dlatego, że odchodzi jedyna osoba z dostępem. Przejdźcie tę listę razem — stary i nowy zarząd — przed końcem kadencji.

- [ ] Nowe osoby mają rolę właściciela w organizacji GitHub/GitLab koła; stare osoby zostają do końca przekazania, potem zmieniają rolę lub odchodzą
- [ ] Co najmniej dwie osoby z nowego zarządu mają pełny dostęp do każdego konta z [rejestru dostępów](#rejestr-dostępów)
- [ ] Menedżer haseł koła przekazany; hasła do kont wspólnych zmienione
- [ ] Nowy klucz SSH do wdrożeń, stary usunięty z serwera i z sekretów repozytorium
- [ ] Dział IT uczelni wie, kto jest nowym kontaktem w sprawie serwera i subdomeny
- [ ] E-mail organizacji (powiadomienia GitHuba, faktury, przypomnienia o domenie) trafia do aktualnego zarządu
- [ ] Nowi redaktorzy dodali próbny wpis i wiedzą, gdzie jest [Instrukcja redaktora](instrukcja-redaktora.md)
- [ ] Nowy administrator przeczytał [Budowę strony](budowa-strony.md) i zbudował stronę u siebie (`npm run build`)
- [ ] Rejestr dostępów i dane w `src/site.config.ts` (zarząd, e-mail) zaktualizowane, podstrona O nas poprawiona
- [ ] Zrobiona kopia zapasowa na koniec kadencji

## Rejestr dostępów

Uzupełnij tabelę i trzymaj ją w menedżerze haseł koła albo w dokumentach zarządu — **nie w repozytorium**, jeśli jest publiczne. Wpisuj tylko, gdzie jest dostęp i kto go ma, nigdy samych haseł.

| Usługa | Do czego | Konto / właściciel | Kto ma dostęp |
| --- | --- | --- | --- |
| Organizacja GitHub/GitLab | repozytorium, automaty, sekrety | | |
| Serwer uczelni (SSH) | katalog strony | | |
| Subdomena / DNS | adres strony | dział IT / | |
| Pośrednik logowania do panelu (jeśli używany) | logowanie do `/admin/` | | |
| Facebook | strona koła | | |
| Instagram | konto koła | | |
| LinkedIn | strona koła | | |
| Formularze (zapisy, rekrutacja) | linki w `site.config.ts` i wydarzeniach | | |
| Menedżer haseł | wszystko powyżej | | |

## Regularne zadania

| Kiedy | Zadanie | Kto |
| --- | --- | --- |
| Na bieżąco | Wydarzenia dodane z wyprzedzeniem (min. tydzień), po wydarzeniu relacja lub slajdy | redaktorzy |
| Co tydzień | Rzut oka, czy codzienna publikacja przechodzi (zielone znaczki w Actions / CI) | administrator |
| Co miesiąc | Przejrzeć propozycje aktualizacji bibliotek (pull requesty od Dependabota) i scalić, jeśli budowanie przechodzi | administrator |
| Na początku semestru | Aktualne dane w podstronie O nas i w `site.config.ts`; usunąć nieaktualne linki z menu; plan wydarzeń | zarząd |
| Na koniec semestru | Kopia zapasowa; sprawdzenie linków zewnętrznych w menu i stopce | administrator |
| Na koniec kadencji | [Przekazanie](#przekazanie-przy-zmianie-zarządu) | zarząd |
| Raz w roku | Większa aktualizacja Astro (nowa wersja główna), przegląd dokumentacji | administrator |

## Aktualizacje bibliotek

Biblioteki (Astro i inne) dostają poprawki błędów i bezpieczeństwa. Strona statyczna jest mało narażona na ataki, ale stare wersje z czasem przestają działać z nowym Node.js.

**Automatycznie:** plik `.github/dependabot.yml` raz w miesiącu tworzy pull request z aktualizacjami drobnymi (zgrupowanymi w jeden) i osobne dla wersji głównych. Automat `build.yml` sprawdza, czy strona się buduje.

- Zielony znaczek przy aktualizacji drobnej → przejrzyj stronę w podglądzie i scal.
- Czerwony → nie scalaj; sprawdź komunikat błędu albo poczekaj na kolejną wersję.

**Ręcznie:**

```bash
npm outdated                  # lista nieaktualnych bibliotek
npm update                    # aktualizacja w ramach zgodnych wersji
npm run build && npm run preview
```

**Nowa wersja główna Astro** (np. 7 → 8) może wymagać zmian w kodzie:

```bash
npx @astrojs/upgrade          # oficjalne narzędzie do aktualizacji
```

Przed tym przeczytaj przewodnik aktualizacji na [docs.astro.build](https://docs.astro.build) (szukaj „Upgrade to Astro 8”). Rób to na osobnej gałęzi i sprawdź wszystkie rodzaje stron, oba języki, wzory, galerię i mapę nieba. Szczególnie wrażliwe miejsca: konfiguracja Markdown w `astro.config.mjs` (wtyczki wzorów i podpisów) i `src/content.config.ts`.

**Wersja Node.js:** ta sama w `.nvmrc`, w `package.json` (`engines`) i w plikach automatów (`node-version`). Zmieniaj we wszystkich trzech miejscach naraz.

## Kopie zapasowe

| Co | Gdzie jest | Kopia |
| --- | --- | --- |
| Kod i treści, z pełną historią | repozytorium | Każdy klon na komputerze to pełna kopia. Dodatkowo: lustro na drugiej platformie (GitHub ↔ GitLab) albo co semestr „Download ZIP” do dokumentów zarządu |
| Pełnorozdzielcze oryginały zdjęć | u autorów | Wspólny dysk koła — repozytorium trzyma tylko wersje do publikacji |
| Duże pliki spoza repozytorium (nagrania, dane) | zewnętrzne serwisy | Lista linków w dokumentach zarządu |
| Sekrety i hasła | menedżer haseł | Eksport zaszyfrowany u dwóch osób z zarządu |
| Zbudowana strona | serwer | Nie trzeba — odtwarza się z repozytorium |

**Odtworzenie strony od zera:** `git clone` → `npm ci` → `npm run build` → skopiowanie `dist/` na serwer. Zajmuje kilka minut.

## Publikacja w mediach społecznościowych

Strona jest źródłem i archiwum, media społecznościowe — kanałami, które do niej prowadzą.

1. Najpierw publikuj na stronie, potem w mediach, z linkiem do wpisu lub wydarzenia.
2. Podgląd linku (tytuł, opis) bierze się z pól `title` i `description` — pisz je tak, żeby zachęcały do kliknięcia.
3. **LinkedIn:** projekty, wyniki, wyjazdy, partnerzy — link do wpisu.
4. **Facebook:** wydarzenia (wydarzenie na Facebooku z linkiem do strony wydarzenia i zapisów), relacje.
5. **Instagram:** zdjęcia z galerii z danymi sesji w opisie; w biogramie link do `/pl/links/` (najbliższe wydarzenie, rekrutacja, najnowszy wpis — aktualizuje się samo).
6. Do linków w mediach możesz dopisać parametry UTM (`?utm_source=facebook`), jeśli koło będzie mierzyć ruch.
7. Nie osadzaj na stronie tablic z Facebooka czy Instagrama — spowalniają stronę i wymagają zgody na ciasteczka.

Obrazki podglądu linków generowane automatycznie dla każdego wpisu są w planach (patrz [ograniczenia](#znane-ograniczenia-i-plany)).

## Rozwiązywanie problemów

| Objaw | Przyczyna | Rozwiązanie |
| --- | --- | --- |
| Budowanie kończy się błędem | Najczęściej błąd w nagłówku treści | Tabela komunikatów w [Instrukcji redaktora](instrukcja-redaktora.md#gdy-budowanie-się-nie-udaje) |
| Zmiana nie pojawia się na stronie | Publikacja nie przeszła albo przeglądarka pokazuje starą wersję | Sprawdź Actions/CI; odśwież stronę z Ctrl+F5 |
| Wydarzenie sprzed kilku dni jest nadal „nadchodzące” | Codzienna przebudowa nie działa | Sprawdź zaplanowane uruchomienia w Actions/CI (GitHub wyłącza je po 60 dniach bez zmian w repozytorium publicznym) |
| Godzina wydarzenia przesunięta o 1–2 h | Brak strefy czasowej w `start`/`end` | Dopisz `+01:00` (zima) lub `+02:00` (lato) |
| Zdjęcie się nie wyświetla | Zła ścieżka lub wielkość liter | `./nazwa.jpg` w katalogu wpisu; `Zdjecie.JPG` ≠ `zdjecie.jpg` |
| Wzór pokazuje się na czerwono | Błąd składni LaTeX | Sprawdź nawiasy i polecenia; listę obsługiwanych poleceń ma KaTeX |
| Liczba z przecinkiem we wzorze ma odstęp | LaTeX traktuje przecinek jak separator | Pisz `2{,}7` |
| Wpis jest na stronie polskiej, a na angielskiej ma „Polish only” | Brak `index.en.md` | To zamierzone; dodaj tłumaczenie, jeśli trzeba |
| Podstrona nie pojawia się w menu | Menu nie dodaje podstron samo | Dodaj pozycję w `menu` w `site.config.ts` |
| Podstrona zwraca 404 | Nazwa zajęta przez plik w `src/pages/[lang]/` albo literówka w `href` menu | Sprawdź nazwę katalogu i `href` |
| Na telefonie strona przewija się w poziomie | Za szeroki element (długi wzór, obrazek, kod) | Wzory i tabele same się przewijają; sprawdź nowy komponent (`min-width: 0` w siatkach, `max-width: 100%` dla obrazków) |
| `npm install` kończy się błędem | Za stara wersja Node.js | `node -v` — potrzebne 22.12 lub nowsze |
| `npm run dev`: port 4321 zajęty | Podgląd uruchomiony drugi raz | Zamknij poprzedni terminal albo `npm run dev -- --port 4322` |
| Panel `/admin/` nie loguje | Zły `repo`/`branch` w `config.yml`, brak uprawnień, wygasły token | Sprawdź konfigurację i członkostwo w organizacji; wygeneruj nowy token |
| Mapa nieba pusta | Brak JavaScriptu lub błąd skryptu | Konsola przeglądarki (F12 → Console); sprawdź, czy istnieje `src/data/sky.json` |

Gdy nic nie pomaga: cofnij ostatnią zmianę (`git revert <commit>` albo przycisk „Revert” przy pull requeście). Strona wróci do ostatniej działającej wersji, a problem można badać spokojnie na gałęzi.

## Dostępność

Uczelnie publiczne podlegają ustawie o dostępności cyfrowej, która wymaga standardu **WCAG 2.1 na poziomie AA**. Czy dotyczy to strony koła — ustalcie z uczelnią; strona jest budowana tak, żeby go spełniać.

### Stan po audycie (29 listopada 2026)

| Sprawdzenie | Wynik |
| --- | --- |
| Test automatyczny axe-core (reguły WCAG 2.0/2.1/2.2 A i AA oraz dobre praktyki): 17 rodzajów stron × motyw ciemny, jasny i nocny × telefon i komputer | 0 błędów |
| Kontrast tekstu we wszystkich trzech motywach | min. 4,5 : 1 wszędzie |
| Strona przy szerokości 320 px (odpowiednik powiększenia 400%) | bez przewijania w poziomie |
| Zwiększone odstępy tekstu (1.4.12) | bez ucinania i przewijania w poziomie |
| Obsługa klawiaturą: kolejność, widoczny fokus, link „Przejdź do treści”, podgląd zdjęć (Enter, strzałki, Esc, powrót fokusu) | działa |
| Mapa nieba | ma tekstową alternatywę: rozwijaną listę obiektów nad horyzontem |
| Język fragmentów (polski tekst na stronie angielskiej) | oznaczony atrybutem `lang` |

Testy automatyczne wychwytują ok. 30–40% problemów. **Czego audyt nie objął:** testu z prawdziwym czytnikiem ekranu (NVDA w Windows, VoiceOver w iPhonie) — warto, żeby ktoś zrobił go przed startem; jakości opisów alternatywnych (to zadanie redaktorów); dostępności plików PDF (przykładowy PDF z wersji 0 nie jest otagowany); panelu `/admin/` (to narzędzie zewnętrzne, nie część strony).

**Jeśli strona podlega ustawie**, trzeba też opublikować **deklarację dostępności** według wzoru ministerstwa i podać kontakt w sprawach dostępności. Zwykle przygotowuje się ją z koordynatorem dostępności uczelni — można ją dodać jako podstronę (`src/content/pages/deklaracja-dostepnosci/`) z linkiem w stopce.

### Jak sprawdzać po zmianach

- Rozszerzenie przeglądarki **axe DevTools** albo **WAVE** — uruchom na zmienionej stronie, w obu motywach.
- **Lighthouse** w Chrome (F12 → Lighthouse → Accessibility).
- Przejdź stronę samym klawiszem Tab: każdy element musi być osiągalny i mieć widoczne obramowanie.
- Ustaw w przeglądarce powiększenie 400% (lub szerokość 320 px) — nic nie może wychodzić poza ekran.
- Nowe kolory: kontrast min. 4,5 : 1 ([Modyfikacje → Kolory](modyfikacje.md#kolory)), także w trybie nocnym.

### Przy dodawaniu treści

- [ ] każde zdjęcie ma opis alternatywny (`coverAlt`, `alt`, tekst w `![…]`), a zdjęcie czysto dekoracyjne — pusty opis
- [ ] śródtytuły po kolei (`##`, potem `###`), bez przeskakiwania poziomów
- [ ] nagłówki kolumn tabel zawierają tekst, nie tylko wzór
- [ ] linki mają opisowy tekst („pobierz ściągawkę (PDF)”, nie „kliknij tutaj”)
- [ ] informacja nie jest przekazywana samym kolorem
- [ ] PDF-y są tekstowe (nie skany), otagowane i mają tytuł — w Wordzie/PowerPoincie: Zapisz jako PDF z zaznaczoną opcją „Znaczniki struktury dokumentu dla ułatwień dostępu”
- [ ] wideo ma napisy

### Przy zmianach w kodzie

- Nazwa przycisku lub linku dla czytnika ekranu musi zawierać jego widoczny tekst (nie nadpisuj go innym `aria-label`).
- Nowy element przewijany w poziomie potrzebuje `tabindex="0"` albo musi zawierać linki/przyciski.
- Informację pokazywaną tylko po najechaniu myszą podaj też tekstem.
- Polski tekst na stronie angielskiej oznacz `lang="pl"`.
- Animacje wyłączaj przy `prefers-reduced-motion: reduce` (jest już w `global.css`).

## Dane osobowe, prawa autorskie, licencje

**Dane osobowe (RODO):**

- Imiona i nazwiska członków, zdjęcia osób, dane z formularzy — tylko za zgodą. Zgody przechowuje zarząd.
- Strona nie ustawia ciasteczek i nie zbiera danych odwiedzających (tylko `localStorage` przeglądarki zapamiętuje wybrany motyw — zostaje na urządzeniu odwiedzającego). Dlatego nie potrzeba banera cookies. Dodanie analityki, osadzonych filmów lub tablic z mediów społecznościowych to zmienia.
- Formularze zapisów prowadzą do zewnętrznych narzędzi — ich polityka prywatności obowiązuje osobno.
- Czy potrzebna jest polityka prywatności / deklaracja dostępności na stronie — do ustalenia z uczelnią.

**Prawa autorskie do treści:**

- Autorzy wpisów i zdjęć zachowują prawa. Proponowana zasada (do przyjęcia przez zarząd): treści publikowane na licencji CC BY 4.0, chyba że autor zastrzeże inaczej — wtedy dopisz licencję we wpisie lub w podpisie.
- Cudze grafiki tylko na zgodnej licencji, z podaniem autora i źródła.

**Licencje oprogramowania i danych:** Astro i pozostałe biblioteki są darmowe i otwarte (MIT, BSD, Apache, OFL) — szczegóły w [Budowie strony → Biblioteki](budowa-strony.md#biblioteki). Licencje wymagają dołączenia informacji o autorach i treści licencji — robi to automatycznie plik `/licencje.txt` z linkiem w stopce. Nie usuwaj podpisu w stopce ani tego linku.

**Mapa nieba:** rysunek i kod są własne (część tej strony). Dane gwiazd i linie gwiazdozbiorów pochodzą z projektu d3-celestial (Olaf Frohn, licencja BSD-3), który opracował je z katalogów naukowych (Hipparcos/XHIP) i strony gwiazdozbiorów IAU. Pozycje Księżyca i planet liczy biblioteka Astronomy Engine (Don Cross, MIT). Same fakty astronomiczne (położenia, jasności, nazwy) nie podlegają prawu autorskiemu, ale zestawienia danych mogą być chronione jako bazy danych — licencja BSD-3 na to zezwala pod warunkiem podania autora. Jeśli repozytorium będzie publiczne, dodaj plik `LICENSE` dla kodu strony (np. MIT).

To informacje ogólne, nie porada prawna. W razie wątpliwości pytaj inspektora ochrony danych i dział prawny uczelni.

## Znane ograniczenia i plany

| Temat | Stan | Uwagi |
| --- | --- | --- |
| Tryb prosty (sam tekst, obrazy na żądanie) | nie zrobiony | Opcjonalny wg ustaleń; strona już działa bez JavaScriptu i ma motyw jasny |
| Dane na żywo z radioteleskopu | faza 2 | Osobna usługa + podstrona `.astro`, [Modyfikacje → Interaktywne dodatki](modyfikacje.md#interaktywne-dodatki-i-dane-na-żywo) |
| Wyszukiwarka | brak | Do dodania biblioteką Pagefind (indeks budowany przy budowaniu strony) |
| Obrazki podglądu linków (Open Graph) dla wpisów | częściowo | Podgląd ma tytuł i opis; automatyczne grafiki do zrobienia |
| Lista prezentacji z wykładów | brak osobnej listy | Na razie PDF-y w `files` wydarzeń i wpisów; osobna kolekcja wg [Modyfikacje → Nowy rodzaj treści](modyfikacje.md#nowy-rodzaj-treści) |
| Panel `/admin/` | skonfigurowany, nieprzetestowany | Wymaga repozytorium koła i wyboru sposobu logowania |
| Przegląd zmian w panelu | przez osobną gałąź | Zależy od wsparcia „editorial workflow” w Sveltia CMS |
| Zdjęcia zarządu na stronie O nas | brak | Można dodać jako zdjęcia w treści podstrony |
| Nieistniejące daty w nagłówku (np. 31 kwietnia) | nie są odrzucane | Format YAML „przelicza” je na inną datę — sprawdzaj w podglądzie |
| Dzielenie długich słów w nagłówkach | zależy od przeglądarki | Na bardzo wąskich ekranach długie słowa (np. „Astrofotografia”) są dzielone z łącznikiem, jeśli przeglądarka ma słownik polski, a jeśli nie — łamane bez łącznika |
| Deklaracja dostępności | brak | Wymagana, jeśli strona podlega ustawie — patrz [Dostępność](#dostępność) |

## Decyzje projektowe

Krótko, dlaczego strona jest zbudowana tak, a nie inaczej. Zanim zmienisz którąś z tych decyzji, przeczytaj uzasadnienie.

| Decyzja | Dlaczego | Rozważane alternatywy |
| --- | --- | --- |
| Strona statyczna (Astro), bez backendu | Brak serwera aplikacji do łatania, szybkość, prosty hosting na serwerze uczelni, łatwa migracja | WordPress (wymaga PHP, bazy, ciągłych aktualizacji bezpieczeństwa), Hugo (mniej wygodne dodawanie interaktywnych podstron) |
| Treści jako pliki Markdown w repozytorium, bez bazy danych | Historia zmian, kopia w każdym klonie, migracja = skopiowanie katalogu; indeks treści i tak powstaje przy budowaniu | Baza danych z indeksem (dodatkowa warstwa do utrzymania i synchronizacji) |
| Jeden katalog na treść, `index.pl.md` + `index.en.md` | Zdjęcia i tłumaczenia razem z treścią; łatwe kopiowanie i usuwanie | Osobne drzewa katalogów dla języków |
| Panel Sveltia CMS | Zapisuje te same pliki co ręczna edycja, działa bez serwera, darmowy | Decap CMS (słabo rozwijany), Keystatic (wymaga serwera dla panelu na produkcji) |
| Pliki do pobrania w `public/pliki/` | Astro nie kopiuje plików innych niż obrazy z katalogów treści; jedna lokalizacja jest prosta do opisania i sprawdzenia | Pliki obok wpisu (wymagałyby importów w MDX) |
| Wzory przez KaTeX przy budowaniu | Odwiedzający nie pobiera skryptów, wzory działają bez JavaScriptu | MathJax w przeglądarce (wolniejszy) |
| Czcionki dołączone do strony | Szybkość, brak przesyłania danych do Google | Google Fonts |
| Osadzony HTML tylko w ramce `sandbox` na dedykowanych podstronach | Bezpieczeństwo i spójny wygląd reszty strony | Surowy HTML w treści |
| Menu w `site.config.ts` | Jedno miejsce, bez szukania w szablonach | Menu wpisane w komponencie nagłówka |
| Czerwony tryb nocny | Strona używana przy teleskopie nie psuje adaptacji wzroku do ciemności | — |

## Przed pierwszą publikacją strony

Wersja 0 zawiera dane przykładowe. Przed publicznym startem:

- [ ] `src/site.config.ts`: nazwa, wydział, adres, e-mail, media społecznościowe, formularz rekrutacji, współrzędne miejsca obserwacji
- [ ] `astro.config.mjs`: `site` — prawdziwy adres strony
- [ ] Logo w `src/components/Logo.astro` i `public/favicon.svg`
- [ ] Usunięte przykładowe wpisy, wydarzenia, projekty i zdjęcia (`sample: true`), przykładowy PDF z `public/pliki/2026/`
- [ ] Podstrona O nas: prawdziwy zarząd, za zgodą osób
- [ ] Podstrona Sprzęt: prawdziwy sprzęt albo usunięta (i link w `footerMenu`)
- [ ] `public/admin/config.yml`: repozytorium i adres strony
- [ ] Automatyczna publikacja i codzienna przebudowa działają
- [ ] Sprawdzenie na telefonie i komputerze, w obu językach i motywach
- [ ] Ustalone z uczelnią: polityka prywatności, deklaracja dostępności, użycie znaku uczelni
- [ ] Test z czytnikiem ekranu (NVDA lub VoiceOver) na stronie głównej, wpisie i wydarzeniu
