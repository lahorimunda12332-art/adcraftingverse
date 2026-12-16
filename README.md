# AdCraftingVerse

This repository contains two implementation tracks:

- Existing React + Supabase + Netlify application (default branch).
- WordPress custom theme and backend plugin (branch: `wordpress-threejs-build`).

## WordPress implementation

The WordPress branch adds:

- `wordpress/adcraftingverse-theme/`: custom dark premium theme, responsive navigation, 15-service agency homepage and Three.js hero visual.
- `wordpress/adcraftingverse-core/`: private inquiry records, client registration/login and client portal records for projects, quotations and payment status.

### Install
1. Install and activate the **AdCraftingVerse Core** plugin.
2. Upload and activate the **AdCraftingVerse 3D** theme.
3. The plugin creates a Client Portal page containing the `[acv_client_portal]` shortcode.
4. In WordPress admin, add project, quotation and payment records and assign each record's Author to the matching client account.
5. Add the agency's verified contact details and review the Privacy Policy before launch.

### Important
- Inquiries are stored as private WordPress records and are not publicly queryable.
- WordPress email delivery depends on the site's mail configuration; test it before relying on notifications.
- No payment gateway is connected. Payment records only display information entered by an administrator.
- Client registration is open through the Client Portal; use strong passwords and add email verification / anti-spam protection before a high-traffic launch.
- Three.js is loaded from a public CDN; the hero animation respects reduced-motion preferences and scales down particle count on smaller screens.
- Do not claim the site is live until the theme and plugin are installed on an accessible WordPress site and tested.

## Existing React application

The root project remains the original React/Vite application with Supabase integration. Its setup is documented in the original project configuration and environment example.
