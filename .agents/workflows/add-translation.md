# Workflow: add or update translations

Rules: `../rules/internationalization.md`. Reference: `../reference/translations.md`.

## Steps
1. **Wrap the strings** in PHP (`__()`, `esc_html__()`, `_n()`, `_x()`, and so on) or in JS (`__()` from
   `@wordpress/i18n`), with the correct text domain:
   - Theme strings use the `Text Domain` from `style.css` (`basetheme`).
   - BestProject framework or shared strings, and custom blocks, use `bestproject`.
2. **Use placeholders** for dynamic parts (`sprintf( __('%s results', 'basetheme'), $count )`), and add a
   `/* translators: */` comment where it helps.
3. **Regenerate the POT:**
   ```bash
   wp i18n make-pot . languages/<text-domain>.pot
   # framework / blocks (merges, JS only, excludes .dev):
   npm run wp:translate
   ```
4. **Translate** to `pl_PL`, either in Loco Translate (`loco.xml` defines both domains) or by editing
   `languages/<domain>-pl_PL.po` and compiling `.mo` / `.l10n.php`.
5. **JS translations** (blocks): generate the JSON files:
   ```bash
   npm run wp:translate:json
   ```
   The editor script handle must have `wp_set_script_translations()` set (see `create-block.md`).
6. **Verify** by switching the site language to Polish and to English (UK). Every new string must show up translated.
