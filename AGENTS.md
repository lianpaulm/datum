# Datum

Apply the global engineering guidelines. Datum is a private personal software engineering workspace built with Laravel 13, Inertia, Vue 3, TypeScript, Tailwind CSS, shadcn-vue, MySQL, and Pest.

## Project conventions

- Inspect the relevant code and instructions before editing. Favor correct, readable, maintainable changes that follow existing conventions. Reuse working code and components. Keep changes focused and avoid unnecessary dependencies, abstractions, documentation, and refactors.
- Follow native Laravel conventions and preserve Fortify authentication, validation, and authorization. Use Pest for behavioral verification.
- Use Vue Composition API with `<script setup lang="ts">`, explicit TypeScript types, and Inertia links, forms, and page props. Laravel routes are the source of truth. Define them in the routes directory and use straightforward URLs in Vue. Avoid generated route helpers unless explicitly requested. Prefer compact, readable templates, keeping opening tags and attributes on one line when practical and avoiding unnecessary line breaks in simple elements.
- Apply `datum-design-system` to all user-facing UI work. Design for desktop productivity with mobile-first Tailwind layouts. Follow its responsive, accessibility, theme, and verification standards, reusing existing primitives and semantic tokens.
- Run focused checks for the changes. Keep reports brief and cover relevant changes, reasons, verification, and remaining issues.

## Control sizing and focus

- Use shared Button, Input and Select primitives. Defaults are 44px, including icon buttons. Reserve 36px `sm` and `icon-sm` buttons for the landing header.
- Use default sizing for hero actions, login, dialogs, project pages and account settings. Avoid page-specific control height, padding and focus overrides.
- Use the shared focus-visible ring convention with semantic tokens in both themes. Preserve keyboard focus, validation states and coarse-pointer touch targets.

## Dropdown interaction

- Use the shared neutral surface for menu and select hover or keyboard highlight in both themes. Use the subtle primary tint only for selected items.
- Keep dropdown triggers neutral on hover and preserve visible keyboard focus. Use restrained red text and background for destructive menu actions.

## Skill policy

Select only the skills relevant to the task from this list.

- `karpathy-guidelines` for simple, maintainable code.
- `datum-design-system` for all user-facing UI work.
- `figma:figma-design-to-code` to implement approved designs.
- `figma:figma-use` to inspect Figma variables, components, and layouts.
- `figma:figma-code-workflows` for applicable Figma implementation workflows.
- `playwright` for browser testing and visual verification.
- `security-best-practices` for targeted security reviews.

Use existing Laravel Boost guidance for Laravel, Fortify, and Tailwind when available. Use generic design skills such as `ui-ux-pro-max` or `impeccable` only when explicitly requested.
