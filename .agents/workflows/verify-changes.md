# Workflow: verify changes

Run this before you report any task as done. Rules: `../rules/testing.md`.

## 1. Static checks (run the ones that apply)
```bash
composer test:compatibility   # PHP changes
npm run stylelint             # SCSS changes
npm run dev                   # any asset change, build must succeed
npm run wp:build              # custom block changes
```

## 2. Runtime checks
- Enable `WP_DEBUG` and `WP_DEBUG_LOG`. There must be no new PHP notices, warnings or deprecations in
  `wp-content/debug.log`.
- The browser console must show no new errors or warnings.
- Check these pages: **front page, single post, archive, 404, search**, plus any page the change targets.
- Check these widths: **375px, 768px, 1280px+ and 4K** (`checklists/responsive.md`).
- For block or editor changes, check the block editor too: no validation errors, and the styles match the front end.
- For translatable strings, switch to `pl_PL` and confirm the strings are translated.

## 3. Checklists
Go through the ones that apply:
- `../checklists/implementation.md` (always)
- `../checklists/security.md` (PHP, forms, data handling)
- `../checklists/accessibility.md` (markup or interaction changes, if required in `AGENTS.md`)
- `../checklists/responsive.md` (visual changes)
- `../checklists/pull-request.md` (before you hand off)

## 4. Report
Summarize:
- what changed and why
- the files you touched
- how you verified it (commands run, with results, and the pages and breakpoints you checked)
- any assumptions you made, and anything you could not verify
