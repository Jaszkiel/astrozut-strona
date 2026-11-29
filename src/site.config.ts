// Jedno miejsce na dane koła. Zmiana tutaj zmienia je na całej stronie.
export const site = {
  name: 'SKN Astronomii',
  fullName: {
    pl: 'Studenckie Koło Naukowe Astronomii',
    en: 'Student Astronomy Society',
  },
  university: {
    pl: 'Wydział Fizyki, Uczelnia (do uzupełnienia)',
    en: 'Faculty of Physics, University (to be filled in)',
  },
  email: 'kontakt@astro.example.edu.pl',
  address: 'ul. Przykładowa 1, 00-001 Warszawa',
  // Miejsce obserwacji: używane przez mapę nieba i widżet „Niebo dziś”.
  observer: { lat: 52.2297, lon: 21.0122, height: 100, city: 'Warszawa', timeZone: 'Europe/Warsaw' },
  social: [
    { id: 'facebook', label: 'Facebook', url: 'https://facebook.com/' },
    { id: 'instagram', label: 'Instagram', url: 'https://instagram.com/' },
    { id: 'linkedin', label: 'LinkedIn', url: 'https://linkedin.com/' },
  ],
  joinUrl: 'https://forms.example.edu.pl/rekrutacja',
};

/**
 * Menu główne (nagłówek). Kolejność na liście = kolejność na stronie.
 * href: adres bez języka, np. 'blog' → /pl/blog/ i /en/blog/,
 *       albo pełny adres zewnętrzny, np. 'https://...' (otworzy inną stronę).
 */
export const menu: MenuItem[] = [
  { href: 'blog', label: { pl: 'Wpisy', en: 'Posts' } },
  { href: 'events', label: { pl: 'Wydarzenia', en: 'Events' } },
  { href: 'projects', label: { pl: 'Projekty', en: 'Projects' } },
  { href: 'gallery', label: { pl: 'Galeria', en: 'Gallery' } },
  { href: 'about', label: { pl: 'O nas', en: 'About' } },
];

/** Dodatkowe linki w stopce (kolumna „Na stronie”). */
export const footerMenu: MenuItem[] = [
  { href: 'equipment', label: { pl: 'Sprzęt koła', en: 'Our equipment' } },
  { href: 'links', label: { pl: 'Wszystkie linki', en: 'All links' } },
];

/** Sekcja „Czym się zajmujemy” na stronie głównej: [nagłówek, opis]. */
export const homeSections = {
  pl: [
    ['Obserwacje', 'Pokazy nieba, noce meteorów i wyjazdy pod ciemne niebo. Teleskopy od 80 do 200 mm.'],
    ['Astrofotografia', 'Od zdjęć telefonem po kamery astronomiczne i obróbkę stacków.'],
    ['Radioastronomia', 'Budujemy radioteleskop na linię wodoru i piszemy do niego oprogramowanie.'],
    ['Popularyzacja', 'Wykłady, pokazy w szkołach i artykuły na tej stronie.'],
  ],
  en: [
    ['Observing', 'Public viewings, meteor nights and trips to dark skies. Telescopes from 80 to 200 mm.'],
    ['Astrophotography', 'From phone shots to astronomy cameras and stack processing.'],
    ['Radio astronomy', 'We are building a hydrogen-line radio telescope and writing its software.'],
    ['Outreach', 'Lectures, school visits and articles on this site.'],
  ],
} satisfies Record<Lang, [string, string][]>;

export type MenuItem = { href: string; label: { pl: string; en: string } };
export type Lang = 'pl' | 'en';
export const langs: Lang[] = ['pl', 'en'];
