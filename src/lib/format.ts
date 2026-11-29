import { site, type Lang } from '../site.config';

const tz = site.observer.timeZone;
const loc = (lang: Lang) => (lang === 'pl' ? 'pl-PL' : 'en-GB');

export const fmtDate = (d: Date, lang: Lang) =>
  new Intl.DateTimeFormat(loc(lang), { day: 'numeric', month: 'long', year: 'numeric', timeZone: tz }).format(d);
export const fmtTime = (d: Date, lang: Lang) =>
  new Intl.DateTimeFormat(loc(lang), { hour: '2-digit', minute: '2-digit', timeZone: tz }).format(d);
export const fmtWeekday = (d: Date, lang: Lang) =>
  new Intl.DateTimeFormat(loc(lang), { weekday: 'short', timeZone: tz }).format(d);
export const fmtMonthShort = (d: Date, lang: Lang) =>
  new Intl.DateTimeFormat(loc(lang), { month: 'short', timeZone: tz }).format(d).replace('.', '');
export const dayOfMonth = (d: Date) =>
  new Intl.DateTimeFormat('en-GB', { day: 'numeric', timeZone: tz }).format(d);
export const isoDate = (d: Date) => d.toISOString();

/** Adres w obrębie strony: url('pl', 'blog', slug) → "/pl/blog/slug/" */
export const url = (...parts: string[]) => '/' + parts.filter(Boolean).join('/') + '/';

/** Adres pozycji menu: zewnętrzny zostaje bez zmian, wewnętrzny dostaje prefiks języka. */
export const menuHref = (lang: string, href: string) => (/^https?:\/\//.test(href) ? href : url(lang, href));
