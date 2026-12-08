# Workflow: create a component

A component is a reusable UI piece, such as a card, header element or hero, styled in `.dev/scss/components/` and
optionally rendered by a template part.

Rules: `../rules/scss.md`, `../rules/templating.md`, `../rules/accessibility.md` (if required in `AGENTS.md`).

## Steps
1. **Check for an existing solution.** Look for something you can reuse in `.dev/scss/components/`, the Bootstrap
   components and `template-parts/`.
2. **Generate the stylesheet:**
   ```bash
   composer make component-style <component-name>
   ```
   This creates `.dev/scss/components/_<component-name>.scss` and adds `@import 'components/<component-name>';` before
   `//< Components` in `.dev/scss/_theme.scss`.
3. **Write the styles.** Start from `../templates/scss/component.scss`. Use variables, mixins, `to-rem()` and the
   Bootstrap breakpoint mixins. Do not hardcode colors, spacing or breakpoints.
4. **Add markup if needed.**
   - For a reusable PHP layout fragment, create `template-parts/<component-name>.php` and render it with
     `get_template_part('template-parts/<component-name>', null, $args)`.
   - Compute the data in a `src/Basetheme` class, not in the template.
   - Escape all output, and make every string translatable.
   - For a reusable set of blocks, use a pattern instead (`create-pattern.md`).
5. **Add JS if needed.** Follow `modify-javascript.md`.
6. **Verify** with `verify-changes.md`.
