import type { APIRoute } from 'astro';
import { getLocalised } from '../../../lib/content';
import { langs, site, type Lang } from '../../../site.config';

export async function getStaticPaths() {
  const paths = [];
  for (const lang of langs) for (const event of await getLocalised('events', lang)) paths.push({ params: { lang, slug: event.slug }, props: { event } });
  return paths;
}
const stamp = (d: Date) => d.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, '');
const esc = (s: string) => s.replace(/[\;,]/g, (m) => '\\' + m).replace(/\n/g, '\\n');

// Plik .ics dla jednego wydarzenia (do dodania w kalendarzu Google, Outlook, Apple).
export const GET: APIRoute = ({ props, params, site: base }) => {
  const e = props.event.data;
  const end = e.end ?? new Date(e.start.getTime() + 2 * 3600e3);
  const link = new URL(`/${params.lang as Lang}/events/${params.slug}/`, base);
  const body = [
    'BEGIN:VCALENDAR', 'VERSION:2.0', `PRODID:-//${site.name}//PL`, 'CALSCALE:GREGORIAN', 'BEGIN:VEVENT',
    `UID:${params.slug}@${link.host}`, `DTSTAMP:${stamp(new Date())}`, `DTSTART:${stamp(e.start)}`, `DTEND:${stamp(end)}`,
    `SUMMARY:${esc(e.title)}`, `DESCRIPTION:${esc(e.description + '\n' + link)}`, `LOCATION:${esc(e.place)}`, `URL:${link}`,
    'END:VEVENT', 'END:VCALENDAR',
  ].join('\r\n');
  return new Response(body, { headers: { 'Content-Type': 'text/calendar; charset=utf-8' } });
};
