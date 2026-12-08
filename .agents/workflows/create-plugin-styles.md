# Workflow: create plugin / extension styles

Use this to adapt third-party plugin output (Contact Form 7, Yoast, and so on) to the theme.

Rules: `../rules/scss.md`.

## Steps
1. Run the generator:
   ```bash
   composer make plugin-style <plugin-name>
   # alias: composer make extension-style <plugin-name>
   ```
   It creates `.dev/scss/extensions/_<plugin-name>.scss` and adds `@import 'extensions/<plugin-name>';` before
   `//< Plugins` in `.dev/scss/_theme.scss`.
2. If the plugin's output also appears in editor content, add the import to `.dev/scss/editor-styles.scss` by hand.
3. Map the plugin markup onto Bootstrap with `@extend` where you can (see
   `.dev/scss/extensions/_contact-form-7.scss`: `.wpcf7-not-valid-tip` extends `.invalid-feedback`, and so on).
4. If the plugin's markup needs changing (classes or attributes), use a filter that points at a class in
   `src/BaseTheme` (see the pattern in `BestProject\Plugin\ContactForm7`). Do not edit the plugin.
5. Verify (`verify-changes.md`), including the plugin's states (errors, success, empty).
