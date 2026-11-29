# Instrukcja dla osoby prowadzącej stronę koła

Ta instrukcja jest dla osoby, która dodaje wydarzenia, wpisy, zdjęcia i pliki. Nie musisz znać programowania. Każdą zmianę robi się tak samo: **wrzucasz, zmieniasz albo usuwasz plik na serwerze**, a strona od razu pokazuje nowy stan. Niczego nie trzeba budować ani restartować.

## Spis treści

1. [Połączenie z serwerem](#1-połączenie-z-serwerem)
2. [Co jest gdzie](#2-co-jest-gdzie)
3. [Wydarzenia](#3-wydarzenia)
4. [Wpisy](#4-wpisy)
5. [Galeria](#5-galeria)
6. [Opracowania (PDF i inne pliki)](#6-opracowania-pdf-i-inne-pliki)
7. [Strona główna, kontakt i ustawienia](#7-strona-główna-kontakt-i-ustawienia)
8. [Formatowanie tekstu (Markdown) i wzory](#8-formatowanie-tekstu-markdown-i-wzory)
9. [Sprawdzenie po zmianach](#9-sprawdzenie-po-zmianach)
10. [Podgląd przed publikacją](#10-podgląd-przed-publikacją)
11. [Szkice i ukrywanie](#11-szkice-i-ukrywanie)
12. [Gdy coś nie działa](#12-gdy-coś-nie-działa)
13. [Przekazanie strony następcy](#13-przekazanie-strony-następcy)

---

## 1. Połączenie z serwerem

Potrzebujesz programu do przesyłania plików. Na Windowsie polecamy **WinSCP**, na macOS i Linuksie **FileZilla** (też jest na Windowsa). Oba są darmowe.

Dane połączenia (z panelu serwera uczelni):

| Pole | Wartość |
|---|---|
| Protokół | **SFTP** |
| Serwer (host) | `home.<uczelnia>.edu.pl` (dokładny adres jest w panelu) |
| Port | 22 |
| Użytkownik i hasło | dane konta **koła**, nie prywatnego konta studenta |

Po połączeniu wejdź do katalogu **`public_html`**. Wszystko, co tam jest, to strona.

> **Wskazówka:** pliki tekstowe edytuj w programie, który zapisuje w UTF-8: Notatnik w Windows 10/11, TextEdit (w trybie zwykłego tekstu), VS Code lub Notepad++. W WinSCP możesz kliknąć plik dwa razy, poprawić go i zapisać, a program sam odeśle go na serwer. Nie używaj Worda.

## 2. Co jest gdzie

```
public_html/
├── tresci/                ← TU pracujesz
│   ├── ustawienia.txt     nazwa koła, e-mail, miejsce obserwacji
│   ├── start.md           krótki tekst na stronie głównej
│   ├── kontakt.md         tekst na stronie Kontakt
│   ├── wydarzenia.md      wszystkie wydarzenia w jednym pliku
│   ├── wpisy/             wpisy (pliki .md) i ich zdjęcia
│   ├── galeria/           zdjęcia (+ opisy .txt)
│   └── opracowania/       PDF-y i inne pliki do pobrania (+ opisy .txt)
├── strona/                ← wygląd i mechanika strony, nie ruszaj
├── index.php, wpisy.php…  ← strony, nie ruszaj
└── sprawdz.php            strona kontrolna (zob. punkt 9)
```

**Zasada nazw plików:** małe litery, cyfry i myślniki, bez spacji i polskich znaków. Na początku data: `2026-12-13-geminidy.jpg`. Data w nazwie ustala kolejność, najnowsze są pierwsze.

## 3. Wydarzenia

Wszystkie wydarzenia są w **jednym pliku**: `tresci/wydarzenia.md`. Każde wygląda tak:

```
## 13.12.2026, 21:00 — Obserwacja Geminidów
Miejsce: Dach wydziału
Zapisy: https://forms.office.com/…

Opis wydarzenia. Może mieć kilka akapitów, **pogrubienia** i [linki](https://…).
```

- Pierwsza linia: dwa krzyżyki `##`, spacja, data `DD.MM.RRRR`, opcjonalnie przecinek i godzina `GG:MM`, myślnik i tytuł. Bez godziny: `## 13.12.2026 — Tytuł`.
- `Miejsce:` i `Zapisy:` są opcjonalne. Gdy podasz `Zapisy:` z adresem formularza, pojawi się przycisk „Zapisz się”.
- Po pustej linii opis.
- **Kolejność w pliku nie ma znaczenia.** Strona sama sortuje wydarzenia.
- **Wydarzenie samo przechodzi do „Historii”** 6 godzin po rozpoczęciu (bez godziny: następnego dnia). Nie trzeba niczego przenosić.
- Relację po wydarzeniu dopisz po prostu w jego opisie.
- Żeby usunąć wydarzenie, skasuj jego fragment, od `##` do następnego `##`.

## 4. Wpisy

Wpis to plik `.md` w `tresci/wpisy/`, np. `2026-11-18-ksiezyc-z-dachu.md`:

```
# Tytuł wpisu

Autor: Imię Nazwisko

Pierwszy akapit. Jego początek pojawi się na liście wpisów jako zajawka.

![Co widać na zdjęciu](2026-11-18-ksiezyc.jpg "Podpis pod zdjęciem")

## Śródtytuł

Dalsza treść…
```

- Pierwsza linia `# Tytuł` to tytuł wpisu. Linia `Autor:` jest opcjonalna.
- Data pochodzi z nazwy pliku.
- **Zdjęcia do wpisu** wrzuć do tego samego katalogu `tresci/wpisy/`. W tekście wstaw `![opis](nazwa-pliku.jpg)`. Opis w nawiasach kwadratowych jest dla osób niewidomych, więc napisz w nim, co jest na zdjęciu. Tekst w cudzysłowie (opcjonalny) pojawi się jako podpis pod zdjęciem.
- Pierwsze zdjęcie we wpisie staje się miniaturą na liście wpisów.
- Żeby dodać link do pliku z opracowań: `[Ściągawka (PDF)](../opracowania/2026-10-sciagawka-teleskop.pdf)`.
- Wpis znika ze strony, gdy usuniesz plik albo dodasz `_` na początku nazwy.

## 5. Galeria

Wrzuć zdjęcie do `tresci/galeria/`, np. `2026-01-18-m42.jpg`. Obok wrzuć plik tekstowy **o tej samej nazwie**, tylko z końcówką `.txt` (`2026-01-18-m42.txt`):

```
Tytuł: Mgławica w Orionie (M42)
Opis: Czerwono-turkusowa mgławica emisyjna na tle gwiazd
Autor: Anna Kowalska
Szczegóły: Refraktor 80/480 mm, ZWO ASI533MC, 96 × 60 s
```

- `Tytuł` pojawi się pod zdjęciem. Bez pliku `.txt` tytuł powstanie z nazwy pliku.
- `Opis` czytają osoby niewidome. Napisz krótko, co widać na zdjęciu. **To wymóg dostępności (WCAG), nie pomijaj go.**
- `Autor` i `Szczegóły` są opcjonalne.
- Formaty: JPG, PNG, WebP (GIF bez zmniejszania).
- **Rozmiar:** najlepiej do ok. 2500 px dłuższego boku i kilku MB. Serwer sam robi z dużego zdjęcia mniejsze kopie, ale bardzo duże pliki (np. 50 MB z aparatu) zmniejsz przed wgraniem, np. programem IrfanView, GIMP lub Podgląd na macOS.

## 6. Opracowania (PDF i inne pliki)

Wrzuć plik do `tresci/opracowania/`, np. `2026-10-sciagawka-teleskop.pdf`. Obok, opcjonalnie, plik z opisem o tej samej nazwie (`2026-10-sciagawka-teleskop.txt`):

```
Tytuł: Ściągawka: pierwsza noc z teleskopem
Autor: Zarząd koła

Krótki opis, co jest w pliku. Może mieć kilka zdań.
```

- Data w nazwie może być pełna (`2026-10-05-…`) albo sam miesiąc (`2026-10-…`).
- Obsługiwane pliki: PDF, ZIP, ODT/ODS/ODP, DOCX/XLSX/PPTX, CSV, IPYNB.
- PDF-y dla wszystkich: przy eksporcie z Worda czy LibreOffice zaznacz opcję „PDF z tagami / dostępny”.

## 7. Strona główna, kontakt i ustawienia

- `tresci/start.md`: dwa, trzy zdania pod nazwą koła na stronie głównej.
- `tresci/kontakt.md`: treść strony Kontakt (jak dołączyć, gdzie się spotykacie, opiekun). Adres e-mail jest dodawany automatycznie z ustawień.
- `tresci/ustawienia.txt`:

```
Nazwa: SKN Astronomii
Pełna nazwa: Studenckie Koło Naukowe Astronomii
Uczelnia: Wydział Fizyki, …
E-mail: kolo@…edu.pl
Miejsce obserwacji: Dach wydziału
Szerokość geograficzna: 52.2297
Długość geograficzna: 21.0122
```

Współrzędne odczytasz z Map Google: kliknij prawym przyciskiem miejsce na mapie. Pierwsza liczba to szerokość, druga długość. Na ich podstawie strona rysuje mapę nieba i pas „Niebo dziś”.

## 8. Formatowanie tekstu (Markdown) i wzory

| Piszesz | Wychodzi |
|---|---|
| `**pogrubienie**` | **pogrubienie** |
| `*kursywa*` | *kursywa* |
| `[tekst linku](https://adres)` | link |
| `## Śródtytuł` | śródtytuł (we wpisach i na stronie kontaktu) |
| `- punkt` (każdy w nowej linii) | lista punktowana |
| `1. punkt` | lista numerowana |
| `> cytat` | cytat |
| `![opis](plik.jpg "podpis")` | zdjęcie z podpisem |
| pusta linia | nowy akapit |

**Tabela:**

```
| Obiekt | Jasność |
|---|---|
| Wenus | −4,2 mag |
```

**Wzory (LaTeX):** w tekście `$E = mc^2$`, osobno w linii:

```
$$
F = G \frac{m_1 m_2}{r^2}
$$
```

Znak dolara bez wzoru (np. cena) zapisz jako `\$`.

## 9. Sprawdzenie po zmianach

Po każdej większej zmianie otwórz w przeglądarce **`adres-strony/sprawdz.php`**. Strona kontrolna pokaże:

- wydarzenia z datą, której strona nie rozumie (takie wydarzenia są niewidoczne),
- zdjęcia bez opisu dla niewidomych,
- zdjęcia użyte we wpisach, których nie ma na serwerze (np. literówka w nazwie),
- zbyt duże pliki, pliki w złym katalogu i opisy `.txt` bez pary,
- czy działa zmniejszanie zdjęć.

Gdy widzisz „Wszystko w porządku.”, jest dobrze.

## 10. Podgląd przed publikacją

Większe zmiany (np. nowy wygląd od administratora) można najpierw obejrzeć w podkatalogu:

1. Utwórz na serwerze `public_html/test/`.
2. Wgraj tam **całą** stronę, czyli zawartość `public_html` łącznie z `strona/` i `tresci/`.
3. Obejrzyj `adres-strony/test/`.
4. Jeśli wszystko gra, wgraj zmienione pliki do właściwego `public_html`, a katalog `test/` usuń.

Przy zwykłym dodawaniu treści podgląd nie jest potrzebny: wystarczy sprawdzić stronę po wgraniu.

## 11. Szkice i ukrywanie

Plik lub katalog, którego nazwa zaczyna się od `_` (podkreślenia), jest **niewidoczny** na stronie. Tak możesz trzymać szkic wpisu (`_2026-12-20-szkic.md`) albo schować zdjęcie bez usuwania. Żeby opublikować, usuń `_` z nazwy.

> Pliki ukryte w ten sposób nadal leżą na serwerze. Ktoś, kto zna dokładny adres, może je otworzyć. Nie trzymaj tam niczego poufnego.

## 12. Gdy coś nie działa

| Objaw | Co zrobić |
|---|---|
| Wydarzenia nie ma na stronie | Otwórz `sprawdz.php`. Najczęściej winna jest literówka w dacie albo brak `##` na początku. |
| Zamiast polskich liter dziwne znaki | Zapisz plik jako UTF-8 (Notatnik: Zapisz jako → Kodowanie UTF-8). |
| Zdjęcie we wpisie się nie pokazuje | Sprawdź wielkość liter i rozszerzenie: `Foto.JPG` to nie to samo co `foto.jpg`. |
| Tekst pokazuje się z gwiazdkami i krzyżykami | Przeglądarka ma wyłączony JavaScript albo coś blokuje skrypty. Treść jest wtedy czytelna, tylko bez formatowania. |
| Zdjęcia ładują się wolno | Zmniejsz je przed wgraniem. W `sprawdz.php` sprawdź, czy miniatury działają. |
| Strona pokazuje błąd 500 | Jeśli ktoś dodał plik `.htaccess`, usuń go. Jeśli nie, zgłoś to administratorowi. |
| Coś się zepsuło po zmianie | Przywróć poprzednią wersję pliku z kopii (punkt 13). |

## 13. Przekazanie strony następcy

- Strona działa na **koncie koła**, nie na prywatnym koncie studenta. Przy zmianie zarządu przekaż hasło do tego konta (i zmieńcie je).
- **Kopia zapasowa:** raz na semestr pobierz cały katalog `public_html` na dysk koła (w WinSCP przeciągnij go na komputer). Najważniejszy jest katalog `tresci/`, bo tylko w nim są wasze treści.
- Przekaż następcy tę instrukcję. Plik `ADMINISTRATOR.md` jest dla osoby technicznej, która zmienia wygląd lub menu.
