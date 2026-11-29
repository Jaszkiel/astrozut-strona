---
title: Budujemy radioteleskop na linię wodoru 21 cm
description: Ruszył nasz największy projekt. Chcemy w tym roku zobaczyć ramiona Drogi Mlecznej w falach radiowych — z dachu wydziału.
date: 2026-10-14
author: Zespół Radio
kind: news
tags: [radio, projekt]
---

W październiku zespół radiowy złożył pierwszy prototyp odbiornika. Cel na ten rok akademicki: zarejestrować emisję neutralnego wodoru w Drodze Mlecznej i zmierzyć, jak szybko poruszają się jej ramiona.

## Dlaczego akurat 21 cm

Atom wodoru w stanie podstawowym może zmienić orientację spinu elektronu względem protonu. Ta zmiana uwalnia foton o ściśle określonej częstotliwości:

$$
\nu_0 = 1420{,}405\,751\,768 \unit{MHz}, \qquad \lambda = \frac{c}{\nu_0} \approx 21{,}1 \unit{cm}.
$$

Przejście jest niezwykle rzadkie dla pojedynczego atomu, ale wodoru w Galaktyce jest tak dużo, że sygnał da się złapać nawet niewielką anteną. Pył międzygwiazdowy, który zasłania światło widzialne, dla tej długości fali jest przezroczysty.

## Co zmierzymy

Obłoki wodoru, które się do nas zbliżają lub oddalają, przesuwają linię w częstotliwości (efekt Dopplera). Prędkość radialna wynosi

$$
v_r = c \, \frac{\nu_0 - \nu}{\nu_0},
$$

czyli przesunięcie o $4{,}74 \unit{kHz}$ odpowiada prędkości około $1 \kms$. Mierząc widmo w różnych kierunkach płaszczyzny Galaktyki, możemy narysować jej krzywą rotacji.

![Wykres widma z wyraźnym pikiem linii wodoru](./widmo.jpg "Tak ma wyglądać nasze pierwsze widmo: pik linii wodoru przesunięty efektem Dopplera (grafika przykładowa).")

## Plan sprzętowy

| Element | Wybór | Status |
| --- | --- | --- |
| Antena | czasza 1,2 m (dawna antena satelitarna) | zdobyta |
| Feed | lejek rurowy na 1420 MHz | projekt |
| Wzmacniacz | LNA o niskim szumie + filtr pasmowy | zamówione |
| Odbiornik | SDR, próbkowanie 2,4 MS/s | działa na stole |
| Oprogramowanie | FFT + uśrednianie widm, zapis do plików | w budowie |

Rozdzielczość kątową czaszy szacujemy z kryterium Rayleigha: $\theta \approx 1{,}22\,\lambda / D \approx 12^\circ$. To mało jak na teleskop, ale wystarcza, żeby rozróżnić ramiona Galaktyki.

## Dołącz

Szukamy osób, które lubią elektronikę, przetwarzanie sygnałów albo Pythona. Docelowo widmo z teleskopu ma być widoczne na żywo na tej stronie.
