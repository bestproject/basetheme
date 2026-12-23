# Testing and verification rules

- Manually check the front page, a single post, an archive, the 404 page and search.
- Check the widths declared in `../checklists/responsive.md`
- Run with `WP_DEBUG` and `WP_DEBUG_LOG` enabled. There must be no new PHP notices or console errors.
- PHP changes: run `composer test:compatibility`.
- SCSS changes: run `npm run stylelint`.
- Asset changes: `npm run dev` must finish without errors.
- There is no automated test suite (`npm test` is a placeholder). Report exactly what you verified and how.
- Full procedure: `../workflows/verify-changes.md`.
