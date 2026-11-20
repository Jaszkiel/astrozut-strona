// Generuje src/data/sky.json z katalogu d3-celestial (BSD-3, (c) Olaf Frohn).
// Uruchom: npm run data:stars  (potrzebne tylko przy zmianie limitu jasności)
import { readFileSync, writeFileSync } from 'node:fs';

const DATA = new URL('../node_modules/d3-celestial/data/', import.meta.url);
const read = (f) => JSON.parse(readFileSync(new URL(f, DATA), 'utf8'));
const MAG_LIMIT = 5.0;
const ra = (lon) => +(lon < 0 ? lon + 360 : lon).toFixed(2);
const r2 = (x) => +x.toFixed(2);

const names = read('starnames.json');
const stars = [];
for (const f of read('stars.6.json').features) {
  const { mag, bv } = f.properties;
  if (mag > MAG_LIMIT) continue;
  const [lon, lat] = f.geometry.coordinates;
  const n = names[f.id];
  const row = [ra(lon), r2(lat), +mag.toFixed(1), +(parseFloat(bv) || 0.6).toFixed(1)];
  if (n && n.name && mag < 2.6) row.push(n.name, n.c);
  stars.push(row);
}
stars.sort((a, b) => a[2] - b[2]);

const lines = read('constellations.lines.json').features.map((f) => ({
  id: f.id,
  l: f.geometry.coordinates.map((seg) => seg.map(([lo, la]) => [ra(lo), r2(la)])),
}));
const cons = Object.fromEntries(read('constellations.json').features.map((f) => [f.id, f.properties.name]));
for (const c of lines) {
  const pts = c.l.flat();
  // środek etykiety: średnia wektorów jednostkowych (odporna na przejście RA 0/360)
  let x = 0, y = 0, z = 0;
  for (const [a, d] of pts) {
    const A = (a * Math.PI) / 180, D = (d * Math.PI) / 180;
    x += Math.cos(D) * Math.cos(A); y += Math.cos(D) * Math.sin(A); z += Math.sin(D);
  }
  const A = Math.atan2(y, x), D = Math.atan2(z, Math.hypot(x, y));
  c.c = [ra((A * 180) / Math.PI > 180 ? (A * 180) / Math.PI - 360 : (A * 180) / Math.PI), r2((D * 180) / Math.PI)];
  c.n = cons[c.id] || c.id;
}
writeFileSync(new URL('../src/data/sky.json', import.meta.url), JSON.stringify({ stars, lines }));
console.log(`gwiazd: ${stars.length}, gwiazdozbiorów: ${lines.length}`);
