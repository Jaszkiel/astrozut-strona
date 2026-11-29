// Zbiera licencje bibliotek i danych, które trafiają do przeglądarki odwiedzających,
// do pliku public/licencje.txt (link w stopce). Uruchamiane automatycznie przed `npm run build`.
import { readFileSync, writeFileSync } from 'node:fs';

const nm = (p) => new URL(`../node_modules/${p}`, import.meta.url);
const read = (p) => readFileSync(nm(p), 'utf8').trim();
const pkg = (p) => JSON.parse(read(`${p}/package.json`));

// Astronomy Engine nie ma osobnego pliku LICENSE w paczce npm — licencja jest w nagłówku kodu.
const astronomy = read('astronomy-engine/astronomy.js').match(/MIT License[\s\S]*?SOFTWARE\./)[0].replace(/^ {4}/gm, '');

const parts = [
  ['Katalog gwiazd, linie i nazwy gwiazdozbiorów (mapa nieba) — d3-celestial ' + pkg('d3-celestial').version,
   'https://github.com/ofrohn/d3-celestial\nWykorzystano tylko pliki danych (stars.6.json, starnames.json, constellations.json, constellations.lines.json),\nprzetworzone do src/data/sky.json. Źródła danych według autora: XHIP — Extended Hipparcos Compilation\n(Anderson, Francis 2012, VizieR V/137D), katalogi krzyżowe nazw gwiazd (VizieR IV/27A, IV/22), strona gwiazdozbiorów IAU.\n\n' + read('d3-celestial/LICENSE')],
  ['Obliczenia pozycji Słońca, Księżyca i planet — Astronomy Engine ' + pkg('astronomy-engine').version,
   'https://github.com/cosinekitty/astronomy\n\n' + astronomy],
  ['Wzory matematyczne (style i czcionki) — KaTeX ' + pkg('katex').version, 'https://katex.org\n\n' + read('katex/LICENSE')],
  ['Czcionka Syne', 'https://fontsource.org/fonts/syne\n\n' + read('@fontsource/syne/LICENSE')],
  ['Czcionka Atkinson Hyperlegible Next', 'https://fontsource.org/fonts/atkinson-hyperlegible-next\n\n' + read('@fontsource/atkinson-hyperlegible-next/LICENSE')],
];

const line = '='.repeat(78);
const text = [
  'Licencje oprogramowania i danych użytych na tej stronie',
  'Licenses of third-party software and data used on this website',
  '',
  'Kod strony: SKN Astronomii. Treści: autorzy wpisów i zdjęć, o ile nie podano inaczej.',
  '',
  ...parts.flatMap(([title, body]) => [line, title, line, '', body, '']),
].join('\n');

writeFileSync(new URL('../public/licencje.txt', import.meta.url), text + '\n');
console.log('public/licencje.txt:', parts.length, 'pozycji');
