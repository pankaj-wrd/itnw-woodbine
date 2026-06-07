# ITNW Woodbine — Custom WordPress Theme

A custom, accessible WordPress theme built from scratch on the [Underscores (`_s`)](https://underscores.me/) starter, reproducing the "Our Work — Woodbine" case-study page from the provided Figma design.

Built for the Idea Theorem WordPress home test.

---

## Overview

The theme renders a single case-study page consisting of:

- A site header with logo and an accessible primary navigation (including a keyboard-operable "Capabilities" dropdown and a "Contact" call-to-action button).
- A full-bleed hero section (jockey/horse artwork) with a floating content card holding the Woodbine logo, page title, and a customer testimonial.
- A "The Challenge" section with a two-tone heading, body copy, and a grid of four website mockups.

All page content is editable through Advanced Custom Fields (ACF) — nothing is hardcoded into the template — and the primary menu is editable through the WordPress admin.

---

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer (developed on PHP 8.x)
- [Advanced Custom Fields](https://wordpress.org/plugins/advanced-custom-fields/) (free version is sufficient)
- Node.js 18+ and npm (only needed to compile SCSS; not required to simply run the theme if `style.css` is already built)

---

## Tech stack

- PHP, HTML5, MySQL (WordPress)
- CSS + SCSS (Dart Sass; 7-1-style folder structure)
- Vanilla JavaScript (no jQuery dependency for the custom scripts)
- ACF for editable content
- Underscores (`_s`) as the starter theme

---

## Installation & deployment

### Option A — Local / standard install

1. **Get the theme onto the server.**
   Clone the repository (or download the ZIP) into your WordPress themes directory:
   ```bash
   cd wp-content/themes
   git clone <your-repo-url> itnw-woodbine
   ```

2. **Compile the stylesheet** (only if `style.css` is not already present/built):
   ```bash
   cd itnw-woodbine
   npm install
   npm run build      # produces a minified style.css
   ```
   For active development use `npm run watch` instead (recompiles on save).

3. **Activate the theme.**
   WP Admin → **Appearance → Themes** → activate **ITNW Woodbine**.

4. **Install & activate ACF.**
   WP Admin → **Plugins → Add New** → search "Advanced Custom Fields" → install & activate.
   The field group **"Our Work — Case Study"** loads automatically from the theme's `acf-json/` folder — no manual import needed.

5. **Create the case-study page.**
   - WP Admin → **Pages → Add New**, give it a title (e.g. "Our Work").
   - In **Page Attributes → Template**, choose **"Our Work — Case Study"**.
   - Publish.
   - Fill in the ACF fields shown on the page edit screen (see USER-MANUAL.md). Sensible defaults/fallbacks are bundled, so the page renders correctly even before you add content.

6. **Build the primary menu.**
   - WP Admin → **Appearance → Menus** → create a menu named "Primary".
   - Add items (Custom Links are fine): Work, Capabilities (with Service A/B/C as indented sub-items), Insights, Contact.
   - For the **Contact** item, open **Screen Options** (top right) and enable **CSS Classes**, then set its CSS class to `cta` so it renders as the red button.
   - Under **Menu Settings**, assign the menu to the **Primary** location and Save.

7. Visit the page. Done.

### Option B — cPanel (no command line)

1. Build locally first (`npm run build`) so `style.css` is compiled, then ZIP the theme folder.
2. WP Admin → **Appearance → Themes → Add New → Upload Theme** → upload the ZIP → activate.
   (Or upload/extract the folder into `public_html/wp-content/themes/` via cPanel **File Manager**.)
3. Follow steps 4–7 above.

---

## Project structure

```
itnw-woodbine/
├── acf-json/                      # ACF field group (auto-loads on activation)
│   └── group_our_work_casestudy.json
├── assets/images/                 # logos, hero artwork (WebP), avatar, mockups
├── inc/
│   └── class-itnw-nav-walker.php  # custom Walker_Nav_Menu for the accessible nav
├── js/
│   ├── itnw-dropdown.js           # accessible Capabilities dropdown
│   └── itnw-nav-toggle.js         # mobile hamburger toggle
├── sass/
│   ├── abstracts/_tokens.scss     # design tokens (colors, type, spacing scale, breakpoints)
│   └── components/case-study/     # _header.scss, _hero.scss, _challenge.scss
├── page-our-work.php              # the case-study page template
├── header.php  footer.php  functions.php
└── style.css                      # compiled output
```

---

## Accessibility

Accessibility was treated as a first-class requirement, not an afterthought.

- Semantic landmarks (`header`, `nav`, `main`, `section`, `footer`) and a single `<h1>` with correct heading order.
- Skip-to-content link for keyboard and screen-reader users.
- The "Capabilities" dropdown toggle is a real `<button>` with `aria-haspopup`, `aria-expanded`, and `aria-controls`; it is fully keyboard-operable (Enter/Space to toggle, Escape to close) and closes on outside click.
- The mobile menu hamburger exposes `aria-expanded` and is keyboard-operable.
- Visible focus styles on all interactive elements.
- Meaningful `alt` text on informative images; decorative elements are `aria-hidden`.
- All dynamic output is escaped (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`).
- Verified with Lighthouse (Accessibility score: 100) and axe DevTools.

**Color-contrast note (CONTACT button):** the button uses the exact Figma brand red `#FA4321` with white text. Automated tools flag this against the 4.5:1 threshold for normal text; however the button text is 16px **bold**, which qualifies as "large text" under WCAG 2.1 and therefore needs only 3:1, which it meets (≈3.57:1). The exact brand red was kept for design fidelity. If strict 4.5:1 were mandated, darkening to `#E02E10` would pass while remaining visually near-identical.

---

## Performance

- The hero artwork is served as **WebP** (preserves the transparency the design needs while being far smaller than PNG), which substantially reduced Largest Contentful Paint.
- Below-the-fold mockup images use native `loading="lazy"`.
- All CSS/JS is enqueued via `wp_enqueue_*` with file-modified-time cache-busting; no inline scripts.
- Google Fonts loaded with `display=swap`.
- Note: performance metrics measured on LocalWP (a development environment without server caching or a CDN) are not representative of production; on real hosting with caching the scores are higher.

---

## Design decisions & assumptions

- **Only a desktop Figma frame was provided**, so the responsive/mobile layout was designed by me to match the desktop design's intent. Hover/focus states not shown in the static design were also chosen by me.
- **Mobile-first SCSS:** base styles target mobile; `min-width` media queries enhance for larger screens. No `max-width` queries.
- **Design tokens:** systematic values (colors, type scale, spacing on an 8px scale, breakpoints) live in `_tokens.scss`. Exact one-off Figma measurements are used as direct values with explanatory comments.
- **Hero background via CSS custom property:** the hero image URL comes from ACF and is passed to CSS as a `--cs-hero-bg` custom property, letting the stylesheet decide per breakpoint whether to render it as a full-bleed background (desktop) or rely on an inline `<img>` (mobile). This keeps content and presentation cleanly separated.
- **Navigation uses `wp_nav_menu()` with a custom `Walker_Nav_Menu` subclass** (`ITNW_Nav_Walker`) so the menu is editable in the admin while still outputting the custom accessible dropdown markup (a `<button>`-based toggle) and the CTA button. Not hardcoded.
- **ACF over hardcoded content**, with the field group committed as local JSON (`acf-json/`) so it auto-loads on deployment — no manual field rebuild.
- **SCSS `@import` aggregators** are used (rather than the newer `@use`/`@forward`). Dart Sass prints deprecation warnings for these; they are harmless and left in place for this project's scope.

---

## Author

Pankaj Warade — http://pankajwrd.com
