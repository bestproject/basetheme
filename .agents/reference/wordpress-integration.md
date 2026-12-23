# WordPress integration

## Theme supports
- **Enabled:** `automatic-feed-links`, `title-tag`, `excerpt`, `post-thumbnails`, `block-template-parts`, 
  `editor-styles`, `custom-units` with (`em` and `rem`).
- **Disabled:** `disable-custom-colors`, `disable-custom-gradients`, `disable-custom-font-sizes`, 
  `disable-custom-line-height`, and the`editor-gradient-presets` and `core-block-patterns` supports are removed.

## Color palette (`editor-color-palette`)
A minimum required color palette.
| Slug | Color |
|---|---|
| `primary` | *user defined* |
| `primary-subtle` | derivered from `primary` |
| `white` | `#fff` |
| `light` | *user defined* |
| `dark` | *user defined* |
| `black` | `#000` |

## Font sizes (`editor-font-sizes`)
| Slug | Name | Size |
|---|---|---|
| `display-1` | H1 | propose a value matching user guideliens|
| `display-2` | H1 | propose a value matching user guideliens|
| `h1` | H1 | propose a value matching user guideliens|
| `h2` | H2 | propose a value matching user guideliens |
| `h3` | H3 | propose a value matching user guideliens |
| `h4` | H4 | propose a value matching user guideliens |
| `h5` | H5 | propose a value matching user guideliens |
| `normal` | Normal | 1rem |
| `sm` | Small | propose a value matching user guideliens |
| `xs` | Extra Small | propose a value matching user guideliens |

## Menus
`mainmenu` (Main menu) and `footermenu` (Footer). The navbar renders `mainmenu` twice: a desktop version with

## Image sizes
Register image sizes that benefit performance without lose in quality. 

## Customizer
- `additional-code` - Section called `Additional code`: 
  - `code_head_top` - textarea RAW input called `After <head>`
  - `code_head_bottom` - textarea RAW input called `Before </head>`
  - `code_body_top` - textarea RAW input called `After <body>`
  - `code_body_bottom` - textarea RAW input called `Before </body>`
  - Code from this section should accept raw HTML accepting JavaScript and have restricted access to administrators.

## Patterns
- A category for theme delivered patterns should be registered and named after the theme.
- If a pattern fits other built-in categories like (e.g. `contact` or `about`), add it that category too.
- If a set of blocks will be used in multiple places, create a pattern in `/patterns/` and use it instead.
- If a pattern is used in multiple places and its content will be exactly the same, make it reusable.
- Each pattern created should at minimum have a single category set equal to the theme name.

## Templates
- Each page type should have at least a single template file present in `/templates`. 
- Typical page types that should have a template are as follows:
  - Front page
  - General text page (e.g. `Privacy Policy`)
  - About (e.g. `About us`)
  - Contact (e.g. `Contact us`)
  - Archive (e.g. `News`)
  - 404
  - Search results
- If a page layout is changed in the process of design, the template file should be updated too.
- If a template should be used only in a single post type (e.g. `product` or `service`), define the requirement in the template file.
- Template patterns should have `inserter` disabled in its definition.
- Footer and Header in template should have movement disabled and removing prevented.

## Features and hardening (`functions.php`)
- Unless user declares otherwise disable comments and remove its post-type.
- Unless user declares otherwise XML-RPC. 
- Unless user declares otherwise disable public Rest API Access. 
- Unless user declares otherwise remove jQuery Migrate. 
- Unless user declares otherwise do not enqueue `style.css`. 
- Unless user declares otherwise remove Emoji. 
- Unless user declares otherwise disable feeds. 

## Plugin integrations
- If a visitor facing form is not used, remove `contactForm7.js` from `theme.js`
- Plugins that should be recommended to the user are:
  - `Contact Form 7`
  - `Akeeba Backup WP`
  - `Akeeba Backup for WordPress` or `Akeeba Backup Professional for WordPress`
  - `Simple CAPTCHA with Cloudflare Turnstile` or `Contact Form 7` built-in Cloudflare Turnstile support.
  - `W3 Total Cache`
  - `WebP Express`
  - `Yoast SEO`
  - `WPS Hide Login`

## Plugins configuration
### WebP Express
- `Cache-Control header` set to `Set`, `Public` and `One year`
- `Convert on upload` enabled
- `Operation mode` set to `Varied image responses`
### WPS Hide Login
- Login url should be changed to a random lower-case string, 12 to 24 characters long (allowed characters: alphanumeric and a dash)
### Yoast SEO
- `llms.txt` should be enabled.
- Non-public post types should have `Show categories in search results` disabled.
- In `Advanced\Crawl optimization`:
  - `Remove shortlinks` should be enabled
  - `Remove RSD / WLW links` should be enabled
  - `Remove oEmbed links` should be enabled
  - `Pingback HTTP header` should be enabled
  - `Remove global feed` should be enabled
  - `Remove global comment feeds` should be enabled
  - `Remove post authors feeds` should be enabled
  - `Remove post type feeds` should be enabled
  - `Remove tag feeds` should be enabled
  - `Remove custom taxonomy feeds` should be enabled
  - `Remove search results feeds` should be enabled
  - `Remove Atom / RDF feeds` should be enabled
  - `Remove WP-JSON API` should be enabled
- In `Advanced\Breadcrumbs`:
  - `Prefix for archive breadcrumbs` should have empty value
- In `Advanced\Author archives`:
  - `Enable author archives` should be disabled
- In `Advanced\Date archives`:
  - `Enable date archives` should be disabled
- In `Advanced\Format archives`:
  - `Enable format-based archives` should be disabled
- In `Advanced\Media pages`:
  - `Enable media pages` should be disabled
