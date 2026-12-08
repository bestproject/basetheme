# Workflow: create a block or block styles

Rules: `../rules/templating.md`, `../rules/scss.md`, `../rules/javascript.md`, `../rules/internationalization.md`.

Creating a custom block requires explicit user confirmation.

Decide which case applies, in this order of preference:
1. A **core block** with existing styles is enough, so no work is needed.
2. A **block style** (an `is-style-*` variant) on an existing block. See **A**.
3. A **pattern** built from core or theme built-in blocks. See `create-pattern.md`.
4. A **custom block**. Do this only when 1–3 cannot meet the requirement. See **B**.

---

## A. Block styles for an existing block (for example, `core/quote`)
1. Run the generator:
   ```bash
   composer make block-style <namespace/block> <ClassName>
   # example: composer make block-style core/quote Quote
   ```
   It creates:
   - `.dev/scss/components/block/_<block>.scss`, imported before `//< Blocks` in **both** `_theme.scss` and
     `editor-styles.scss`
   - `src/Basetheme/Block/Style/<ClassName>.php` (extends `BestProject\AutoRegister`)
   - a `use ... as <ClassName>Styles;` line before `//< Block styles use`, and
     `add_action('init', [<ClassName>Styles::class, 'register']);` before `//< Block styles registration` in
     `functions.php`
2. Fill in the generated `styles()` method. The generator leaves `name` and `label` empty. Use one
   `register_block_style()` call per variant, and make every label translatable (see
   `src/Basetheme/Block/Style/Spacer.php`).
3. Style each variant in the SCSS partial as `.wp-block-<block>.is-style-<name>` (see `../templates/scss/block.scss`).
4. Check the variant in both the editor and the front end.

> The generator builds its paths from the theme directory name. In the un-renamed `basetheme` it resolves to
> `src/Basetheme/...`. Run it in a derived theme, or check the generated paths.

## B. Custom block
Custom blocks live in `.dev/blocks/<block-name>/` and are built by `@wordpress/scripts` into `blocks/wp/`.
`BestProject\Block\BootstrapCollection` registers them through `blocks/wp/blocks-manifest.php`.

1. Copy the structure from an existing block (for example, `.dev/blocks/row/`) or follow `../templates/blocks/README.md`:
   `block.json`, `index.js`, `edit.js`, `save.js`, `style.scss`, `editor.scss`.
2. In `block.json`:
   - `apiVersion: 3`, a unique `name` (`<namespace>/<block-name>`), `category: "theme"`, and `textdomain` set.
   - Declare attributes with types and defaults. Set `supports` deliberately (`html: false` is the default in this
     project).
3. Use `@wordpress/block-editor` (`useBlockProps`, `useInnerBlocksProps`, `InspectorControls`) and
   `@wordpress/components`. Wrap every UI string with `__()` from `@wordpress/i18n`.
4. Output Bootstrap classes in `save.js` where they apply (as the `row` / `column` / `container` blocks do).
5. Build it:
   ```bash
   npm run wp:build      # or: npm run wp:start (watch)
   ```
6. Set up JS translations for the editor script handle (`<namespace>-<block-name>-editor-script`) with
   `wp_set_script_translations()`. Put this call in a `src/Basetheme` class hooked on `init` after block registration.
   Do not edit `src/BestProject/Block/BootstrapCollection.php`.
7. Regenerate translations (`add-translation.md`).
8. Verify (`verify-changes.md`). Check that the block inserts, saves, reloads without a "block validation" error, and
   renders on the front end.
