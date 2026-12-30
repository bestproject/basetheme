# Workflow: create plugin / extension styles

Use this to adapt third-party plugin output (Contact Form 7, Yoast, and so on) to the theme.

Rules: `../rules/scss.md`.

## Steps
1. Create a file in `.dev/scss/extensions/_<plugin-name>.scss` and add `@import 'extensions/_<plugin-name>';` before
   `//< Extensions` in `../../.dev/scss/theme.scss`.
2. If the plugin's output also appears in editor content, add the import to `.dev/scss/editor-styles.scss` before
   `//< Extensions`
3. Map the plugin markup onto Bootstrap with `@extend` where you can (see
   `.dev/scss/extensions/_contact-form-7.scss`: `.wpcf7-not-valid-tip` extends `.invalid-feedback`, and so on).
4. If the plugin's markup needs changing (classes or attributes), use a filter that points at a class in
   `src/ThemeNamespace`. Do not edit the plugin.
5. Verify (`verify-changes.md`), including the plugin's states (errors, success, empty).
