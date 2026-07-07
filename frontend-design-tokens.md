# Kotakin Frontend Design Tokens

Use this as a practical implementation companion to [design.md](design.md).
If a page needs to look consistent with Kotakin, build from these tokens first.

## Color Tokens

```txt
--color-primary: #f45a25
--color-primary-dark: #1f1a17
--color-bg: #fbf7f1
--color-surface: #fffaf5
--color-border: #ead8cc
--color-border-soft: #e6d6cb
--color-text-strong: #211713
--color-text-body: #6e615a
--color-text-muted: #6f625c
```

## Shape Tokens

```txt
--radius-card: 1.25rem
--radius-panel: 1.5rem
--radius-pill: 9999px
```

## Shadow Tokens

```txt
--shadow-soft: 0 24px 80px rgba(85, 48, 28, 0.12)
--shadow-card: 0 1px 2px rgba(31, 26, 23, 0.04)
--shadow-accent: 0 10px 24px rgba(244, 90, 37, 0.18)
```

## Spacing Tokens

Use spacing that feels airy and stable.

```txt
--page-padding-x: 1.5rem
--page-padding-y: 1.5rem
--section-gap: 2.5rem
--card-padding: 1rem
--card-padding-lg: 1.5rem
```

## Typography Tokens

- Page title: `text-4xl` to `text-6xl`, `font-semibold`
- Section title: `text-2xl` to `text-3xl`, `font-semibold`
- Body text: `text-base` or `text-lg`, relaxed line height
- Supporting label: `text-sm`, uppercase only when needed

## Component Patterns

### Primary Button

- Background: primary orange.
- Text: white.
- Shape: pill.
- Shadow: subtle accent shadow.
- Use for the main action only.

### Secondary Button

- Background: white.
- Border: soft border token.
- Text: strong neutral.
- Shape: pill.
- Use for secondary actions like cancel, view more, or contact.

### Card

- Background: warm white surface.
- Border: soft border token.
- Shadow: soft or card shadow.
- Radius: card or panel radius.

### Metric Tile

- One emphasis line only.
- Short supporting sentence.
- Keep visual weight low.

### Badge

- Rounded pill.
- Small padding.
- Soft border and neutral text unless it is a status badge.

## Page Building Checklist

When designing a new page, follow this order:

1. Set the page background to the warm off-white base.
2. Create a centered wrapper with generous horizontal padding.
3. Add one clear hero message with one short supporting paragraph.
4. Use at most two CTA styles on the same view.
5. Place supporting content inside cards with soft borders and radius.
6. Use orange only for emphasis, not for all elements.
7. Keep the page visually light and not crowded.
8. Reuse the same button and card patterns across pages.

## Mobile Rules

- Stack columns into a single column.
- Keep CTAs full-width only if the layout needs it.
- Avoid tiny text in cards.
- Do not let decorative shapes overpower the content.

## Form Rules

- Labels should sit above inputs.
- Inputs should have soft borders and rounded corners.
- Validation text should be readable and concise.
- Group related fields inside cards or panels.
- Use the same surface and border tone as the rest of the site.

## Table Rules

- Tables should remain clean and readable.
- Use compact spacing, but do not squeeze rows too tightly.
- Use subtle borders and light hover states.
- Keep action buttons small and consistent.

## Empty States

- Use a short title.
- Add one sentence explaining the state.
- Offer one clear action.
- Match the same card style and border treatment used elsewhere.

## Status Colors

If needed, status colors should stay restrained:

- Success: muted green
- Warning: muted amber
- Danger: muted red
- Info: muted blue

Do not let status colors replace the brand accent for primary actions.
