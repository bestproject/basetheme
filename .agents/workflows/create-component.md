# Workflow: create a component

A component is a reusable UI piece, such as a card, header element or hero, styled in `.dev/scss/components/` and
optionally rendered by a template part.

Rules: `../rules/scss.md`, `../rules/templating.md`, `../rules/accessibility.md` (if required in `AGENTS.md`).

## Steps
1. **Check for an existing solution.** Look for something you can reuse in `.dev/scss/components/`.
2. **Generate the stylesheet:**
   Create `.dev/scss/components/_<component-name>.scss` and adds `@import 'components/<component-name>';` before
   `//< Components` in `../../.dev/scss/theme.scss`.
3. **Write the styles.** Start from `../templates/scss/component.scss`. Use variables, mixins, Do not hardcode colors, 
   spacing or breakpoints.
4. **Add JS if needed.** Follow `modify-javascript.md`.
5. **Verify** with `verify-changes.md`.
