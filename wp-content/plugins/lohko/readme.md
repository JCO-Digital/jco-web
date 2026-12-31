# Lohko (jco-web)

The J&Co Digital site's blocks: a project copy of JCORE Lohko v1.1.3, no longer
connected to the Lohko repo. Blocks are built with `@wordpress/scripts` and
rendered with Timber/Twig, so their markup lives next to the block source
rather than in the theme. New blocks for this site are built here.

## Blocks

All blocks are registered under the `lohko/` namespace.

| Block | Type | What it does |
| --- | --- | --- |
| `lohko/accordions` | static | Interactivity API accordion container. |
| `lohko/accordion-item` | static | A single accordion panel, only valid inside `lohko/accordions`. |
| `lohko/card-container` | static | Grid of cards, 2–4 columns on desktop. Styles: Cards (default) and Checklist (white cards with a checkmark and a short text). |
| `lohko/card-item` | dynamic | A card: Font Awesome icon (classes, from the site's Font Awesome kit), optional title, text, own background colour; with a link the whole card is the link. Only inside `lohko/card-container`. |
| `lohko/image-cards` | static | Grid of small image cards, two in a row, below each other when the block is narrow. |
| `lohko/image-card` | dynamic | A small white card: image on the left, title, text and a link with an arrow. Only inside `lohko/image-cards`. |

> The namespace is `lohko/`, not `jcore/`: WordPress strips `core-` when it turns
> a block name into its `wp-block-*` class without checking that the match is at
> the start, so a `jcore/` namespace produces mangled class names.

## Requirements

- WordPress 6.8 or newer, for `wp_register_block_types_from_metadata_collection()`.
- PHP 8.2.
- Timber 2, provided by `jcore/ydin`.

The card icons need the Font Awesome plugin (the site's Pro kit), which loads
the icons on the site and in the block editor.

## Development

```
make install   Install dependencies.
make build     Build once.
make dev       Install, then watch.

pnpm lint:js       ESLint.
pnpm lint:css      Stylelint.
pnpm format        Prettier, WordPress style.
pnpm env:start     Start a wp-env instance with this plugin active.
```

The build writes `build/blocks-manifest.php`, which `lohko.php` uses to register
every block in one pass.

## Translations

Every block declares the `lohko` text domain. Regenerate the catalogue with
`pnpm make-pot`, then `pnpm make-json` for the editor scripts.
