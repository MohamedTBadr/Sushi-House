---
name: "Sushi House"
description: "Warm, editorial Japanese culinary e-commerce and restaurant operations design system built on washi-cream surfaces, vermilion brand red, charcoal ink, and brushed gold accents."
---

## Overview

Sushi House is a single-restaurant Japanese sushi e-commerce platform uniting two interconnected applications: a refined, appetite-forward **Customer Website** and a high-density, productivity-focused **Admin Dashboard**.

- **Brand Personality:** Premium, modern, minimalist, Japanese-inspired, fresh, elegant, and trustworthy.
- **Design Style:** **Editorial Minimalism** — generous washi-cream whitespace (`#FAF5EC`), crisp white content cards (`#FFFFFF`), warm hairline borders (`#E8E0D5`), and high-contrast charcoal ink (`#242424`), punctuated sparingly by vermilion red (`#B83D35`) for primary actions and brushed gold (`#D9A45B`) for ratings and editorial accents.
- **Dual-App Harmony:** Both applications share the exact same tokens, typography, and component primitives. The customer storefront emphasizes photography, breathing room, and effortless ordering; the admin workspace tightens vertical rhythm for scannable tables, KPIs, and order workflows.

## Colors

The palette preserves Sushi House's exact brand colors while pairing them with contrast-compliant foreground tokens and tonal containers for hover states, badges, and table rows.

- **Primary (`#B83D35`):** Vermilion lacquer red used for primary CTAs, active navigation indicators, and key brand moments.
- **Secondary (`#242424`):** Deep sumi charcoal for primary typography, high-contrast buttons, and dark structural accents.
- **Accent (`#D9A45B`):** Brushed gold for star ratings, bestseller highlights, and subtle editorial dividers.
- **Surfaces:** Warm washi-cream (`#FAF5EC`) serves as the primary page canvas, with pure white (`#FFFFFF`) elevated cards and warm sand borders (`#E8E0D5`).
- **Semantic Status:** Forest green (`#27845B`) for delivered/in-stock states, amber (`#D99A36`) for preparing/low-stock warnings, and crimson (`#C43D3D`) for cancelled/out-of-stock errors.

```yaml
colors:
  primary: "#B83D35"
  on-primary: "#FFFFFF"
  primary-container: "#FFEDEA"
  on-primary-container: "#8A1B18"
  secondary: "#242424"
  on-secondary: "#FFFFFF"
  secondary-container: "#E7E2D9"
  on-secondary-container: "#1D1C16"
  accent: "#D9A45B"
  on-accent: "#242424"
  accent-container: "#FFEEDD"
  on-accent-container: "#452B00"
  surface: "#FAF5EC"
  on-surface: "#242424"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F5F0E7"
  surface-container: "#E8E0D5"
  on-surface-variant: "#615E57"
  muted-text: "#777777"
  border: "#E8E0D5"
  outline: "#7A7770"
  outline-variant: "#E8E0D5"
  success: "#27845B"
  on-success: "#FFFFFF"
  success-container: "#E6F4ED"
  on-success-container: "#144D34"
  warning: "#D99A36"
  on-warning: "#242424"
  warning-container: "#FFF4E0"
  on-warning-container: "#633F00"
  error: "#C43D3D"
  on-error: "#FFFFFF"
  error-container: "#FFEDEA"
  on-error-container: "#690005"
```

## Typography

A high-contrast editorial pairing balances Japanese culinary warmth with digital precision:

- **Headlines (`Playfair`):** Elegant editorial serif for hero statements, section titles, and dish names.
- **Body & UI (`Poppins`):** Clean geometric sans-serif for navigation, product descriptions, forms, and admin data tables.
- **Monospace (`Source Code Pro`):** Crisp monospace for order IDs (`#SH-4821`), SKUs, and tabular financial figures.

```yaml
typography:
  display-lg:
    fontFamily: "Playfair"
    fontSize: 56px
    fontWeight: 700
    lineHeight: 62px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Playfair"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Playfair"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Playfair"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Playfair"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Playfair"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Poppins"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Poppins"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-sm:
    fontFamily: "Poppins"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Poppins"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Poppins"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Poppins"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Poppins"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Poppins"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Poppins"
    fontSize: 11px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.4px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

A strict **8px spacing system** (with a `4px` micro-step for tight icon-to-label pairing) governs both applications.

- **Customer Storefront:** Max-width `1280px` centered container with generous `64px`–`80px` vertical section rhythm on desktop, collapsing to `32px` on mobile (`390px`) with `16px`–`24px` page margins.
- **Admin Dashboard:** Persistent `260px` left sidebar on desktop (`1280px`) with fluid main workspace, `24px` panel padding, and `16px`–`24px` grid gutters. Collapses to a slide-over drawer on tablet and mobile.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-md: 48px
  section-lg: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy is established primarily through **tonal layering** (`#FAF5EC` canvas → `#FFFFFF` cards) and **1px warm borders** (`#E8E0D5`). Shadows are ultra-subtle, warm-tinted ambient lifts (`0 4px 20px rgba(36, 36, 36, 0.05)`) reserved for floating modals, dropdowns, and hovered product cards. Avoid heavy drop shadows, glassmorphism, or decorative gradients.

## Shapes

Corners sit cleanly between `12px` and `18px` across cards, inputs, and containers to soften the minimalist grid without feeling bubbly.

```yaml
rounded:
  sm: 8px
  DEFAULT: 12px
  md: 14px
  lg: 16px
  xl: 18px
  full: 9999px
```

## Motion & Micro-interaction

Motion is restrained, tactile, and purposeful—never decorative. Interactive hover states and tab transitions settle within `150ms`, while drawers and confirmation modals decelerate smoothly over `220ms`. Respect `prefers-reduced-motion` and animate only `transform`, `opacity`, and color properties.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of Voice:** Warm, understated, culinary, and precise on the storefront ("Prepared to order with line-caught bluefin"); crisp, operational, and unambiguous in the admin dashboard ("3 orders awaiting confirmation").
- **Capitalisation:** Title Case for primary navigation, dish names, and section headings; Sentence case for descriptions, form helpers, and status messages.
- **Action Labels:** Always name the outcome with a verb (`Add to Cart`, `Place Order`, `Confirm Order`, `Export CSV`).
- **Numbers & Currency:** Use `tabular-nums` for all prices (`$24.00`), order counts, timestamps, and KPI deltas.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
