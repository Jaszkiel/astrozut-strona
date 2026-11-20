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
export type Lang = 'pl' | 'en';
export const langs: Lang[] = ['pl', 'en'];
