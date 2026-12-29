---
name: datum-design-system
description: Apply Datum's approved Figma design to user-facing Vue pages, components, layouts, tokens, themes, and visual verification.
---

# Datum design system

## Approved references

- [Design system](https://www.figma.com/design/LwfWItHSgeUO8p0BGbbfk3/UI-UX-Design?node-id=65-2)
- [Screens and flows](https://www.figma.com/design/LwfWItHSgeUO8p0BGbbfk3/UI-UX-Design?node-id=0-1)

Reuse verified specifications in the codebase. Query Figma MCP when new or missing details need verification. Never modify Figma without explicit approval.

## Foundations

- Design for desktop productivity and useful information density. Build mobile-first with Tailwind and adapt complex layouts for smaller screens.
- Preserve approved visual hierarchy, components, semantic colors and Light/Dark roles. Use the existing tokens in `resources/css/app.css` for colors and project-specific layout values. Do not introduce decorative elements, unapproved colors or visual changes.
- Use Geist weights 400, 500 and 600 with the approved font sizes, line heights and letter spacing. Scale large headings for narrow screens and keep body text readable.
- Use native Tailwind spacing, layout, responsive and radius utilities. Follow established Figma dimensions, including the 300px workspace sidebar and 1440px workspace and 920px content maxima where applicable. Use existing shared layouts for container widths and page padding.
- Reuse shadcn-vue primitives and their semantic borders, shadows, colors, hover, focus, disabled, validation and loading states. Avoid duplicate styles, unnecessary overrides, custom breakpoints and arbitrary values when an existing utility or component fits.
- Shared Button sizes are small 32px, default 36px, and large 40px. Small uses 13px text, 14px icons and 12px horizontal padding. Default and large use 14px text and 16px icons, with 16px and 20px padding respectively. Use medium weight and 6px corners. Icon-only variants are square. Keep touch targets at least 44px on coarse pointers.
- Inputs and default selects use the existing 44px control height. Preserve their labels, error messages, focus and disabled states. Stack form fields when horizontal space is insufficient.

## Responsive behavior

- Adapt navigation and columns to available space. Stack or reflow content rather than shrinking desktop layouts. Contain wide tables in horizontally scrollable regions when they cannot reflow.
- Keep dialogs and sheets within the viewport and allow their content to scroll. Allow pages to grow and scroll naturally. Prevent unintended horizontal overflow, clipping, overlap and unreadably small text.
- Keep controls keyboard-accessible, visibly focused and operable by touch. Use existing shared components instead of duplicating markup or styles.

## Definition of done

For every new or modified frontend page, verify the approved design, existing reusable components, keyboard and touch interaction, and Light/Dark modes. Check for overflow, clipping and overlap at widths of 320px, 375px, 768px, 1024px and 1440px, including short viewport heights where relevant. Visually compare implemented screens with Figma at the reference viewport. Report any unverified details or existing out-of-scope mismatches.
