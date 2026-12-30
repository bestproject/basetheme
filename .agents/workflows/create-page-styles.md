# Workflow: create page-specific styles

Rules: `../rules/scss.md`.

Create the file by hand.

## Steps
1. Check whether the styles really are page-specific. If they belong to a reusable component, pattern or block, use
   `create-component.md` or `create-block.md` instead.
2. Create `.dev/scss/pages/_<page-name>.scss`.
3. Register it in `../../.dev/scss/theme.scss` between `//> Pages` and `//< Pages`:
   ```scss
   @import "pages/_<page-name>";
   ```
4. Scope every rule under a body class so that nothing leaks to other pages. The available classes come from
   `header.php` (`front-page` or `subpage`) and the WordPress `body_class()` output (`home`, `page-id-*`,
   `page-template-*`, `single-*`, `archive`, `search`, `error404`, and so on).
   ```scss
   body.page-template-contact {
       // ...
   }
   ```
5. Use variables and mixins. Do not hardcode values.
6. Verify (`verify-changes.md`) on the target page, and on at least one other page to confirm that nothing leaks.
