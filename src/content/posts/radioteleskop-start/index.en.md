---
title: We are building a 21 cm hydrogen-line radio telescope
description: Our biggest project has started. This year we want to see the arms of the Milky Way in radio waves, from the faculty roof.
date: 2026-10-14
author: Radio team
kind: news
tags: [radio, project]
---

In October the radio team assembled the first receiver prototype. The goal for this academic year: record emission from neutral hydrogen in the Milky Way and measure how fast its arms are moving.

## Why 21 cm

A ground-state hydrogen atom can flip the spin of its electron relative to the proton. The flip releases a photon at a precisely known frequency:

$$
\nu_0 = 1420.405\,751\,768 \unit{MHz}, \qquad \lambda = \frac{c}{\nu_0} \approx 21.1 \unit{cm}.
$$

For a single atom the transition is extremely rare, but the Galaxy contains so much hydrogen that even a small antenna picks up the signal. Interstellar dust, which hides visible light, is transparent at this wavelength.

## What we will measure

Hydrogen clouds moving towards or away from us shift the line in frequency (the Doppler effect). The radial velocity is

$$
v_r = c \, \frac{\nu_0 - \nu}{\nu_0},
$$

so a shift of $4.74 \unit{kHz}$ corresponds to about $1 \kms$. By measuring spectra along the plane of the Galaxy we can plot its rotation curve.

![Spectrum plot with a clear hydrogen-line peak](./widmo.jpg "This is what our first spectrum should look like: the hydrogen-line peak shifted by the Doppler effect (sample image).")

## Hardware plan

| Part | Choice | Status |
| --- | --- | --- |
| Antenna | 1.2 m dish (former satellite antenna) | acquired |
| Feed | can feed for 1420 MHz | design |
| Amplifier | low-noise LNA + band-pass filter | ordered |
| Receiver | SDR, 2.4 MS/s sampling | working on the bench |
| Software | FFT + spectrum averaging, saving to files | in progress |

We estimate the dish's angular resolution from the Rayleigh criterion: $\theta \approx 1.22\,\lambda / D \approx 12^\circ$. That is coarse for a telescope, but enough to separate the arms of the Galaxy.

## Join in

We are looking for people who enjoy electronics, signal processing or Python. Eventually the spectrum from the telescope will be shown live on this site.
