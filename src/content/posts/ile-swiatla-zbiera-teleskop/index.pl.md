---
title: Ile światła zbiera teleskop i co z tego wynika
description: Trzy proste wzory, które wyjaśniają, dlaczego średnica obiektywu jest ważniejsza niż powiększenie.
date: 2026-09-30
author: Sekcja Obserwacyjna
kind: article
tags: [poradnik, sprzęt]
files:
  - title: Ściągawka — parametry teleskopu
    file: /pliki/2026/sciagawka-teleskop.pdf
---

Pytanie, które słyszymy na każdym pokazie: „ile to powiększa?”. Odpowiedź brzmi: to najmniej ważny parametr teleskopu. Liczy się średnica obiektywu $D$.

## Zbieranie światła

Teleskop jest lejkiem na fotony. Ilość zebranego światła rośnie z polem powierzchni obiektywu, czyli z kwadratem średnicy. W porównaniu z okiem o źrenicy $d \approx 7 \unit{mm}$:

$$
\frac{F_\text{teleskop}}{F_\text{oko}} = \left(\frac{D}{d}\right)^2 .
$$

Dla naszego Newtona o średnicy $200 \unit{mm}$ to około $816$ razy więcej światła niż gołym okiem.

## Najsłabsze widoczne gwiazdy

Skala jasności gwiazd jest logarytmiczna: różnica 5 magnitudo to stukrotna różnica strumienia. Stąd przybliżony zasięg teleskopu w ciemnym miejscu[^1]:

$$
m_\text{lim} \approx 2{,}7 + 5 \log_{10}\!\left(\frac{D}{1 \unit{mm}}\right).
$$

| Instrument | Średnica $D$ | Zasięg $m_\text{lim}$ |
| --- | --- | --- |
| Oko | 7 mm | ok. 6,9 |
| Lornetka 10×50 | 50 mm | ok. 11,2 |
| Refraktor 80 mm | 80 mm | ok. 12,2 |
| Newton 200 mm | 200 mm | ok. 14,2 |

## Rozdzielczość i powiększenie

Najmniejszy kąt, przy którym rozróżnimy dwie gwiazdy (kryterium Dawesa), to w przybliżeniu $116''/D_\text{mm}$, dla $200 \unit{mm}$ około $0{,}6''$. Powiększenie zależy tylko od okularu:

$$
M = \frac{f_\text{obiektywu}}{f_\text{okularu}},
$$

a sensowne maksimum to mniej więcej $2\times$ średnica w milimetrach. Wyższe powiększenie daje większy, ale nie ostrzejszy obraz, a w praktyce ogranicza je też niespokojne powietrze.

> Wniosek na zakupy: najpierw średnica i stabilny montaż, potem okulary.

Wszystkie wzory z tego artykułu zebraliśmy na jednej stronie: [pobierz ściągawkę (PDF)](/pliki/2026/sciagawka-teleskop.pdf).

[^1]: To wzór orientacyjny. Wynik zależy od jasności nieba, doświadczenia obserwatora i jakości optyki.
