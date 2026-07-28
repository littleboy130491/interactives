# Interactive Storytelling

## Goal

Build an interactive storytelling experience that is easy for users to understand and follow.

## Stack

- The project is a **Laravel** application (Blade views, Vite, Tailwind via `resources/css/app.css`).

## Creating New Pages

- When creating a new page, follow `skills/INTERACTIVE_STORYTELLING.md`.
- Put the page's HTML as a Blade file inside `resources/views/pages/`.
- The page must use the layout component `resources/views/components/layouts/app.blade.php` (e.g. `<x-layouts.app>`).
- Put any new CSS or JS **inline inside that single page file** (`<style>` / `<script>` in the Blade file) — do not add separate CSS/JS files.

## Web Pages & Styling

- When generating or editing any web page, follow `DESIGN_SYSTEM.md` and `resources/css/essentials.css`.
- Use the CSS custom properties (tokens) from `DESIGN_SYSTEM.md` / `resources/css/essentials.css` for all colors, typography, spacing, radii, shadows, and motion — never hardcode raw values.
- Respect `prefers-reduced-motion` for all animations.
- If a needed value has no token, add it to `DESIGN_SYSTEM.md` first, then use it.

## Visual Assets

When looking for visual assets, try these sources in order:

1. **Envato Elements MCP** — `https://mcp.envato.com/mcp`. Connect it first if not yet connected.
2. **Magnific MCP** — `https://mcp.magnific.com`. Use only if Envato has nothing suitable. Connect it first if not yet connected.
3. **AI generation** — use the `imagen` skill only if neither MCP source has a good match.

## Quality Check

After picking or generating each visual, view it yourself to confirm the quality is good and it fits the story before using it.
