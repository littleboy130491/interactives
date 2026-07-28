# Design System

Single source of truth for all styling in this project. Every web page must use
these tokens — never hardcode raw colors, font sizes, spacing, or durations.

The tokens below are CSS custom properties. Put them in a shared stylesheet
(e.g. `styles/tokens.css`) and reference them everywhere via `var(--token-name)`.
Default values define an immersive dark theme suited to storytelling; tune the
values here, not in individual pages.

## Color

```css
:root {
  /* Surfaces */
  --color-bg:             #0f1115; /* page background */
  --color-surface:        #171a21; /* cards, panels */
  --color-surface-raised: #1f232d; /* modals, popovers */
  --color-border:         #2a2f3a;

  /* Text */
  --color-text:        #f2f0ea;
  --color-text-muted:  #a3a8b3;
  --color-text-subtle: #6b7280;

  /* Brand / accent */
  --color-accent:       #e8b45a;
  --color-accent-hover: #f0c375;
  --color-on-accent:    #1a1408; /* text on accent backgrounds */

  /* Semantic */
  --color-success: #4caf7d;
  --color-error:   #e05d5d;
  --color-info:    #5a9de8;
}
```

## Typography

Load both fonts (e.g. Google Fonts) before the stylesheet:
`Manrope` (400, 500, 700) and `Plus Jakarta Sans` (400, 500, 700).

```css
:root {
  --font-display: 'Manrope', system-ui, sans-serif; /* headings */
  --font-body: 'Plus Jakarta Sans', system-ui, sans-serif;

  /* Type scale (1.25 ratio) */
  --text-xs:   0.75rem;  /* 12px — captions, labels */
  --text-sm:   0.875rem; /* 14px — secondary text */
  --text-base: 1rem;     /* 16px — body */
  --text-lg:   1.25rem;  /* 20px — lead paragraph */
  --text-xl:   1.5rem;   /* 24px — section heading */
  --text-2xl:  2rem;     /* 32px — page heading */
  --text-3xl:  2.5rem;   /* 40px — chapter title */
  --text-4xl:  3rem;     /* 48px — hero title */

  --font-normal: 400;
  --font-medium: 500;
  --font-bold:   700;

  --leading-tight: 1.25; /* headings */
  --leading-body:  1.6;  /* paragraphs */
}
```

## Spacing

4px base scale. Use for margin, padding, and gaps.

```css
:root {
  --space-1:  0.25rem; /* 4px */
  --space-2:  0.5rem;  /* 8px */
  --space-3:  0.75rem; /* 12px */
  --space-4:  1rem;    /* 16px */
  --space-6:  1.5rem;  /* 24px */
  --space-8:  2rem;    /* 32px */
  --space-12: 3rem;    /* 48px */
  --space-16: 4rem;    /* 64px */
  --space-24: 6rem;    /* 96px — chapter/section breaks */
}
```

## Radius & Shadow

```css
:root {
  --radius-sm:   4px;
  --radius-md:   8px;
  --radius-lg:   16px;
  --radius-full: 9999px; /* pills, avatars */

  --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.4);
  --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.5);
  --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.6);
}
```

## Motion

```css
:root {
  --duration-fast:   150ms; /* hovers, small fades */
  --duration-normal: 300ms; /* transitions, reveals */
  --duration-slow:   600ms; /* scene changes, parallax */

  --ease-out:    cubic-bezier(0.22, 1, 0.36, 1); /* default for entrances */
  --ease-in-out: cubic-bezier(0.65, 0, 0.35, 1);
}
```

Always respect `prefers-reduced-motion`: disable non-essential animation when set.

## Layout

```css
:root {
  --container-sm: 640px;  /* narrative text column */
  --container-md: 960px;  /* default content */
  --container-lg: 1280px; /* full-width sections */

  --breakpoint-sm: 640px;
  --breakpoint-md: 768px;
  --breakpoint-lg: 1024px;

  --z-base:    0;
  --z-sticky:  10;
  --z-overlay: 20;
  --z-modal:   30;
}
```

## Component Rules

- **Body text**: `--font-body`, `--text-base`, `--leading-body`, max-width `--container-sm`.
- **Headings**: `--font-display`, `--leading-tight`, `--font-bold`.
- **Buttons**: `--color-accent` background, `--color-on-accent` text, `--radius-md`,
  `--space-3`/`--space-6` padding, hover → `--color-accent-hover`, transition `--duration-fast`.
- **Cards/panels**: `--color-surface` background, `--radius-lg`, `--shadow-md`.
- **Images**: full-bleed or `--radius-lg`, caption in `--text-xs` + `--color-text-muted`.
- **Focus state**: 2px outline in `--color-accent`, offset 2px — never remove without replacement.

## Adding Tokens

If a page needs a value that has no token, add the token here first, then use it.
Do not introduce one-off values in page code.
