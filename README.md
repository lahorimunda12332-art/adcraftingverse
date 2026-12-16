# AdCraftingVerse

Responsive digital marketing agency website.

## Stack
- React + Vite
- Supabase Auth and existing Supabase project
- Netlify hosting

## Setup
1. Install dependencies with `npm install`.
2. Copy `.env.example` to `.env`.
3. Add the Supabase publishable key.
4. Start locally with `npm run dev`.

## Environment variables
- `VITE_SUPABASE_URL`
- `VITE_SUPABASE_PUBLISHABLE_KEY`
- `VITE_TURNSTILE_SITE_KEY` (needed before public inquiry submissions can be enabled)

Never expose a Supabase service-role key in browser code. The inquiry form must not report success until the existing Edge Function confirms receipt and Turnstile is configured.

## Build
`npm run build`
