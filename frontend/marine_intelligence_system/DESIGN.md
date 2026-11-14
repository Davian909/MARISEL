---
name: Marine Intelligence System
colors:
  surface: '#f7f9ff'
  surface-dim: '#c8dcf4'
  surface-bright: '#f7f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#edf4ff'
  surface-container: '#e3efff'
  surface-container-high: '#d9eaff'
  surface-container-highest: '#d1e5fc'
  on-surface: '#081d2e'
  on-surface-variant: '#43474e'
  inverse-surface: '#1f3244'
  inverse-on-surface: '#e8f2ff'
  outline: '#73777f'
  outline-variant: '#c3c6cf'
  surface-tint: '#446084'
  primary: '#00162e'
  on-primary: '#ffffff'
  primary-container: '#082b4c'
  on-primary-container: '#7793ba'
  inverse-primary: '#acc9f2'
  secondary: '#00668a'
  on-secondary: '#ffffff'
  secondary-container: '#7bd0ff'
  on-secondary-container: '#005979'
  tertiary: '#001918'
  on-tertiary: '#ffffff'
  tertiary-container: '#00302d'
  on-tertiary-container: '#00a29b'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d3e4ff'
  primary-fixed-dim: '#acc9f2'
  on-primary-fixed: '#001c38'
  on-primary-fixed-variant: '#2b486b'
  secondary-fixed: '#c4e7ff'
  secondary-fixed-dim: '#7bd0ff'
  on-secondary-fixed: '#001e2c'
  on-secondary-fixed-variant: '#004c69'
  tertiary-fixed: '#70f7ee'
  tertiary-fixed-dim: '#4edad2'
  on-tertiary-fixed: '#00201e'
  on-tertiary-fixed-variant: '#00504c'
  background: '#f7f9ff'
  on-background: '#081d2e'
  surface-variant: '#d1e5fc'
typography:
  display-xl:
    fontFamily: Inter
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  display-xl-mobile:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Inter
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-md:
    fontFamily: Inter
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-sm:
    fontFamily: Inter
    fontSize: 20px
    fontWeight: '600'
    lineHeight: 28px
  title-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '500'
    lineHeight: 24px
  title-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
  body-lg:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  body-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '400'
    lineHeight: 16px
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
    letterSpacing: 0.01em
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.01em
rounded:
  sm: 0.125rem
  DEFAULT: 0.25rem
  md: 0.375rem
  lg: 0.5rem
  xl: 0.75rem
  full: 9999px
spacing:
  gutter: 1.5rem
  margin: 2rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2.5rem
---

## Brand & Style

This design system delivers a professional, authoritative, and scientifically rigorous experience tailored for marine intelligence, sustainable fisheries management, and coastal resilience monitoring. The visual identity bridges deep-sea data density with crisp, actionable environmental awareness. 

We adopt a **Corporate / Modern** design style, marrying utilitarian precision with a clean, contemporary aesthetic. The UI must evoke feelings of trust, clarity, and ecological stewardship, empowering researchers, policymakers, and maritime operators to interpret complex oceanographic datasets without friction.

## Colors

The color palette is derived directly from the marine environment, anchored by Deep Ocean Navy (`#082B4C`) for commanding authority and structural elements. Ocean Blue (`#087CA7`) and Marine Teal (`#12B8B0`) provide vibrant functional contrast for interactive components, data visualizations, and active states. 

Selar Gold (`#FFC857`) serves as a purposeful accent color to highlight critical metrics, alerts, and focal points. Surfaces utilize Ice White (`#F5FAFC`) and Pure White (`#FFFFFF`) to maintain an immaculate, breathable canvas, while Slate Gray (`#526579`) ensures high-legibility secondary text and neutral borders.

## Typography

Typography relies on **Inter** to project neutral, systematic, and highly legible data communication across dashboards, maps, and reports. 

- Maintain strict adherence to the defined type scale to preserve hierarchy in dense analytical views.
- Use tabular figures (`font-variant-numeric: tabular-nums`) for all data readouts, coordinates, and metrics to ensure vertical alignment in tables and cards.

## Layout & Spacing

The layout utilizes a structured **12-column fluid grid system** designed to maximize data density on desktop viewports while gracefully collapsing for field-ready mobile devices. 

- **Gutters:** 1.5rem between grid columns on desktop, scaling to 1rem on mobile.
- **Margins:** 2rem outer canvas margins on desktop, reducing to 1rem for mobile viewports.
- **Breakpoints:** Mobile (< 640px), Tablet (640px - 1024px), Desktop (> 1024px).
- **Reflow Rules:** Sidebar navigation collapses into a bottom drawer on mobile; multi-column metric grids stack sequentially into single-column feeds.

## Elevation & Depth

Visual hierarchy is established using **low-contrast outlines and tonal surface layering** rather than heavy drop shadows, reinforcing a clean, technical dashboard aesthetic.

- **Surfaces:** Use Ice White (`#F5FAFC`) containers against Pure White (`#FFFFFF`) backgrounds to group related data clusters.
- **Borders:** Apply subtle, low-opacity Slate Gray borders (`#526579` at 20% alpha) to separate cards, panels, and table rows.
- **Active States:** Elevate interactive elements using subtle ambient shadows tinted with Deep Ocean Navy (`#082B4C` at 8% opacity) combined with Marine Teal focus rings.

## Shapes

We employ a **Soft** shape language (`rounded-sm` to `rounded-lg`) to balance professional engineering precision with approachable human interaction. 

- **Containers & Cards:** Utilize `0.5rem` border radii for panels, maps, and modal dialogs.
- **Inputs & Buttons:** Apply `0.25rem` to `0.375rem` radii to maintain a crisp, utilitarian edge suitable for data-dense interfaces.
- **Badges & Pills:** Fully rounded (`9999px`) for status indicators, tags, and category chips.

## Components

### Buttons
- **Primary:** Deep Ocean Navy background with Ice White text. Hover state shifts to Ocean Blue.
- **Secondary:** Transparent background with Slate Gray outline and Deep Ocean Navy text.
- **Accent:** Selar Gold background for high-priority call-to-actions (e.g., "Deploy Sensor" or "Emergency Alert").

### Chips & Tags
- Pill-shaped badges using Marine Teal at low opacity for environmental statuses (e.g., "Sustainable", "Optimal SST"). Use Selar Gold for warning states.

### Checkboxes & Radio Buttons
- Crisp square checkboxes and circular radios utilizing Deep Ocean Navy for checked states, paired with Slate Gray borders in resting states.

### Input Fields
- Enclosed within Ice White or Pure White backgrounds, featuring Slate Gray borders. Focus states trigger a Marine Teal border and subtle glow ring. Include clear internal spacing for helper text and validation icons.

### Cards
- Structured data containers featuring subtle tonal separation, thin neutral borders, and clear header-to-body partitioning for fisheries metrics, telemetry feeds, and coastal resilience reports.

### Additional Components
- **Data Tables:** Dense, high-scannability rows with sticky headers and tabular numerical alignment.
- **Metric Readouts:** Large-format stat blocks incorporating micro-trend lines and percentage-change indicators.
- **Coordinate & Map Overlays:** Compact floating control toolsets designed for GIS and spatial data inspection.