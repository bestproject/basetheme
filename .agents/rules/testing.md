# Testing and verification rules

- Manually check the front page, a single post, an archive, the 404 page and search.
- Check these widths: mobile (375px), tablet (768px), desktop (1280px+) and 4K.
- Run with `WP_DEBUG` and `WP_DEBUG_LOG` enabled. There must be no new PHP notices or console errors.
- PHP changes: run `composer test:compatibility`.
- SCSS changes: run `npm run stylelint`.
- Asset changes: `npm run build` (or `npm run dev`) must finish without errors.
- Block changes: `npm run wp:build` must finish without errors, and the block must work in the editor and on the front
  end.
- There is no automated test suite (`npm test` is a placeholder). Report exactly what you verified and how.
- Full procedure: `../workflows/verify-changes.md`.
