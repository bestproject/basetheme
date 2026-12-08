# JavaScript architecture

## Module format
- ES modules everywhere (`"type": "module"`), built by Webpack Encore with Babel.
- Bundles are enqueued as **WordPress script modules** (`wp_enqueue_script_module`). WordPress provides jQuery
  (`window.jQuery`, enqueued as a classic script before the modules).

## Entry points
| File | Content |
|---|---|
| `.dev/js/theme.js` | Popper, Bootstrap, `classOnScroll`, `scrollToSection`, `contactForm7`, Swiper. On DOM ready it adds `body.loaded`, initializes tooltips (`[data-bs-toggle="tooltip"]`) and sets up anchor scrolling (`$(window).scrollToSection(400, 16)`) |
| `.dev/js/lightbox.js` | Magnific Popup for `.wp-block-gallery` links, `a[data-gallery]`, single image links and YouTube links |
| `.dev/js/swiper.js` | Swiper import |
| `.dev/js/backtotop.js` | Imports the `backToTopButton` module |
| `.dev/js/dev.js` | Development-only helpers (not present yet; `dev.scss` is the only dev-only asset today) |

## Modules (`.dev/js/modules/`)
| Module | API |
|---|---|
| `classOnScroll.js` | `$(el).classOnScroll(distance = 0, scrolledClass = 'scrolled')`: toggles a class once the page is scrolled past `distance` (passive listener) |
| `scrollToSection.js` | `$(window).scrollToSection(speed, defaultOffset, navigationOffsetElement)`: smooth-scrolls `a[href*="#"]` links, allows for the admin bar and a sticky nav, and closes the offcanvas menu |
| `backToTopButton.js` | `$.fn.backToTopButton(options)`: appends an accessible back-to-top button |
| `contactForm7.js` | Pushes Contact Form 7 events (`wpcf7mailsent`, `wpcf7mailfailed`, `wpcf7spam`, ...) to `window.dataLayer` (GTM) |

Modules are written as jQuery plugins (`$.fn.name = function (...) {}`) that import `$` from `'jquery'`. Follow the
same style for new modules, or write plain ES module exports for code that does not depend on jQuery.

## Custom blocks (`.dev/blocks/`)
- React/JSX with `@wordpress/blocks`, `@wordpress/block-editor`, `@wordpress/components`, `@wordpress/i18n`,
  `@wordpress/icons` and `clsx`.
- Each block has `block.json` (metadata, attributes, `editorScript: file:./index.js`), `index.js`
  (`registerBlockType`), `edit.js`, `save.js`, `style.scss` (front end and editor) and `editor.scss` (editor only).
- Existing blocks: `bootstrap/container`, `bootstrap/row`, `bootstrap/column`. Their responsive attributes
  (`xs_*`, `md_*`, `xl_*`) map to Bootstrap utility classes in `save.js`.
- Built with `npm run wp:build` into `blocks/wp/`.

## Passing data from PHP
Use `wp_localize_script()` / `wp_add_inline_script()` from an action class, or data attributes on the markup.
Never use an inline `<script>` in templates. (The commented-out `wp_footer::stickyMenu()` is legacy code, not a
pattern to copy.)
