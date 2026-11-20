import rss from '@astrojs/rss';
import type { APIRoute } from 'astro';
import { getLocalised, byDateDesc } from '../../lib/content';
import { langs, site, type Lang } from '../../site.config';

export const getStaticPaths = () => langs.map((lang) => ({ params: { lang } }));
export const GET: APIRoute = async ({ params, site: base }) => {
  const lang = params.lang as Lang;
  const posts = (await getLocalised('posts', lang)).filter((p) => !p.fallback).sort(byDateDesc);
  return rss({
    title: site.name,
    description: site.fullName[lang],
    site: base!,
    items: posts.map((p) => ({ title: p.data.title, description: p.data.description, pubDate: p.data.date, link: `/${lang}/blog/${p.slug}/` })),
    customData: `<language>${lang}</language>`,
  });
};
