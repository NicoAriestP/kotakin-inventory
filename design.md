# Kotakin Frontend Design Guide

## Purpose

Use this document as the visual reference for all frontend pages in this project.
The goal is consistency, not visual complexity.

## Design Direction

- Keep the UI warm, clean, and practical.
- Use a retail/home-living feel that matches Kotakin.
- Prefer simple layouts with clear hierarchy.
- Avoid heavy ornamentation, excessive gradients, or overly playful visuals.

## Color System

Base palette:

- Primary accent: `#f45a25`
- Primary dark: `#1f1a17`
- Surface: `#fffaf5`
- Page background: `#fbf7f1`
- Border soft: `#ead8cc`
- Border lighter: `#e6d6cb`
- Text strong: `#211713`
- Text body: `#6e615a`
- Text muted: `#6f625c`

Usage rules:

- Use `#f45a25` for main actions, highlights, active states, and small emphasis.
- Use `#1f1a17` for strong CTA buttons and deep contrast blocks.
- Use `#fbf7f1` and `#fffaf5` for page and card backgrounds.
- Use border tones for cards, chips, and subtle separation.
- Do not introduce random accent colors unless they are required by data visualization or status states.

## Typography

- Keep headings bold, compact, and readable.
- Use short line lengths for body text.
- Prefer sentence case for most UI labels.
- Use uppercase sparingly for small eyebrow labels only.
- Maintain calm spacing between title, body, and CTA groups.

Recommended hierarchy:

- H1: large, confident, single message.
- H2: section title with clear supporting text.
- Body: neutral and easy to scan.
- Label: small, muted, and optional.

## Layout

- Prefer wide, centered containers with generous side padding.
- Use a simple two-column hero when space allows.
- Stack sections cleanly on mobile without complex rearrangement.
- Keep sections separated by whitespace rather than strong dividers.
- Use cards for grouped content and let the background stay soft.

## Shape And Radius

- Primary cards: large rounded corners, around `rounded-2xl` or more.
- Buttons: fully rounded or pill-shaped.
- Badges and chips: rounded pills.
- Avoid sharp corners unless the element is purely functional.

## Shadow And Depth

- Use soft shadows only.
- Shadows should imply elevation, not drama.
- Combine subtle shadow with light borders for most cards.
- Avoid deep blur, neon glow, or heavy layered shadows.

## Components

### Buttons

- Primary button: filled with `#f45a25`, white text.
- Secondary button: white surface, soft border, dark text.
- Strong utility button: filled with `#1f1a17`, white text.

### Cards

- White or warm off-white surface.
- Light border.
- Soft shadow.
- Comfortable padding.

### Chips And Badges

- Use rounded pills with soft borders.
- Keep the text short.
- Use them for highlights, categories, or tags.

### Data Blocks

- Use simple metric cards with one strong number or word.
- Keep them visually calm.
- Avoid charts unless truly needed.

## Background Treatment

- Use warm radial gradients or soft ambient blobs sparingly.
- The background should support the layout, not compete with it.
- Keep decorative shapes very light and low contrast.

## Interaction

- Hover states should be subtle and quick.
- Prefer gentle color shift over movement.
- Do not add unnecessary animation to every element.
- Use motion only where it improves clarity or polish.

## Content Tone

- Copy should feel direct, useful, and approachable.
- Avoid exaggerated marketing language.
- Prefer short phrases that explain value quickly.
- Match the brand tone from the landing page: simple, warm, practical.

## Frontend Consistency Rules

- Reuse the same palette across pages.
- Reuse the same card radius and border style.
- Reuse button hierarchy everywhere.
- Keep forms, tables, and empty states visually aligned with the landing page system.
- When adding a new page, first match its structure to this guide before adding page-specific styling.

## Default Visual Recipe

If a page needs a quick starting point, use this formula:

- Background: warm off-white.
- Content wrapper: centered with large padding.
- Hero: short label, strong headline, one paragraph, two CTAs.
- Supporting content: cards with soft borders.
- Accent: orange only for emphasis and action.

## Don'ts

- Do not introduce purple-heavy palettes.
- Do not use harsh contrast unless required.
- Do not mix too many border radii in one view.
- Do not build dense, crowded layouts.
- Do not make every page feel different without reason.
