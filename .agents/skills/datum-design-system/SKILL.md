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
- Default buttons, icon buttons, inputs and default selects are 44px high. Use default Button sizing for the landing hero, login, dialogs, project pages and account settings. Reserve `sm` (36px) and `icon-sm` (36px square) for landing header controls. Default buttons use 14px text, 16px icons, medium weight and 6px corners. Keep coarse-pointer touch targets at least 44px through the shared hit area.
- Use shared component sizes rather than local height, padding or focus overrides. Inputs, selects and buttons use `focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-1 focus-visible:ring-offset-background`. Semantic ring and background tokens adapt to Light/Dark modes. Preserve validation and disabled states. Stack form fields when space is insufficient.
- Dropdown items and menu triggers use subtle neutral hover and keyboard highlight surfaces. The existing `surface-neutral` token is lighter than surrounding surfaces in dark mode. Use the primary orange tint for selected items, and restrained red styling for destructive actions. Preserve visible keyboard focus.

## Responsive behavior

- Adapt navigation and columns to available space. Stack or reflow content rather than shrinking desktop layouts. Contain wide tables in horizontally scrollable regions when they cannot reflow.
- Keep dialogs and sheets within the viewport and allow their content to scroll. Allow pages to grow and scroll naturally. Prevent unintended horizontal overflow, clipping, overlap and unreadably small text.
- Keep controls keyboard-accessible, visibly focused and operable by touch. Use existing shared components instead of duplicating markup or styles.

## Definition of done

For every new or modified frontend page, verify the approved design, existing reusable components, keyboard and touch interaction, and Light/Dark modes. Check for overflow, clipping and overlap at widths of 320px, 375px, 768px, 1024px and 1440px, including short viewport heights where relevant. Visually compare implemented screens with Figma at the reference viewport. Report any unverified details or existing out-of-scope mismatches.
