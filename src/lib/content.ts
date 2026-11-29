import { getCollection, type CollectionEntry } from 'astro:content';
import type { Lang } from '../site.config';

type Localised = 'posts' | 'events' | 'projects' | 'pages';

/** "radioteleskop-start/index.pl" → { slug: "radioteleskop-start", lang: "pl" } */
export function parseId(id: string) {
  const m = id.match(/^(.*)\/index\.(pl|en)$/);
  if (!m) throw new Error(`Nieprawidłowa nazwa pliku treści: ${id}`);
  return { slug: m[1], lang: m[2] as Lang };
}

export type Item<C extends Localised> = CollectionEntry<C> & {
  slug: string;
  lang: Lang;
  /** true, gdy pokazujemy wersję polską, bo brakuje tłumaczenia */
  fallback: boolean;
  /** języki, w których wpis istnieje */
  available: Lang[];
};

/**
 * Wpisy dla danego języka. Brakujące tłumaczenie zastępowane jest wersją polską
 * z flagą `fallback`, żeby na stronie angielskiej było widać „Polish only”.
 */
export async function getLocalised<C extends Localised>(collection: C, lang: Lang): Promise<Item<C>[]> {
  const all = (await getCollection(collection)) as CollectionEntry<C>[];
  const bySlug = new Map<string, Partial<Record<Lang, CollectionEntry<C>>>>();
  for (const e of all) {
    if ((e.data as { draft?: boolean }).draft && import.meta.env.PROD) continue;
    const { slug, lang: l } = parseId(e.id);
    bySlug.set(slug, { ...bySlug.get(slug), [l]: e });
  }
  const out: Item<C>[] = [];
  for (const [slug, v] of bySlug) {
    const entry = v[lang] ?? v.pl ?? v.en;
    if (!entry) continue;
    const entryLang = parseId(entry.id).lang;
    out.push(Object.assign(entry, { slug, lang: entryLang, fallback: entryLang !== lang, available: Object.keys(v) as Lang[] }));
  }
  return out;
}

export const byDateDesc = (a: { data: { date: Date } }, b: { data: { date: Date } }) =>
  b.data.date.valueOf() - a.data.date.valueOf();
