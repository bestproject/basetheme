# Responsive checklist

Check each width. In development, the `dev.scss` badge (bottom right, logged-in users) shows the active Bootstrap
breakpoint.

| Width | Breakpoint | Checked |
|---|---|---|
| 375px (mobile) | `xs` | [ ] |
| 768px (tablet) | `md` | [ ] |
| 1280px+ (desktop) | `xl` / `xxl` | [ ] |
| 4K (3840px) | `xxl` | [ ] |

## For each width
- [ ] No horizontal scrolling or overflow (watch out for `make-wide()` / `100vw` elements).
- [ ] The layout matches the design. Grid columns stack and wrap as intended.
- [ ] Navigation works: desktop menu at `xl+`, offcanvas menu below `xl`.
- [ ] Typography is readable, with sensible line lengths (especially at 4K) and no clipped headings.
- [ ] Images keep their aspect ratio, with no blurry upscaling or oversized downloads (check `srcset` / sizes).
- [ ] Touch targets are at least 44×44px on mobile and tablet.
- [ ] Spacing uses `$spacers` / responsive utilities, with no cramped or excessive gaps.
- [ ] Sticky or fixed elements (navbar, back-to-top button, admin bar offset) do not cover content.

## Pages
- [ ] Front page
- [ ] Single post
- [ ] Archive
- [ ] 404
- [ ] Search results
- [ ] Any page the change targets
- [ ] The block editor view, if blocks or editor styles changed
