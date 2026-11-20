// @ts-check
import { defineConfig } from 'astro/config';
import mdx from '@astrojs/mdx';
import { unified } from '@astrojs/markdown-remark';
import remarkMath from 'remark-math';
import rehypeKatex from 'rehype-katex';
import { katexMacros } from './src/lib/katex-macros.mjs';

export default defineConfig({
  // Docelowy adres strony — zmienić po otrzymaniu subdomeny od uczelni.
  site: 'https://astro.example.edu.pl',
  trailingSlash: 'always',
  i18n: {
    locales: ['pl', 'en'],
    defaultLocale: 'pl',
    routing: { prefixDefaultLocale: true, redirectToDefaultLocale: false },
  },
  markdown: {
    // Wzory w składni LaTeX ($...$ i $$...$$) renderowane do HTML przy budowaniu.
    processor: unified({
      remarkPlugins: [remarkMath],
      rehypePlugins: [[rehypeKatex, { macros: katexMacros, strict: false }]],
    }),
  },
  integrations: [mdx()],
});
