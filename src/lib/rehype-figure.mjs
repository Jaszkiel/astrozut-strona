// Zamienia obrazek z tytułem, stojący sam w akapicie, na <figure> z podpisem.
// W Markdown:  ![Opis dla niewidomych](./zdjecie.jpg "Podpis widoczny pod zdjęciem")
import { visit } from 'unist-util-visit';

export default function rehypeFigure() {
  return (tree) => {
    visit(tree, 'element', (node, index, parent) => {
      if (node.tagName !== 'p' || !parent || index === undefined) return;
      const kids = node.children.filter((c) => !(c.type === 'text' && !c.value.trim()));
      if (kids.length !== 1 || kids[0].tagName !== 'img') return;
      const img = kids[0];
      const caption = img.properties?.title;
      if (!caption) return;
      delete img.properties.title;
      parent.children[index] = {
        type: 'element',
        tagName: 'figure',
        properties: {},
        children: [img, { type: 'element', tagName: 'figcaption', properties: {}, children: [{ type: 'text', value: String(caption) }] }],
      };
    });
  };
}
