# Plan: remove Tailwind from the jco theme

Status: planned, not started. Branch: `chore/remove-tailwind` (from `develop`).

## Why

Tailwind is barely used, but it still sets the site's base styles. Its base
reset (preflight) loads inside `dist/css/theme.css`, *after* WordPress's
theme.json global styles, and overrides them (e.g. `h1–h6 { font-size: inherit }`
made every heading body-sized until `typography.css` set the sizes again).
Other JCORE projects have dropped Tailwind; this one can too.

## What uses Tailwind today

| Where | What |
|---|---|
| `views/page-clip.twig` (1,779 lines) | Almost all generated classes (Inter, zinc colours, gradients). **Not used**: no PHP or page template references it. Leftover from a Tailwind starter template. |
| `views/single.twig` | `flex`, `mr-2`, `ml-auto`, `mb-10` |
| `views/header.twig` | `antialiased`, `tracking-tight` on `<body>` |
| `views/partials/search.twig` | `hidden`, `container` |
| `views/layout.twig` | `sr-only` |
| Content (DB, "Additional CSS class") | `p-0` ×32, `mt-4` ×32, `mb-0` ×14, `bg-white` ×6, `rounded-full` ×4, `overflow-hidden` ×4 (count again before removing; see below) |
| `src/css/partials/tailwind.css` | `@tailwind` directives, base list styles, `.btn` / `.btn-sm` via `@apply` |
| `tailwind.config.js` | Palette and breakpoints from theme.json, hand-copied font sizes (stale), safelist of every `m-*`/`p-*` class, `@tailwindcss/forms` plugin |
| `postcss.config.mjs` | `tailwindcss` and `tailwindcss/nesting` plugins |
| `functions.php` | Registers `/dist/css/tailwind.css`, which doesn't exist (dead) |
| `package.json` | `tailwindcss`, `@tailwindcss/forms` |

Note: the class `block` in `block-*.twig` is the theme's own section class; it
only matches Tailwind's `.block { display: block }` by accident.

## Steps

1. **Screenshots before.** Front page, a service page (e.g. Web-hosting, has a
   table), a single post, an archive, the 404 page, a page with a Gravity Form,
   the password-protected page, search open. Desktop 1280px and mobile 390px.
2. **Delete `views/page-clip.twig`.**
3. **Re-check content classes**:
   `wp db query "SELECT post_content FROM zpp_posts WHERE post_status IN ('publish','draft','private')"`
   and list the Tailwind classes still used. Run it against staging too
   (`jcore pull` / remote DB), since local may be out of date.
4. **Add `src/css/partials/utilities.css`** with plain CSS for exactly the
   classes still used in templates and content: `sr-only`, `hidden`,
   `container`, `flex`, `antialiased`, `tracking-tight`, the spacing classes
   used (`p-0`, `mt-4`, `mb-0`, `mb-10`, `mr-2`, `ml-auto`, …), `bg-white`
   (use `var(--wp--preset--color--white)`), `rounded-full`, `overflow-hidden`.
   Same values as Tailwind (spacing scale: 1 = 0.25rem).
   Alternatively change the templates to the theme's own classes and keep only
   what content needs.
5. **Replace the base reset** with a minimal one in `base.css`:
   `box-sizing: border-box` everywhere, `margin: 0` on body, headings,
   paragraphs, lists and figures, `img, svg, video { display: block;
   max-width: 100%; height: auto }`, buttons and inputs inheriting the font,
   no default `border` on `button`. Keep the list styles from `tailwind.css`'s
   base layer (`ul { list-style: disc }`, `ol { list-style: decimal }`).
6. **Form fields:** `@tailwindcss/forms` styles inputs, selects, checkboxes
   and radios. Move what the site needs into `forms.css` (Gravity Forms,
   search field, password field).
7. **`.btn` / `.btn-sm`:** rewrite the `@apply` rules as plain CSS (in
   `gutenberg.css` or a `buttons.css`), using the new button style (Albert
   Sans 600, no caps).
8. **Remove Tailwind:**
   - `src/css/partials/tailwind.css` and its `@import` in `theme.css`
   - `tailwind.config.js`
   - `postcss.config.mjs`: drop `tailwindcss`. Replace `tailwindcss/nesting`
     with `postcss-nesting`, or let `postcss-preset-env` do nesting
     (`"nesting-rules": true`).
   - `package.json`: remove `tailwindcss`, `@tailwindcss/forms`; `pnpm i`
   - `functions.php`: remove the dead `tailwind` style registration
   - `typography.css`: the explicit h1–h6 font sizes can then go (theme.json
     `styles.elements` is enough), but keeping them is harmless.
9. **Build** (`pnpm run build`) and **screenshots after**, compared with step 1.
   Also check the block editor (headings, lists, buttons, tables).

## Risks

- The base reset changes margins, list styles and form fields across the whole
  site; that's what the screenshot comparison is for.
- Content classes on staging/production may differ from local.
- `x-cloak` (Alpine) was only styled through a Tailwind arbitrary variant in
  `page-clip.twig`; if any template uses `x-cloak`, add
  `[x-cloak] { display: none !important; }`.
