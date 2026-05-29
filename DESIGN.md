---
name: Unity & Earth
colors:
  surface: '#f8f9fa'
  surface-dim: '#d9dadb'
  surface-bright: '#f8f9fa'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f4f5'
  surface-container: '#edeeef'
  surface-container-high: '#e7e8e9'
  surface-container-highest: '#e1e3e4'
  on-surface: '#191c1d'
  on-surface-variant: '#3e494a'
  inverse-surface: '#2e3132'
  inverse-on-surface: '#f0f1f2'
  outline: '#6f797a'
  outline-variant: '#bec8ca'
  surface-tint: '#006972'
  primary: '#00535b'
  on-primary: '#ffffff'
  primary-container: '#006d77'
  on-primary-container: '#9becf7'
  inverse-primary: '#82d3de'
  secondary: '#7d5800'
  on-secondary: '#ffffff'
  secondary-container: '#ffb702'
  on-secondary-container: '#6b4b00'
  tertiary: '#713d10'
  on-tertiary: '#ffffff'
  tertiary-container: '#8e5426'
  on-tertiary-container: '#ffd7bd'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#9ff0fb'
  primary-fixed-dim: '#82d3de'
  on-primary-fixed: '#001f23'
  on-primary-fixed-variant: '#004f56'
  secondary-fixed: '#ffdea9'
  secondary-fixed-dim: '#ffba27'
  on-secondary-fixed: '#271900'
  on-secondary-fixed-variant: '#5e4100'
  tertiary-fixed: '#ffdcc5'
  tertiary-fixed-dim: '#ffb783'
  on-tertiary-fixed: '#301400'
  on-tertiary-fixed-variant: '#6d390c'
  background: '#f8f9fa'
  on-background: '#191c1d'
  surface-variant: '#e1e3e4'
  batyr-ana-rose: '#E29578'
  eco-leaf: '#83C5BE'
  tourism-sky: '#0081A7'
  surface-gray: '#E9ECEF'
  text-main: '#212529'
typography:
  display-lg:
    fontFamily: Montserrat
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Montserrat
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-lg-mobile:
    fontFamily: Montserrat
    fontSize: 28px
    fontWeight: '600'
    lineHeight: 36px
  headline-md:
    fontFamily: Montserrat
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
    letterSpacing: 0.05em
  button:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '600'
    lineHeight: 20px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  container-margin: 24px
  gutter: 16px
  section-gap: 64px
  card-padding: 20px
---

## Brand & Style

The design system is built on a foundation of **Empathetic Modernism**. It balances the professional reliability of a social institution with the organic warmth of a community-driven movement. The brand personality is deeply rooted in the concept of "Mutual Stewardship"—taking care of the land (Ecology/Tourism) and taking care of each other (Batyr Ana/Volunteering).

The visual style is **Modern/Tactile**, utilizing high-quality whitespace and clear typography to ensure accessibility for mothers and volunteers while maintaining a clean, high-tech feel for ecological reporting and tourism. The interface should feel "breathable," avoiding clutter to reduce cognitive load for users who may be seeking support or managing complex volunteer schedules.

### Visual Principles
- **Organic Precision:** Use structured layouts with soft, organic edges.
- **Atmospheric Depth:** Utilize soft shadows and subtle blurs to create a sense of safe, layered space.
- **Contextual Accents:** Each of the four pillars (Tourism, Volunteer, Eco, Batyr Ana) maintains the core neutral base but uses its specific accent color to provide immediate visual orientation.

## Colors

The color strategy is designed for high trust and legibility. The palette is anchored by **Deep Teal** for stability and **Golden Amber** for energy.

### Functional Roles
- **Primary (Deep Teal):** Used for main navigation, primary actions, and ecological stability.
- **Secondary (Golden Amber):** Reserved for "Action-oriented" elements like finding volunteer events and Turkestan sun-inspired accents.
- **Batyr Ana (Rose):** A nurturing, warm tone used exclusively for motherhood support features to signal a "Safe Space."
- **Eco (Leaf):** A lighter teal/green used for reporting pollution and environmental data.
- **Backgrounds:** The interface uses an off-white (`#F8F9FA`) background to prevent screen glare, paired with very light gray containers to define content areas without harsh borders.

## Typography

This design system uses a dual-font strategy. **Montserrat** provides a geometric, confident, and modern feel for headings, reflecting the structural integrity of the platform. **Inter** is used for all body text and UI elements to ensure maximum readability and a systematic, clean appearance.

### Scaling & Readability
- **Hierarchy:** Maintain a clear distinction between informational headers and interactive labels.
- **Line Height:** Generous line heights (1.5x for body) are used to assist users who may be multitasking or in high-stress situations.
- **Mobile Adjustments:** Headline sizes scale down for mobile devices to ensure titles do not wrap awkwardly while maintaining their bold impact.

## Layout & Spacing

The layout follows a **Fluid-Responsive Grid** model. On desktop, a 12-column grid is used with wide 24px margins to create a centered, focused content area. On mobile, a 4-column grid is used with 16px margins.

### Rhythm
The system uses an 8px base grid. Spacing between major sections should be generous (`64px` or more) to promote the "Minimalist" feel and allow the nature-based imagery to breathe. 
- **Cards & Bubbles:** Use `20px` internal padding to ensure text doesn't feel cramped against the rounded corners.
- **Stacking:** Elements within a module should use a tight `8px` or `16px` gap to show relationship, while different modules or sections should use `32px`+ to show separation.

## Elevation & Depth

To maintain a "High-Trust" and "Empathetic" feel, this design system avoids harsh shadows. Instead, it uses **Ambient Tonal Layers** and **Soft Diffusion**.

- **Surface Levels:** The primary background is the lowest level. Content sits on white cards with a very soft, high-blur shadow (0px 4px 20px, 5% opacity).
- **Interactive Depth:** When a user hovers over a card (e.g., a volunteer event or a tour route), the shadow should subtly deepen and the card should lift by 2px to provide tactile feedback.
- **Safe Spaces (Batyr Ana):** Use subtle background blurs (Glassmorphism) for anonymous question modals to visually signal that this layer is "separate" and protected from the main feed.
- **Overlays:** Full-screen overlays for reporting (Eco/Pollution) should use a semi-transparent backdrop blur to maintain context of the location while focusing the user on the task.

## Shapes

The shape language is characterized by **Soft Geometricism**. High roundedness is used to convey friendliness, safety, and a "Human-centric" approach.

- **Primary Elements:** All cards, input fields, and main containers use a `12px` to `16px` corner radius.
- **Buttons:** Primary buttons should be "Soft-Pill" shaped (fully rounded ends) to make them appear more clickable and less "institutional."
- **Imagery:** Photos of nature and people should have the same `16px` radius to align with the UI containers. Avoid sharp 90-degree corners anywhere in the visible interface.

## Components

### Buttons
- **Primary:** Deep Teal background, white text. Soft-pill shape. High-contrast and clear.
- **Secondary (Volunteer):** Golden Amber background. Used specifically for "Join," "Apply," or "Help Now" actions.
- **Ghost/Outline:** Used for secondary navigation like "Learn More" or "View Gallery."

### Cards
- **The "Route" Card:** High-quality image at the top, `16px` rounded corners, subtle shadow. Includes tags for difficulty and duration.
- **The "Support" Card:** Rose-tinted border or header for Batyr Ana content. Focuses on anonymity and quick-action "Call for Help" buttons.

### Inputs & Forms
- **Fields:** Light gray backgrounds (`#E9ECEF`) with no border until focused. On focus, a `2px` Deep Teal border appears.
- **Reporting (Eco):** Large "Before/After" upload zones with dashed borders and rounded corners.

### Chips & Badges
- Used for categories (e.g., "Eco," "Family-Friendly," "Urgent"). These use low-saturation versions of the module colors with high-saturation text to ensure accessibility.

### Special Components
- **The "Safety Banner":** A persistent but non-intrusive indicator when the user is in "Anonymous Mode" for the Batyr Ana module.
- **Impact Progress Bar:** A custom progress bar in Golden Amber that tracks volunteer hours or ecological cleanup milestones.