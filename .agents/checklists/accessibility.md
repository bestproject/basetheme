# Accessibility checklist
Follow the optional rules below when accessibility is explicitly required in the `AGENTS.md`.

## Structure
- [ ] Semantic elements are used (`header`, `nav`, `main`, `footer`, `section`, `button`, `a`).
- [ ] The heading order is logical (one `h1` per page, no skipped levels).
- [ ] Landmarks and navigation regions have labels where there is more than one (`aria-label`) (optional).

## Keyboard
- [ ] Every interactive element can be reached with Tab and operated with Enter/Space. (optional)
- [ ] Esc closes offcanvas menus, modals and lightboxes. Focus is trapped inside them while open and returned on close.
- [ ] The focus order follows the visual order. No positive `tabindex`. (optional)
- [ ] Focus states are visible (no `outline: none` without a replacement). (optional)

## Content
- [ ] Images have meaningful `alt` text, or `alt=""` when decorative.
- [ ] Icon-only buttons and links have an accessible name (`aria-label` or `.visually-hidden` text). Icons have
      `aria-hidden="true"`.
- [ ] Link text makes sense out of context (no bare "click here"). (optional)
- [ ] Form fields have associated `<label>`s, and errors are announced (Contact Form 7 output is styled, not hidden).

## State and ARIA
- [ ] Toggles expose `aria-expanded` and `aria-controls`. The current menu item has `aria-current`.
- [ ] ARIA is not used where a native element would do.

## Visual
- [ ] Text contrast is at least 4.5:1 (3:1 for large text and UI components), in both light and dark mode. (optional)
- [ ] Content still works at 200% zoom and at a 320px width without horizontal scrolling.
- [ ] Animations respect `prefers-reduced-motion`. (optional)
- [ ] Information is not conveyed by color alone. (optional)
