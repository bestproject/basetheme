# Accessibility rules
Following rules are applicable if user explicitly requires accessibility in `AGENTS.md`. 

- Use semantic HTML (`header`, `nav`, `main`, `footer`, `button` for actions, `a` for navigation, and a correct heading
  order).
- Keep focus states visible. Never remove `outline` without providing an equivalent visible focus style.
- Give every image meaningful `alt` text, or `alt=""` if it is purely decorative.
- Keep interactive components keyboard accessible (Tab/Shift+Tab, Enter/Space, Esc closes overlays, and focus is
  managed for offcanvas and modals).
- Icon-only controls need an accessible name: `aria-label` or `.visually-hidden` text, with the icon marked
  `aria-hidden="true"` (see `template-parts/navbar.php`).
- Use correct ARIA state attributes (`aria-expanded`, `aria-controls`, `aria-current`) on toggles and navigation.
- Make sure color contrast meets WCAG 2.1 AA, including the dark/light variants.
- Respect `prefers-reduced-motion` for animations.
