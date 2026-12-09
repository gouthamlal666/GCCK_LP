# RAG · Global Capability Centre in Kochi: landing page

Static page built with HTML, Tailwind CSS (compiled) and Alpine.js, following the developer brief v1 (8 Dec 2026).

## Run and build

```bash
npm install
npm run build      # compiles src/input.css -> assets/css/app.css (minified)
npm run dev        # rebuilds on change
python3 -m http.server 5178   # preview at http://localhost:5178
```

## Files

- `index.html`: the page (14 blocks, JSON-LD for Service, BreadcrumbList and FAQPage)
- `assets/js/app.js`: form, validation, popup form, UTM first-touch cookie, dataLayer events, count-up, reel facade
- `src/input.css` + `tailwind.config.js`: brand tokens (navy #001024, gold #DAAD55, light #F0F5FA, slate #334155, Montserrat)
- `assets/img/`: all images are WebP, named as in the brief's asset list. The RAG Biz HQ photos are exported at 2560px (quality 90) with `-1600` and `-960` sizes for `srcset`; the team photo has `-768`/`-1280`/2560.

## Hero

Full-screen photo slider (`heroSlider` in `app.js`): six photos rotate every 6.5s and each slide has its own eyebrow, heading and line of text (slide 1 holds the page's only H1). Slide 1 is `kochi-metro-city-skyline.webp`, a free Unsplash photo of Kochi Metro and the city (unsplash.com/photos/DQz0Q9OSycY, Unsplash licence, no credit required). Slides 2 to 6 are RAG Biz HQ photos, each captioned as Dubai. Swap slide 1 for RAG's own Kochi photo once it exists.

## In the news

The "In the news" block (`#in-the-news`, after the Kerala section) shows two press clippings, newest first: The New Indian Express (23 Nov 2026) and The Hindu (22 July 2026). Each card has the paper's logo (`assets/img/the-new-indian-express-logo.webp`, `assets/img/the-hindu-logo.svg`, both taken from the papers' own sites), dateline, headline, a short summary in our own words and a link to the article. No article photos are used. A navy card below lists key points from both. To add an article, copy a clipping card.

## Forms

One form component (`<template id="tpl-lead-form">`) is cloned into two places: the final CTA block (`#estimate`) and the popup. The hero has no form; its button opens the popup. Every link to `#estimate` opens the popup instead of scrolling (the plain link still works without JavaScript). The popup also opens by itself 3 seconds after every page load, then again 60 seconds after each time it is closed. It stops once the visitor sends a form, and it waits if the visitor is typing in a form or the bottom form is on screen. To change the timing, edit `scheduleAuto(3000)` in `page.init()` and `scheduleAuto(60000)` in `closeModal()` in `app.js`. The `form_location` value is `footer` or `popup`.

## Before launch

1. **Images:** the three Kerala CM photos (`kerala-cm-*`) are the 1280 × 1600 originals, with `-640` sizes, and the OG image (`og-kerala-cm-vd-satheesan-with-rassal-ahmed.jpg`, 1200 × 630) is cut from the first one. The Calicut ribbon-cutting photo is the 1600 × 1066 original (with a `-960` size). `calicut-centre-address-to-team.webp` is still upscaled from the brief PDF thumbnail: replace it with the original, exported as WebP with the **same filename**.
2. **Form endpoint:** set `formEndpoint` in `assets/js/app.js` (CONFIG). It is empty now, so the form runs in demo mode: it logs the payload and shows the thank-you message.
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
