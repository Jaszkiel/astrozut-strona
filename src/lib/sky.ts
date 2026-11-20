// Obliczenia „Niebo dziś”. Ten sam kod działa przy budowaniu strony (wartości
// zapasowe bez JavaScriptu) i w przeglądarce (wartości na bieżącą chwilę).
import * as A from 'astronomy-engine';

export type Planet = { id: string; alt: number; dir: string; mag: number };
export type SkyToday = {
  when: Date;
  sunset: Date | null;
  sunrise: Date | null;
  dark: Date | null;
  moonFraction: number;
  moonWaxing: boolean;
  moonrise: Date | null;
  moonset: Date | null;
  planets: Planet[];
  nextFull: Date;
  nextNew: Date;
};

const BODIES = ['Mercury', 'Venus', 'Mars', 'Jupiter', 'Saturn'] as const;
const DIRS = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
export const compass = (az: number) => DIRS[Math.round(az / 45) % 8];

const when = (t: A.AstroTime | null) => (t ? t.date : null);

/** Dane na najbliższy wieczór, licząc od chwili `now`. */
export function skyToday(now: Date, lat: number, lon: number, height = 0): SkyToday {
  const obs = new A.Observer(lat, lon, height);
  // Szukamy od południa bieżącego dnia (lub od teraz, jeśli jest już po południu słonecznym).
  const start = A.MakeTime(new Date(now.getTime() - 6 * 3600e3));
  const sunset = when(A.SearchRiseSet(A.Body.Sun, obs, -1, start, 2));
  const sunrise = when(A.SearchRiseSet(A.Body.Sun, obs, +1, A.MakeTime(sunset ?? now), 2));
  const dark = when(A.SearchAltitude(A.Body.Sun, obs, -1, start, 2, -18));
  const t0 = A.MakeTime(now);
  const ill = A.Illumination(A.Body.Moon, t0);
  const phase = A.MoonPhase(t0);
  const moonrise = when(A.SearchRiseSet(A.Body.Moon, obs, +1, start, 2));
  const moonset = when(A.SearchRiseSet(A.Body.Moon, obs, -1, start, 2));

  // Planety: wysokość godzinę po zakończeniu zmierzchu cywilnego.
  const civil = when(A.SearchAltitude(A.Body.Sun, obs, -1, start, 2, -6)) ?? now;
  const tEve = A.MakeTime(new Date(civil.getTime() + 3600e3));
  const planets: Planet[] = [];
  for (const b of BODIES) {
    const eq = A.Equator(b as A.Body, tEve, obs, true, true);
    const hor = A.Horizon(tEve, obs, eq.ra, eq.dec, 'normal');
    if (hor.altitude > 5) planets.push({ id: b, alt: Math.round(hor.altitude), dir: compass(hor.azimuth), mag: +A.Illumination(b as A.Body, tEve).mag.toFixed(1) });
  }
  planets.sort((a, b) => a.mag - b.mag);

  const quarter = (q: number) => {
    let mq = A.SearchMoonQuarter(t0);
    while (mq.quarter !== q) mq = A.NextMoonQuarter(mq);
    return mq.time.date;
  };
  return {
    when: now,
    sunset,
    sunrise,
    dark,
    moonFraction: ill.phase_fraction,
    moonWaxing: phase < 180,
    moonrise,
    moonset,
    planets,
    nextFull: quarter(2),
    nextNew: quarter(0),
  };
}

/** Ścieżka SVG oświetlonej części tarczy Księżyca (promień r, środek 0,0). */
export function moonPath(fraction: number, waxing: boolean, r = 20): string {
  const k = 1 - 2 * fraction; // szerokość terminatora: 1 = nów, -1 = pełnia
  const rx = Math.abs(k) * r;
  const outer = waxing ? 1 : 0; // na półkuli północnej przybywający oświetlony z prawej
  const inner = k > 0 ? (waxing ? 0 : 1) : waxing ? 1 : 0;
  return `M0 ${-r} A${r} ${r} 0 0 ${outer} 0 ${r} A${rx.toFixed(2)} ${r} 0 0 ${inner} 0 ${-r}Z`;
}

export const planetNames = {
  pl: { Mercury: 'Merkury', Venus: 'Wenus', Mars: 'Mars', Jupiter: 'Jowisz', Saturn: 'Saturn', Moon: 'Księżyc', Sun: 'Słońce' },
  en: { Mercury: 'Mercury', Venus: 'Venus', Mars: 'Mars', Jupiter: 'Jupiter', Saturn: 'Saturn', Moon: 'Moon', Sun: 'Sun' },
} as const;

export const dirNames = {
  pl: { N: 'N', NE: 'NE', E: 'E', SE: 'SE', S: 'S', SW: 'SW', W: 'W', NW: 'NW' },
  en: { N: 'N', NE: 'NE', E: 'E', SE: 'SE', S: 'S', SW: 'SW', W: 'W', NW: 'NW' },
};
