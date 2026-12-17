# AdCraftingVerse

Responsive digital marketing agency website built with React, Vite, Supabase and Three.js.

## Features

- Responsive agency landing page with service, process, about and contact sections
- Three.js animated hero visual with reduced-motion support
- Client sign-up and sign-in through Supabase Auth
- Client portal for service requests, quotations, projects, payment records and notifications
- Admin portal is read-only until an administrator account and permissions are verified
- Inquiry form connected to the existing Supabase Edge Function
- No fabricated testimonials, case-study metrics, payment checkout or business claims

## Run locally

1. Install Node.js 20 or newer.
2. Run `npm install`.
3. Copy `.env.example` to `.env`.
4. Set the environment variables below.
5. Run `npm run dev` and open the local URL printed by Vite.

## Environment variables

- `VITE_SUPABASE_URL` — Supabase project URL.
- `VITE_SUPABASE_PUBLISHABLE_KEY` — Supabase publishable (browser-safe) key. Never use a service-role key here.
- `VITE_TURNSTILE_SITE_KEY` — Cloudflare Turnstile public site key. Required before the public inquiry form will submit.

For GitHub Actions, add the same values under **Repository Settings → Secrets and variables → Actions** using the exact variable names. The Pages workflow must expose them to the build step as `VITE_*` variables.

The Supabase Edge Function also needs its own server-side Turnstile secret configured in Supabase Function Secrets. Do not put that secret in GitHub Pages or browser code.

## Build

```bash
npm run build
npm run preview
```

## GitHub Pages

The repository includes a GitHub Actions workflow at `.github/workflows/deploy-pages.yml`. In **Settings → Pages**, set the source to **GitHub Actions**. In **Settings → Environments → github-pages**, allow the `main` branch (or remove the branch restriction). Push to `main` to run the workflow.

The Vite base path is configured for the repository URL: `/adcraftingverse/`.

## Important production setup

- Confirm Supabase Auth email-confirmation settings and test sign-up/sign-in.
- Configure both Turnstile site key and server-side secret before accepting public inquiries.
- Verify Supabase Row Level Security policies and the admin role using a dedicated, verified account.
- Configure a real business email address before publishing the contact details.
- Payment records are informational only; no card processing or payment gateway is implemented.
