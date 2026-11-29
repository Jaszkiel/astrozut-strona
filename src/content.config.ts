import { defineCollection } from 'astro:content';
import { glob } from 'astro/loaders';
import { z } from 'astro/zod';

// Każdy wpis to katalog: <slug>/index.pl.md i opcjonalnie <slug>/index.en.md.
// Id wpisu = ścieżka bez rozszerzenia, np. "radioteleskop-start/index.pl".
const loader = (dir: string) =>
  glob({
    pattern: '**/index.{pl,en}.{md,mdx}',
    base: `./src/content/${dir}`,
    generateId: ({ entry }) => entry.replace(/\.mdx?$/, ''),
  });

// Pliki do pobrania (np. PDF). Same pliki leżą w public/pliki/, tutaj tylko odnośnik.
const files = z
  .array(
    z.object({
      title: z.string(),
      file: z.string().regex(/^\/pliki\//, 'Ścieżka pliku musi zaczynać się od /pliki/ (plik leży w public/pliki/)'),
    }),
  )
  .default([]);

const posts = defineCollection({
  loader: loader('posts'),
  schema: ({ image }) =>
    z.object({
      title: z.string(),
      description: z.string(),
      date: z.coerce.date(),
      author: z.string(),
      kind: z.enum(['news', 'article', 'report']).default('news'),
      tags: z.array(z.string()).default([]),
      cover: image().optional(),
      coverAlt: z.string().optional(),
      draft: z.boolean().default(false),
      files,
    }),
});

const events = defineCollection({
  loader: loader('events'),
  schema: z.object({
    title: z.string(),
    description: z.string(),
    kind: z.enum(['observation', 'lecture', 'workshop', 'meeting']),
    start: z.coerce.date(),
    end: z.coerce.date().optional(),
    place: z.string(),
    signup: z.string().url().optional(),
    weatherDependent: z.boolean().default(false),
    files,
  }),
});

const projects = defineCollection({
  loader: loader('projects'),
  schema: ({ image }) =>
    z.object({
      title: z.string(),
      summary: z.string(),
      status: z.enum(['active', 'building', 'planned', 'done']),
      tags: z.array(z.string()).default([]),
      cover: image().optional(),
      coverAlt: z.string().optional(),
      lead: z.string().optional(),
      order: z.number().default(10),
      files,
    }),
});

// Zwykłe podstrony (O nas, Sprzęt…). Nazwa katalogu = adres: pages/sprzet/ → /pl/sprzet/.
const pages = defineCollection({
  loader: loader('pages'),
  schema: ({ image }) =>
    z.object({
      title: z.string(),
      description: z.string(),
      cover: image().optional(),
      coverAlt: z.string().optional(),
      files,
    }),
});

// Zdjęcia: jeden plik na zdjęcie (<slug>/index.md), tytuł w obu językach.
const photos = defineCollection({
  loader: glob({ pattern: '*/index.md', base: './src/content/photos', generateId: ({ entry }) => entry.split('/')[0] }),
  schema: ({ image }) =>
    z.object({
      title: z.object({ pl: z.string(), en: z.string().optional() }),
      object: z.string(),
      image: image(),
      alt: z.object({ pl: z.string(), en: z.string().optional() }),
      author: z.string(),
      date: z.coerce.date(),
      optics: z.string().optional(),
      camera: z.string().optional(),
      exposure: z.string().optional(),
      place: z.string().optional(),
      sample: z.boolean().default(false),
    }),
});

export const collections = { posts, events, projects, photos, pages };
