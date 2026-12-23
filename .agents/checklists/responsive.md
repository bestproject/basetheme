# Responsive checklist

Check each width.

| Width | Breakpoint | Checked |
|---|---|---|
| 375px (mobile) | `xs` | [ ] |
| 768px (tablet portrait) | `md` | [ ] |
| 1024px (tablet landscape) | `lg` | [ ] |
| 1280px (notebook) | `xl` | [ ] |
| 3840px+ (desktop) | `xxl` | [ ] |

## For each width
- [ ] No horizontal scrolling or overflow (watch out for `make-wide()` / `100vw` elements).
- [ ] The layout matches the design. Grid columns stack and wrap as intended.
- [ ] Navigation works and is accessible.
- [ ] Typography is readable, with sensible line lengths (especially at 4K) and no clipped headings.
- [ ] Images keep their aspect ratio, with no blurry upscaling or oversized downloads (check `srcset` / sizes).
- [ ] Touch targets are at least 44×44px on mobile and tablet.
- [ ] Sticky or fixed elements do not cover content.

## Pages
- [ ] Front page
- [ ] Single post
- [ ] Archive
- [ ] 404
- [ ] Search results
- [ ] Any page the change targets
- [ ] The block editor view, if blocks or editor styles changed
