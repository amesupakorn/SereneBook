# Design System: The Serene Architect

## 1. Overview & Creative North Star
**Creative North Star: "The Serene Architect"**

In the context of appointment booking, trust is built through clarity and rhythmic composure. We reject the cluttered "dashboard" aesthetic in favor of a high-end editorial experience that feels bespoke, intentional, and calm.

The system breaks the traditional "template" look by utilizing heavy-weighted typography scales against expansive, breathing negative space. We employ **intentional asymmetry**—offsetting headline groups from grid-aligned content—to guide the user’s eye through the flow without the friction of traditional structural lines.

---

## 2. Color & Tonal Architecture
The palette is a sophisticated range of atmospheric blues and architectural greys. The goal is "Tonal Depth" rather than "Visual Noise."

### The "No-Line" Rule
To maintain a premium feel, **1px solid borders are strictly prohibited for sectioning.** 
- Use background color shifts to define zones.
- **Surface Layering**: Elements sit on the background because their fill color provides soft, natural contrast.

### Palette
- **Primary**: `#376382` (Atmospheric Blue) / Primary Container: `#ABD7FA`
- **Background**: `#F8F9FA` (Soft Grey)
- **Surface**: `#F8F9FA`
- **Surface Containers**:
  - Lowest (White): `#FFFFFF` (Cards)
  - Low: `#F1F4F5`
  - High: `#E5E9EB`
- **Error**: `#A83836`

### Glass & Gradient Signature
- **Signature Gradient**: Linear gradient from Primary `#376382` to Primary Dim `#2A5775` at 135°.
- **Glassmorphism**: 80% opacity with `24px` backdrop-blur for floating elements (Navigation, Summary Panels).

---

## 3. Typography
A dual-typeface strategy that anchors the page with geometric authority and functional clarity.

- **Headlines (Manrope)**: Geometric authority. Used for all headers and display text.
- **Body & Labels (Inter)**: Swiss utility. Optimized for functional data, booking times, and form labels.
- **Eyebrow Treatment**: `label-md` in all-caps with `0.05rem` letter-spacing for category headers.

---

## 4. Elevation & Depth
Concerns with **Tonal Layering** rather than traditional drop shadows.

- **Layer 0 (Base)**: `surface`
- **Layer 1 (Sections)**: `surface_container_low`
- **Layer 2 (Cards)**: `surface_container_lowest` (White)
- **Ambient Shadows**: Use for floating elements. Large, diffused, and tinted: `rgba(45, 51, 53, 0.08)`.

---

## 5. Components

### Calendar Widget
- **Centerpiece**: High-legibility grid.
- **Selection**: `primary` fill with `on_primary` text.
- **Editorial Header**: Center-aligned `title-md` for Month/Year.

### Status Badges
- **Confirmed**: `secondary_container` fill.
- **Pending**: `surface_container_highest` fill.
- **Canceled**: `error_container` (50% opacity).
- **Shape**: Full pill (9999px).

### Form Elements
- **Input Fields**: No 4-sided boxes. Use a `surface_container_low` background with a `2px` bottom-weighted border in `outline_variant`. Transition to `primary` on focus.
- **Validation**: `error_container` at 20% opacity for backgrounds.

---

## 6. Do's and Don't's
- **DO**: Use negative space generously.
- **DO**: Anchors pages with `display-sm` typography.
- **DON'T**: Use pure black. Use `on_surface` (#2D3335) for a sophisticated look.
- **DON'T**: Use high-saturation colors. Stick to muted professional tones.
