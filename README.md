# RAG · Global Capability Centre in Kochi: landing page and admin

Landing page (following the developer brief v1, 8 Dec 2026) with a Laravel backend that saves every lead to MySQL/MariaDB, and an admin dashboard to manage them.

## Stack

TALL stack: **Tailwind CSS** (v3, compiled with the Tailwind CLI), **Alpine.js**, **Laravel 13** and **Livewire 4**, with MariaDB/MySQL.

- The landing page is served by Laravel at `/` (`resources/views/landing.blade.php`). It is plain HTML inside a Blade verbatim block, and loads Alpine from a CDN.
- The lead form posts to `POST /leads` (`app/Http/Controllers/LeadController.php`), which validates the data and saves it to the `leads` table. It is CSRF-protected and limited to 6 posts a minute per visitor.
- The admin lives at `/admin`: Livewire pages for sign-in, dashboard, leads and account (`app/Livewire/Admin`, views in `resources/views/livewire/admin`, layouts in `resources/views/layouts`). Livewire brings its own Alpine on these pages.

## Run locally

Needs PHP 8.3+, Composer, Node and the XAMPP MariaDB (phpMyAdmin at http://localhost/phpmyadmin).

```bash
composer install
npm install
cp .env.example .env        # then set ADMIN_PASSWORD
php artisan key:generate
php artisan migrate --seed  # creates the tables in gcck_db and the first admin account
npm run build               # compiles resources/css/input.css -> public/assets/css/app.css
php artisan serve           # http://127.0.0.1:8000
```

- **Database:** `gcck_db` on the XAMPP MariaDB, `127.0.0.1` port `3308`, user `root`, no password (see `.env`). Tables: `leads`, `users`, plus Laravel's `sessions`, `cache` and `jobs` tables.
- **Admin sign-in:** http://127.0.0.1:8000/admin. The first admin account comes from `ADMIN_NAME`, `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`; run `php artisan db:seed` again after changing them. Change the password any time from **Account** in the admin.
- **CSS:** `npm run dev` rebuilds on change. Tailwind scans the Blade views, `public/assets/js` and the Livewire classes.

## Admin

- **Dashboard:** total leads, leads in the last 7/30/90 days (with change against the period before), today, leads waiting for a reply, a leads-per-day chart, breakdowns by status, form, team size and head office, and the latest leads.
- **Leads:** search (name, email, company, phone), filters (status, form, team size, date range), pagination, and a side panel per lead with one-tap email/call/WhatsApp, status (New, Contacted, Qualified, Won, Lost), notes, tracking details (UTM, click IDs, landing page) and delete. **Export CSV** downloads the leads with the current filters.
- **Account:** change your name and password.

## Files

- `resources/views/landing.blade.php`: the landing page (JSON-LD for Service, BreadcrumbList and FAQPage)
- `public/assets/js/app.js`: form, validation, popup form, UTM first-touch cookie, dataLayer events, count-up, reel facade, motion
- `resources/css/input.css` + `tailwind.config.js`: brand tokens (navy #001024, gold #DAAD55, light #F0F5FA, slate #334155, Montserrat), shared by the landing page and the admin
- `public/assets/img/`: all images are WebP, named as in the brief's asset list. The RAG Biz HQ photos are exported at 2560px (quality 90) with `-1600` and `-960` sizes for `srcset`; the team photo has `-768`/`-1280`/2560.
- `app/Models/Lead.php`, `database/migrations/*_create_leads_table.php`: the lead record

## Hero

Full-screen photo slider (`heroSlider` in `app.js`): six photos rotate every 6.5s and each slide has its own eyebrow, heading and line of text (slide 1 holds the page's only H1). Slide 1 is `kochi-metro-city-skyline.webp`, a free Unsplash photo of Kochi Metro and the city (unsplash.com/photos/DQz0Q9OSycY, Unsplash licence, no credit required). Slides 2 to 6 are RAG Biz HQ photos, each captioned as Dubai. Swap slide 1 for RAG's own Kochi photo once it exists.

## In the news

The "In the news" block (`#in-the-news`, after the Kerala section) shows two press clippings, newest first: The New Indian Express (23 Nov 2026) and The Hindu (22 July 2026). Each card has the paper's logo (`assets/img/the-new-indian-express-logo.webp`, `assets/img/the-hindu-logo.svg`, both taken from the papers' own sites), dateline, headline, a short summary in our own words and a link to the article. No article photos are used. A navy card below lists key points from both. To add an article, copy a clipping card.

## Forms

One form component (`<template id="tpl-lead-form">`) is cloned into two places: the final CTA block (`#estimate`) and the popup. The hero has no form; its button opens the popup. Every link to `#estimate` opens the popup instead of scrolling (the plain link still works without JavaScript). The popup also opens by itself 3 seconds after every page load, then again 60 seconds after each time it is closed. It stops once the visitor sends a form, and it waits if the visitor is typing in a form or the bottom form is on screen. To change the timing, edit `scheduleAuto(3000)` in `page.init()` and `scheduleAuto(60000)` in `closeModal()` in `public/assets/js/app.js`. The `form_location` value is `footer` or `popup`. Every sent form is saved in the `leads` table and shows up in the admin.

## Before launch

1. **Images:** the three Kerala CM photos (`kerala-cm-*`) are the 1280 × 1600 originals, with `-640` sizes, and the OG image (`og-kerala-cm-vd-satheesan-with-rassal-ahmed.jpg`, 1200 × 630) is cut from the first one. The Calicut ribbon-cutting photo is the 1600 × 1066 original (with a `-960` size). `calicut-centre-address-to-team.webp` is still upscaled from the brief PDF thumbnail: replace it with the original, exported as WebP with the **same filename**.
2. **Server:** deploy as a Laravel app (document root `public/`), set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` and the live database in `.env`, then run `php artisan migrate --seed --force`. Add a mail notification for new leads if the team wants an email per lead.
3. **reCAPTCHA v3:** set `recaptchaSiteKey` and load the reCAPTCHA script in `<head>`.
4. **GTM:** paste the site container snippet where marked in `<head>`. Events pushed: `generate_lead`, `whatsapp_click`, `cta_click`, `form_start`, `faq_open`, `video_play`, `scroll_depth`, `popup_open` (with `trigger`), `news_click` (with `source`), `virtual_pageview` (thank-you path).
5. **[CONFIRM] items from section 11 of the brief:** Kochi photos, Google rating, full Kochi address, reply time (fallback copy "Our team will contact you shortly." is used).

## Motion

Scroll animations live at the end of `src/input.css` ("Premium motion") and in the motion block of `assets/js/app.js` (DOMContentLoaded):

- Section headings (`h2.h2`) rise in word by word; cards and text blocks fade up with a stagger.
- Photos open with a wipe and settle from a slight zoom, then drift with a light parallax as you scroll.
- The hero text drifts up and fades as you scroll past it; the hero button has a slow gold shine.
- The "How it works" connector line draws itself in.
- On a mouse or trackpad, cards show a soft spotlight under the cursor and the gold and glass buttons lean towards it.

Everything is switched off for visitors whose device asks for reduced motion: content just appears.
