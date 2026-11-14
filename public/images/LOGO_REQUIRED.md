# MARISEL Logo — Asset Required

This directory is reserved for the official MARISEL logo.

## Required files

Place the official MARISEL logo here with the following names:

| File | Usage |
|---|---|
| `logo-marisel.svg` | Primary — all authenticated screens (top navbar, 135×34 px display) |
| `logo-marisel.png` | Fallback raster — same usage |
| `logo-marisel-icon.svg` | Square icon variant — auth screens centered card (130×130 px display) |

## Current status

The Google Stitch exports reference the logo via temporary Google-hosted AI-generated image URLs:
- Navbar logo: `https://lh3.googleusercontent.com/aida-public/AB6AXuD85fE6a_...` (135×34)
- Auth card logo: `https://lh3.googleusercontent.com/aida-public/AB6AXuBH1mSwyy...` (130×130)

These URLs are **not permanent** and must be replaced before production deployment.

## Action required

The project owner or design team must supply the final approved MARISEL logo before Phase 2 (layouts) can reference it via `<img src="{{ asset('images/logo-marisel.svg') }}">`.

The `app-logo-icon.blade.php` component currently contains a generic geometric SVG placeholder. It will be replaced once the official logo is approved.

Do not use the Stitch export URLs in production Blade templates.
