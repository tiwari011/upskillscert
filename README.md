# UpskillsCert — Custom PHP + Sanity CMS Website

## Folder Structure
- `public_html/` — Upload **only this folder** to Hostinger `public_html/`.
  - `index.php` — Clean URL router for all 14 pages + blog posts.
  - `config/config.php` — Server-side secrets (Sanity Project ID, Google Sheets Webhook URL, Email, GA4).
  - `includes/` — PHP Sanity API client (`sanity-client.php`), SEO helper (`seo.php`), and security helpers (`helpers.php`).
  - `partials/layout/` — Shared `head.php`, `topbar.php`, `navbar.php`, `mobile-menu.php`, `footer.php`.
  - `partials/sections/` — One file per UI section (`hero.php`, `courses-grid.php`, `batches-table.php`, etc.).
  - `pages/` — One file per page route assembling partials.
  - `forms/` — `enquiry.php` (CSRF + validation) → `google-sheets.php` + `mailer.php`.
  - `assets/` — Modular CSS (`tokens.css`, `base.css`, `navbar.css`, `sections.css`, `responsive.css`) and JS (`navigation.js`, `filters.js`, `accordion.js`, `forms.js`).
- `sanity-studio/` — Client-editable CMS (hosted free on `sanity.studio`, **not** uploaded to Hostinger).

## Setup Steps
1. **Sanity CMS:**
   - Inside `sanity-studio/`, run `npm install`, set your `projectId` in `sanity.config.js`, and run `npx sanity deploy`.
   - Enter `SANITY_PROJECT_ID` in `public_html/config/config.php`.
2. **Google Sheets CRM:**
   - Create a Google Sheet with columns `A–K`: `Lead ID | Enquiry date | Name | Email | Country | Course | Lead source | Assigned employee | Status | Follow-up date | Notes`.
   - Deploy a Google Apps Script Web App (`doPost`) and paste its URL into `GOOGLE_SHEETS_WEBHOOK_URL` in `public_html/config/config.php`.
3. **Hostinger Staging & Launch:**
   - Back up existing `public_html/` first.
   - Upload `public_html/` to `preview.upskillscert.com` first, verify all forms, Sanity content, and mobile layouts, then switch `ENVIRONMENT` to `'production'` and `robots.txt` to allow indexing.
