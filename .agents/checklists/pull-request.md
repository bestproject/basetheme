# Pull request checklist

## Before you open it
- [ ] `checklists/implementation.md` is complete.
- [ ] `checklists/security.md` is complete (if PHP, forms or data handling changed).
- [ ] `checklists/accessibility.md` is complete (if markup or interaction changed, if required in `AGENTS.md`).
- [ ] `checklists/responsive.md` is complete (if anything visual changed).

## Build and quality
- [ ] `composer test:compatibility` passes (PHP changes).
- [ ] `npm run stylelint` passes (SCSS changes).
- [ ] `npm run build` succeeds.
- [ ] `npm run wp:build` succeeds (block changes).
- [ ] With `WP_DEBUG` + `WP_DEBUG_LOG`, there are no new notices, warnings or console errors.

## Diff hygiene
- [ ] Only files related to the task changed. No unrelated reformatting.
- [ ] No build output (`assets/`), `vendor/`, `node_modules/` or IDE files are included.
- [ ] No secrets, `.env` files, credentials or debug leftovers.
- [ ] Translations are updated (`languages/*.pot`, plus `.po` / `.mo` / `.json` when translated).
- [ ] The `.agents/reference/` docs are updated if hooks, entry points, palette colors, font sizes or structure changed.

## Description
- [ ] What changed and why
- [ ] The files and areas touched
- [ ] How it was verified (commands, pages, breakpoints, languages)
- [ ] Screenshots for visual changes (mobile and desktop)
- [ ] Assumptions, follow-ups and known limitations
