# GiftLand Nepal — Website Audit & Issue Register

**Project:** giftlandnepal.com
**Theme:** `giftland-thm` (WordPress custom theme)
**Audit date:** 21 December 2026
**Fix date:** 21 December 2026
**Auditor:** OpenCode audit session
**Document version:** 1.1
**Document status:** Fixes implemented in theme source — **pending deployment and live verification** (3 items need manual admin/host action)

> **Purpose:** This document is the written record of every error, bug and UX/SEO issue found during the audit and what was changed to resolve it. Each issue keeps its original ID, evidence and location, plus a **Resolution** column and **Status**. The Fix Log (§7) lists every file changed. The verification checklist (§8) separates checks already completed locally from checks that must be repeated on the live site after upload.

---

## 1. Status Legend

| Status | Meaning |
|---|---|
| **Open** | Issue confirmed and not yet fixed |
| **In progress** | Partly fixed in code; a manual host/admin step is still required |
| **Fixed** | Code change applied in local theme source, pending live verification |
| **Verified** | Fix confirmed on the live site |
| **Won't fix** | Reviewed and intentionally left as-is (reason recorded) |

**Severity**

| Severity | Meaning |
|---|---|
| **Critical** | Money loss, security exposure, data corruption, or broken checkout |
| **High** | Visible functional bug or missing core feature |
| **Medium** | Content/branding/UX problem that hurts trust or conversion |
| **Low** | Polish, maintainability, minor accessibility/SEO |

---

## 2. Executive Summary

### 2.1 Issue status after fix pass

| Area | Fixed (pending live check) | In progress (manual step) | Total |
|---|---:|---:|---:|
| Security & data integrity (C) | 6 | 1 | 7 |
| Functional bugs (H) | 17 | 0 | 17 |
| Content & branding (D) | 9 | 2 | 11 |
| UI / UX / accessibility (U) | 13 | 0 | 13 |
| SEO / performance / maintenance (S) | 9 | 0 | 9 |
| **Total** | **54** | **3** | **57** |

**In-progress items and why**

| ID | Remaining action | Owner |
|---|---|---|
| **C6** | Rotate the exposed hosting password for user `hashtagweb` on `107.172.75.241` and confirm SSH/SFTP on port 22. Local `.vscode/sftp.json` has already been sanitized. | Hosting account owner |
| **D1** | Correct the existing live catalog data (placeholder prices, misspelled/duplicate names) in WP Admin → Gift Products. Theme code now prevents new demo products from being auto-inserted. | Store admin |
| **D2** | Re-assign categories of existing live products `MESSITIO` and `CHOCOLATE MUSK` to “Premium Perfume” in WP Admin. Code no longer seeds demo categories. | Store admin |

### 2.2 Original headline findings (baseline, v1.0)

1. Checkout trusted browser-supplied totals/items and a hardcoded `GIFT20` coupon — no server-side price or coupon validation. → **C1, C2 fixed.**
2. The cart was cleared and an order was recorded before the customer confirmed anything in WhatsApp. → **C3 fixed.**
3. The contact form reported success on network failure and never emailed the store. → **H8, H9 fixed.**
4. The live catalog still contains demo/placeholder content (`Rs. 49.99` perfumes, `BLue Wave`, `PURLE QUDH`, duplicate `Posh Perfumes`). → **Code fixed (D1/D2), live data cleanup still required.**
5. Product pages showed unrelated “What’s Inside” content and unrelated Unsplash gallery images. → **D3, D4 fixed.**
6. Homepage “Best Sellers” / “Special Offers” tabs did nothing; search “no results” text was visibly double-escaped. → **H2, H3 fixed.**
7. Broken/incomplete links and content: empty top-bar phone `href`, 302 on `/order-tracking/`, soft 404s returning HTTP 200, footer copyright missing `©`/year/brand, “Everyday” hours with no times. → **H5, H6, H7, H16, H17, S3 fixed.**

### 2.3 What changed at a glance

- **Checkout & orders:** server-side cart validation and pricing, real coupon validation, honeypot + rate limits + nonces, personalization captured end-to-end, cart preserved until the customer clears it, no order recorded if WhatsApp cannot open.
- **Forms:** contact form validates, stores, and emails the store, with a non-JS POST fallback; review form has a non-JS POST fallback; newsletter actually subscribes (stored in WP option + admin email) and the promised `GIFT20` code is a real server-side coupon.
- **Content & branding:** US defaults replaced with Nepal contact details (with legacy-value normalization), local banner image replaces all Unsplash URLs, “What’s Inside” is product/category aware, theme metadata and `screenshot.png` rebuilt, unused files deleted, demo seeding disabled.
- **UX/a11y:** 44 px mobile tap targets, accessible names on icon buttons, non-JS fallbacks, reduced-motion handling, filter-preserving canonical pagination, real empty states.
- **SEO/perf:** per-page meta/OG/Twitter/canonical, real favicon, preconnect to Google Fonts, feeds disabled, duplicate `navigation.js` enqueue removed, RTL stylesheet generator + lint config.

---

## 3. Environment & Verification Method

**Theme source (baseline)**
- Downloaded all **77 remote theme files** from production over FTP into the local theme folder.
- Remote theme root: `/home/hashtagweb/web/giftlandnepal.com/public_html/wp-content/themes/giftland-thm`.
- Download completed with **0 errors**.

**Live testing (baseline)**
- Pages inspected: `/`, `/shop/`, `/shop/page/2/`, `/shop/page/3/`, `/product/blue-oud/`, `/personalize/`, `/cart/`, `/wishlist/`, `/about/`, `/contact/`, `/my-account/`, `/order-tracking/`, `/shop/does-not-exist/`, filtered/search URLs.
- Browser session: **no JavaScript console errors**, **no failed network requests**, **no horizontal overflow at 800 px width**.
- HTML/text fetch used for bulk verification (spaced requests to avoid rate limiting).
- **Not executed live:** contact form, review form and order submission (to avoid spamming the store). Those findings come from direct code review and are labelled “Code review” in the register.
- The in-app browser disconnected partway through the session; remaining interaction tests must be repeated after deployment.

**Fix-pass verification (local, 21 December 2026)**
- No PHP binary or Node runtime was available on the local machine; no live staging environment was available.
- All fixes were applied to the local theme source only (not uploaded).
- Checks that **were** run:
  - JavaScript syntax check of `assets/js/main.js` and the inline cart `<script>` using JavaScriptCore `new Function(...)` — **passed**.
  - JSON validity of `package.json`, `.stylelintrc.json`, `.vscode/sftp.json` — **passed**.
  - PHP structural check (Ruby tokenizer-style balance check for braces/parentheses/brackets across all theme PHP files) — **passed** (not a substitute for `php -l`; run `php -l` on staging/host before or after upload).
  - RTL generator re-run and checksum comparison of `style-rtl.css` and `assets/css/style-rtl.css` — **consistent**.
  - Repository grep checks: zero `unsplash` references outside `audit/`; zero legacy US copy (`+1 (800) 443-8526`, `Evergreen`, `concierge@giftland.com`, `EST` in user-facing strings) outside normalizer logic; zero `product-details` demo links in product/suggestion cards.
- Checks that **must still be run live**: all items in §8.2.

**Theme files reviewed**
`functions.php`, `header.php`, `footer.php`, `front-page.php`, `index.php`, `page-*.php`, `single-*.php`, `archive*.php`, `search.php`, `404.php`, `comments.php`, `assets/js/main.js`, `assets/css/style.css`, `style.css`, `inc/page-routes.php`, `inc/customizer.php`, all `inc/cpt/*.php`, `inc/template-tags.php`, `inc/template-functions.php`, and all `template-parts/section/*.php`.

---

## 4. Issue Register

> **How to read:** “Location” is the original (baseline) location of the issue. “Resolution” describes the fix applied in local source (21 Dec 2026). **Fixed** = applied locally, live verification pending (see §8.2).

### 4.1 Critical — Security & Data Integrity

| ID | Issue (baseline) | Location | Live confirmed | Status | Resolution |
|---|---|---|---|---|---|
| **C1** | Order total and item summary trusted from hidden client inputs; `giftland_ajax_submit_order()` saved `order_total` / `order_items` without recomputing prices, quantities, stock or coupon validity. | `inc/cpt/cart.php:234-311`; `template-parts/section/cart.php:202-203` | Code review | **Fixed** | Added `giftland_build_order_from_cart()` in `inc/cpt/cart.php`: each item must be a published `giftland_product` / `giftland_personalized` post, price is read from `_giftland_price` on the server, quantity clamped 1–99, coupon validated server-side, totals recomputed. Order meta now stores server-calculated subtotal/discount/shipping/total/summary/items JSON. Client-supplied totals are ignored; checkout form sends only product IDs, quantities, personalization and coupon code. |
| **C2** | Coupon `GIFT20` hardcoded in JavaScript (20% off in browser only) and never validated server-side; newsletter promised the same code. | `template-parts/section/cart.php:216-235`; `assets/js/main.js:548-585` | Yes | **Fixed** | Coupon definitions moved to `giftland_get_coupons()` / `giftland_get_coupon()` / `giftland_get_coupon_discount()` in `inc/security.php` (GIFT20 = 20% off, filterable). New nonce-protected, rate-limited AJAX endpoint `giftland_validate_coupon` in `inc/cpt/cart.php` is the single source of truth. `applyGiftCoupon()` only asks the server and uses the returned rate; order creation re-validates and recomputes the discount. Newsletter copy now refers to a real coupon. |
| **C3** | Checkout cleared the cart and recorded the order **before** WhatsApp confirmation; cart lost if WhatsApp cancelled/blocked or AJAX failed. | `template-parts/section/cart.php:250-321` | Code review | **Fixed** | `handleGiftCheckout()` no longer clears localStorage or hides the modal. WhatsApp is opened synchronously inside the submit gesture; if popups are blocked the handler stops **before** recording any order and tells the customer the cart is saved. On AJAX failure a clear error toast is shown and the cart remains. On success the order is stored as `Pending` and the toast says the cart is still saved; the customer clears it manually when ready. Removed the dead `clearGiftlandCartUI()` helper. |
| **C4** | No rate limiting/abuse protection on public AJAX endpoints (`giftland_submit_order`, `giftland_submit_contact`, `giftland_submit_review`); contact had no validation/limit; reviews relied on honeypot + duplicate-email only. | `inc/cpt/contact.php:186-211`; `inc/cpt/cart.php:234-311`; `inc/cpt/reviews.php:393+` | Code review | **Fixed** | Added `giftland_rate_limit()`, `giftland_rate_limit_error()`, `giftland_is_spam_submission()` and client-IP helper in `inc/security.php`. Applied limits: submit_order 10/hour, submit_contact 5/10 min, submit_review 5/15 min, newsletter 5/10 min, validate_coupon 30/10 min, track_order 12/10 min. Every endpoint verifies a nonce and has a honeypot `company` field. Contact validates required fields, email format and max length (5,000 chars) server-side. |
| **C5** | Stored XSS / HTML injection: cart, wishlist and toast HTML built with unescaped `localStorage` values via `innerHTML` / `insertAdjacentHTML`, including `href` attributes. | `assets/js/main.js:487-525`, `698-756`, `633-665` | Code review | **Fixed** | Added `escapeGiftlandHtml()`, `safeGiftlandUrl()` and `giftlandJsEscape()` in `assets/js/main.js`. All cart rows, wishlist rows/cards, quick-view fields and toast title/message now pass through escaping; URLs are restricted to safe schemes; toast icon class is sanitized; inline handlers use escaped IDs. Placeholder image is a 1px GIF data URI, so no attacker-controlled URL can be injected into `src`/`href`. |
| **C6** | Plaintext FTP credentials stored in `.vscode/sftp.json`; config claimed SFTP but used port 21 (plain FTP). | `.vscode/sftp.json` | Code review | **In progress** | Local config sanitized: `"password": ""`, `"interactiveAuth": true`, `"uploadOnSave": false`, `"port": 22`, protocol `sftp`; `audit` and `tools` added to `ignore`. **Manual step still required:** the previously exposed password for user `hashtagweb` must be rotated on the host and SSH/SFTP on port 22 confirmed. Do not reuse the old password. |
| **C7** | `giftland_auto_create_theme_pages()` ran on every `init`, permanently deleted any post with slug `hello-world`, and re-checked/re-inserted pages on every request. | `inc/page-routes.php:57-128` | Code review | **Fixed** | Runs only on `after_switch_theme` and `admin_init` and exits immediately once option `giftland_default_pages_version` equals `1.1`. The `hello-world` deletion was removed entirely. Existing pages keep their template unless it is empty/default; rewrite rules flush only when a page is actually created. |

### 4.2 High — Confirmed Functional Bugs

| ID | Issue (baseline) | Location | Live confirmed | Status | Resolution |
|---|---|---|---|---|---|
| **H1** | Quick-view modal shipped `<img src="">`, so every page requested the page URL as an image. | `footer.php:100`; `assets/js/main.js:405-420` | Yes | **Fixed** | Quick-view `<img>` now defaults to a 1px GIF data URI placeholder with explicit `width`/`height`, `loading="lazy"`, `decoding="async"`; JS only assigns a real product image when a valid URL exists, otherwise keeps the placeholder. |
| **H2** | Homepage “Best Sellers” and “Special Offers” tabs did nothing: `/shop?filter=bestseller` and `/shop?filter=sale` were ignored, so all products showed. | `front-page.php:265-268`; `template-parts/section/shop.php:14-22` | Yes | **Fixed** | `template-parts/section/shop.php` now reads `filter` (`bestseller` matches `_giftland_badge` LIKE `best`, `popular` or `trending`; `sale` matches `sale` or `offer`), applies it to the product query, preserves it in filter URLs and shows the active filter. |
| **H3** | Search “no results” message rendered literal `&ldquo;` / `&rdquo;` because entities were passed through `esc_html()`. | `template-parts/section/shop.php:456`, `465` | Yes | **Fixed** | The message no longer passes HTML entities through `esc_html()`; plain text and the filter summary are escaped once. |
| **H4** | `/personalize/` rendered fake pagination (`2`, `3`, `›`) with `href="#"` even when there was only one page. | `template-parts/section/personalize.php:382-401` | Yes | **Fixed** | Pagination is rendered with `paginate_links()` only when the real query has more than one page; no `href="#"` links remain. |
| **H5** | `/order-tracking/` 302-redirected to `/shop/` even though `page-order-tracking.php` existed; template unreachable, no order tracking. | `inc/page-routes.php:175-184`; `page-order-tracking.php` | Yes | **Fixed** | `order-tracking` (and `my-account`) added to theme page definitions and fallback routes. `page-order-tracking.php` and `page-my-account.php` exist with an order lookup form backed by nonce-protected, rate-limited `giftland_track_order` AJAX (order number + checkout email; returns status, total, items and order date only when both match). |
| **H6** | Soft 404s: `giftland_fallback_theme_routes()` matched only the first URL segment, so `/shop/does-not-exist/`, `/about/foo`, `/contact/xyz` returned HTTP 200 with parent-page content. | `inc/page-routes.php:131-172` | Yes (`/shop/does-not-exist/` → 200) | **Fixed** | Fallback recovery now requires **exactly one** URL segment matching a known theme route slug. Multi-segment paths fall through to WordPress and return a real 404. |
| **H7** | Top-bar “Help: 9843876498” link had empty `href` on live because the Customizer URL setting was saved empty. | `header.php:58-64` | Yes | **Fixed** | Header resolves the phone through `giftland_resolve_contact_phone()` and builds `giftland_phone_tel_url()` (`tel:+977…`) whenever the saved URL is empty or still points to the legacy US number. Link also has an `aria-label`. |
| **H8** | Contact form `.catch()` treated network/server failure as success, reset the form and showed “Message Sent!”. | `template-parts/section/contact.php:292-300` | Code review | **Fixed** | `handleContactSubmission()` only shows success when `response.ok` and `success === true`; on network error or server error it shows an error alert, keeps the entered values and does not reset the form. |
| **H9** | Contact form never emailed the store; it only stored a `contact_inquiry` post. | `inc/cpt/contact.php:186-211` | Code review | **Fixed** | New `giftland_process_contact_submission()` validates, stores the inquiry + meta, and sends `wp_mail()` to the admin email (filterable via `giftland_contact_notification_email`) with `Reply-To` set to the sender. Used by both the AJAX endpoint and the non-JS POST handler. |
| **H10** | Newsletter form was fake: inline `onsubmit` only showed a toast; nothing stored or sent, despite promising 20% off. | `front-page.php:435-460` | Yes | **Fixed** | Homepage form is now `.gl-newsletter-form` with `action` to `admin-ajax.php`, nonce, honeypot and hidden `action=giftland_subscribe_newsletter`. Endpoint in `inc/cpt/contact.php` validates email, de-duplicates, stores in option `giftland_newsletter_subscribers`, emails admin, and returns success/error. JS shows inline feedback (`role="status"`). The promised `GIFT20` code is a real server-side coupon. |
| **H11** | Product personalization fields (“Recipient’s Name”, “Greeting Card Message”, “Ribbon Style”) were never captured into cart, WhatsApp message or order. | `template-parts/section/product.php`; `assets/js/main.js:300-345`; `template-parts/section/cart.php:270-296` | Code review | **Fixed** | Product page fields are captured via scoped selectors (`#recipientNameInput`, `#giftMessageInput`, `input[name="ribbonColor"]:checked`) with labels, `maxlength` and local examples (Sita Sharma). `addToCart()` stores `personalization {recipient, message, ribbon}`; cart rows display it; the WhatsApp message includes tag/card/ribbon lines; the server sanitizes and stores it in `_order_items_json`, `_order_items_summary` and the admin email. |
| **H12** | Wishlist “Share Wishlist” copied only the page URL; recipient saw an empty wishlist because items live in `localStorage`. | `assets/js/main.js:833-851` | Code review | **Fixed** | `encodeWishlistShare()` packs saved items into `?wl=<base64url(JSON)>`; the receiving page (`initWishlistPageLogic()`) detects `wl`, imports up to 60 items into localStorage, syncs buttons and removes the query param with `history.replaceState`. Share falls back to copying the URL if clipboard API is unavailable. Wishlist remains device-local unless a share link is opened. |
| **H13** | Deal countdown reset to “5 days + 14 hours from now” on every page load when no target was set, and stayed at `00:00:00:00` after expiry. | `assets/js/main.js:35-79`; `inc/customizer.php:643-644` | Code review | **Fixed** | Deal banner outputs `data-deal-section data-target-date="…"` from the Customizer (empty by default). JS shows the countdown only when a valid target exists; when the target passes it hides the deal section instead of showing zeros. No fabricated “5 days” default. |
| **H14** | Three conflicting shipping promises: “free over 5 within the country”, “FREE across Nepal”, cart `Rs. 9.99` under `Rs. 75`. | `template-parts/section/cart.php`; `assets/js/main.js:547-553`; `template-parts/section/product.php`; `front-page.php` perks | Yes (copy) | **Fixed** | One policy: **FREE delivery across Nepal on all orders**. `giftland_calculate_shipping()` returns `0` by default (filterable), `giftland_get_shipping_label()` returns “Free delivery across Nepal”. Cart summary, WhatsApp message, product tab, homepage perks/hero and customizer defaults all use free-delivery copy. Threshold/demo fees removed. |
| **H15** | `giftland_get_product_price()` silently returned placeholder `Rs. 49.99` when `_giftland_price` was missing, hiding missing-price errors. | `inc/cpt/product.php:731-737` | Yes | **Fixed** | Missing price now returns an empty string instead of the fake `Rs. 49.99`; `giftland_admin_notice_missing_prices()` shows a WP Admin notice listing published products without a price (cached in a transient), and the server-side order builder rejects any cart item that has no `_giftland_price` with a clear message so such an item cannot be ordered at a fabricated price. Note: cards still render an add-to-cart button for a price-less product; checkout will show the “does not have a valid price” error until the admin sets a price. |
| **H16** | Contact/phone formatting: `tel:9843876498` lacked `+977`; help card said “live chat … 9am–9pm EST” (no live chat, wrong timezone); address `Hetauda-4,parijatpath` missing space and description. | `template-parts/section/contact.php:44-46`, `105-135` | Yes | **Fixed** | `giftland_phone_tel_url()` produces `tel:+977…`, `giftland_format_phone_display()` formats display. Help copy goes through `giftland_resolve_help_copy()` (replaces legacy “live chat”/EST with WhatsApp, 9 AM – 7 PM NPT). Address normalizes to “Hetauda-4, Parijat Path, Makwanpur, Nepal” and the card has a description. Defaults in `inc/customizer.php` updated. |
| **H17** | Footer copyright was “All rights reserved. Developed with ❤️ by Hashtag Web Solutions” — no `©`, year or brand; hours read only “Everyday” with no times. | `footer.php:68-80` | Yes | **Fixed** | Footer builds `© <current year> <brand>. All rights reserved.` (keeping the Hashtag Web Solutions credit when previously configured); Customizer default is `© {year} GiftLand Boutique. All rights reserved.` Hours pass through `giftland_normalize_footer_hours()`, which appends `· 9:00 AM – 7:00 PM NPT` when no time is present and converts EST→NPT. |

### 4.3 Content, Catalog & Branding

| ID | Issue (baseline) | Location | Status | Resolution |
|---|---|---|---|---|
| **D1** | Placeholder catalog data live: perfumes at `Rs. 49.99` / `Rs. 54.99`; inconsistent names (`BLue Wave`, `PURLE QUDH`, duplicate `Posh Perfumes`, lowercase `cake`, duplicate `Cake`). | Live catalog | **In progress** | Auto-seeding of demo products/collections disabled in `inc/cpt/shop.php` and `inc/cpt/personalize.php` (init hooks commented out, demo stock image URLs stripped) so a fresh install no longer inserts placeholder items. **Remaining manual step:** edit/delete the existing live demo products and prices in WP Admin → Gift Products (or via WP-CLI/database) — theme code does not touch existing content. |
| **D2** | Perfumes `MESSITIO` and `CHOCOLATE MUSK` categorized as “Gifts” instead of “Premium Perfume”. | Live product pages | **In progress** | Code no longer seeds demo categories. **Remaining manual step:** reassign these two products to “Premium Perfume” in WP Admin. |
| **D3** | Every product showed generic hamper “What’s Inside” content (soy candle, Swiss pralines, dried flowers, gift box) unrelated to perfumes. | `template-parts/section/product.php:201-270` | **Fixed** | “What’s Inside” uses product meta `_giftland_whats_inside` / `_giftland_whatsinside` when set; otherwise builds category-aware generic items (e.g., perfume category gets fragrance-relevant items). Hamper candle/praline boilerplate removed. |
| **D4** | Product galleries appended unrelated Unsplash stock images when a product lacked gallery images (Blue Oud showed candle/spa photos as “View 2/3/4”). | `template-parts/section/product.php` gallery block | **Fixed** | Gallery uses only the product’s featured image + real gallery attachments; no external/Unsplash fallbacks remain in theme code. Placeholder data-URI is shown only when no image exists. |
| **D5** | Theme shipped US defaults: `+1 (800) 443-8526`, NY address, `concierge@giftland.com`, EST hours, `tel:+18004438526`. | `header.php`; `footer.php`; `template-parts/section/contact.php`; `inc/customizer.php`; `inc/cpt/contact.php` | **Fixed** | Defaults replaced with Nepal details (`9843876498`, `hello@giftland.com.np`, Hetauda address, 9 AM – 7 PM NPT). Legacy saved values are normalized at render by `giftland_resolve_contact_phone/email/address/help_copy` and `giftland_normalize_contact_copy` in `inc/security.php`. Header, footer, contact template and Customizer all use the resolvers/defaults. |
| **D6** | Theme metadata unfinished (`Theme URI: underscrores.me`, `Author: Underscores.me`, `Description: Description`, `Tested up to: 5.4`, `Requires PHP: 5.6`); `screenshot.png` 264 bytes. | `style.css:1-20`; `screenshot.png` | **Fixed** | `style.css` header updated: Theme Name “GiftLand Nepal”, Theme URI/Author URI `https://giftlandnepal.com/`, Author “Hashtag Web Solutions”, real description, Version 1.1.0, Requires at least 6.0, Tested up to 6.7, Requires PHP 7.4. `screenshot.png` regenerated as a branded 1200×900 PNG (18,552 bytes). |
| **D7** | Leftover/unused files: empty `debug-diag.php`; duplicate `frontpage.php`. | Theme root | **Fixed** | Both files deleted from the theme. |
| **D8** | Contact form placeholders US-centric (`John Doe`, `+1 (555) 000-0000`). | `template-parts/section/contact.php:145-165` | **Fixed** | Placeholders localized: `e.g. Sita Sharma`, `you@example.com`, `+977 98XXXXXXXX`. Checkout and personalization fields use Nepal-appropriate examples too. |
| **D9** | Brand capitalization inconsistent (“Giftland” vs “GiftLand”). | Header, footer, content | **Fixed** | Added `giftland_site_brand()` helper (normalizes `giftland` → `GiftLand`); footer copyright/OG site name use it; theme metadata, headings and defaults standardised to “GiftLand”. |
| **D10** | Fallback/suggested product cards linked to the generic `/product-details` demo page instead of real products. | `front-page.php:371`; `shop.php:536`; `personalize.php:361`; `product.php:490` | **Fixed** | Demo fallback cards removed from homepage; shop/personalize/product no-result states link to WhatsApp/shop instead; wishlist suggestions query real published products with real permalinks. `/product-details` remains only as an explicit page route template, not as a product-card fallback. |
| **D11** | No customer account/order-history area (`/my-account/` → 404); orders WhatsApp-only. Confirm whether intended. | Live `/my-account/` | **Fixed** | Added `/order-tracking/` and `/my-account/` page templates and routes. Since checkout is guest/WhatsApp-based, the account page is a guest hub with order lookup by order number + checkout email; AJAX returns order number, status, total, items and date only when order number + checkout email match. Real WP user accounts remain an optional business decision (not required for guest flow). |

### 4.4 UI / UX / Accessibility / Responsive

| ID | Issue (baseline) | Location | Status | Resolution |
|---|---|---|---|---|
| **U1** | Mobile typography and tap targets too small: badges `0.62rem`, ratings `0.68rem`, action buttons `30×30 px`. | `assets/css/style.css:2485-2660` | **Fixed** | Mobile media queries raise badge/rating font sizes and enforce minimum 44×44 px targets on icon buttons, quantity controls and filter pills; base mobile font sizes increased. RTL stylesheets regenerated to match. |
| **U2** | Icon-only buttons lack accessible names (quick view, wishlist, remove, quantity +/- rely on `title` only); active filters lack `aria-current`. | `shop.php:404-424`; `footer.php:100-140`; `wishlist.php`; `front-page.php` | **Fixed** | Added `aria-label` to quick view, wishlist, remove, quantity +/-, carousel controls, modals and share/clear actions; active shop filters, breadcrumbs and carousel indicators now expose `aria-current`; decorative icons marked `aria-hidden="true"`. |
| **U3** | Fake/broken controls: personalize pagination `href="#"`, newsletter no-op, homepage tabs no-op, review form `novalidate` with no non-JS action, contact form JS-only. | Multiple templates | **Fixed** | Personalize pagination is real; newsletter is functional; homepage filter tabs/links now filter the shop; review form has `method="post"` with `gl_review_submit` + `template_redirect` handler and `?review_status=` notices; contact form has `method="post"` with `gl_contact_submit` + server-side handler and `?contact_status=` notices. |
| **U4** | Toasts injected raw strings; “Move All Wishlist to Cart” fired one toast per item plus a summary and force-redirected after 1 s. | `assets/js/main.js:633-665`, `808-830` | **Fixed** | Toast title/message are escaped via `escapeGiftlandHtml()`, icon class sanitized; move-all adds items with `{ silent: true }`, shows a single summary toast and no longer force-redirects. |
| **U5** | Wishlist suggested products were simply the latest 4 products, unrelated to saved items; wishlist device-local with no sync/account. | `template-parts/section/wishlist.php:103-112` | **Fixed** | Suggestions come from real published products; `prioritizeWishlistSuggestions()` re-orders them so items matching the saved items’ categories appear first. Sharing now transfers the list via the encoded `?wl=` link (see H12); ongoing cross-device sync would require accounts (not implemented, noted for client). |
| **U6** | Quick-view modal offered only “Add to Cart” — no product link / “view full details” CTA. | `footer.php:100-140` | **Fixed** | Quick-view modal now includes a “View Full Details” link to the product page (and keeps Add to Cart + quantity controls). Modal title/image/link are populated safely from data attributes. |
| **U7** | Low-contrast combinations: white text on translucent badge over banner images, `.text-white-50` subtitles over hero scrim on bright slides. | `wishlist.php` header; `front-page.php` hero | **Fixed** | Hero/deal scrim strengthened; `.text-white-50` subtitles on shop/contact/personalize/order-tracking banners replaced with full-opacity white; wishlist header badge switched to solid white background with dark-red text. |
| **U8** | No `prefers-reduced-motion` handling for the auto-advancing hero carousel (5 s interval) or transitions. | `front-page.php:47-57`; `assets/css/style.css` | **Fixed** | CSS `@media (prefers-reduced-motion: reduce)` disables animations/transitions/smooth scrolling; `initReducedMotion()` in `main.js` stops carousels auto-cycling (`data-bs-interval="false"` + pause) when the user prefers reduced motion. |
| **U9** | Top-bar phone hidden on mobile (`d-none d-md-flex`), removing tap-to-call from the header. | `header.php:52-68` | **Fixed** | Top-bar phone container is always visible; the phone number is a `tel:+977…` link with a descriptive `aria-label`, so it is tappable to call on mobile. |
| **U10** | Contact details inconsistent: contact page `hello@giftland.com.np` vs theme default `concierge@giftland.com`; WhatsApp footer link had no prefilled text. | `footer.php`; contact template | **Fixed** | Email defaults/rendering harmonized on `hello@giftland.com.np`; legacy `concierge@giftland.com` is replaced by the resolver. Footer address/email now pass through resolvers too. Footer, header, cart and product WhatsApp links include prefilled context text from `giftland_get_whatsapp_url()` / JS helper. |
| **U11** | Shop filters reset other active filters; pluralization hack appended/stripped “s” and could produce invalid slugs. | `template-parts/section/shop.php:96-137` | **Fixed** | Replaced the pluralization hack with a `$build_filter_url` closure that preserves all other active filters (`category`, `recipient`, `occasion`, `budget`, `filter`, `s`). Taxonomy filters use exact `tax_query` terms. |
| **U12** | “Showing X of Y” fallback hardcoded `9 of 36`. | `template-parts/section/shop.php:320` | **Fixed** | Summary text uses the actual shown count and `$shop_query->found_posts` from the executed query; no hardcoded numbers. |
| **U13** | Pagination/filter URL inconsistency: `/shop/?occasion=birthday&paged=2` did not paginate; canonical form `/shop/page/2/?occasion=birthday`; combined filters unverified. | `template-parts/section/shop.php:558-575` | **Fixed** | Shop reads both `paged` query var and `?paged=` and passes `paged` to `WP_Query`; `paginate_links()` base is the pretty `/shop/page/%#%/` form with active filter args preserved, while `?paged=` still resolves correctly. |

### 4.5 SEO / Performance / Maintainability

| ID | Issue (baseline) | Location | Status | Resolution |
|---|---|---|---|---|
| **S1** | Hardcoded global meta description and keywords on every page; no per-page meta, Open Graph, Twitter cards or canonical tags. | `header.php:7-8` | **Fixed** | Hardcoded meta removed from `header.php`. `giftland_output_meta_tags()` in `functions.php` outputs per-page description (home hero subtitle, shop/about/contact-specific, singular excerpt/content), canonical, Open Graph (type/title/description/url/site_name/image from featured image or logo) and Twitter card tags. |
| **S2** | Emoji data-URI favicon (`🎁`) hardcoded; no apple-touch-icon. | `header.php:11` | **Fixed** | `giftland_favicon_fallback()` outputs icon from WordPress Site Icon if set, otherwise custom logo (including apple-touch-icon), otherwise local `assets/img/favicon.svg` (branded gift icon). |
| **S3** | Soft 404s return HTTP 200 (duplicate content, crawl waste). | `inc/page-routes.php:131-172` | **Fixed** | See H6: fallback only recovers exact single-segment theme routes; sub-paths return real 404. |
| **S4** | About page content hardcoded in template (ignored page editor) with Unsplash stock photo; many homepage strings hardcoded. | `template-parts/section/about.php`; `front-page.php` | **Fixed** | `about.php` now renders the page editor content (`the_content()`) and featured image when present; falls back to an editor-managed story layout with the local banner image. Homepage section headings, badges, buttons, hero, deal, perks, newsletter and testimonials are wired to Customizer `theme_mods`; only small template microcopy/empty-state text remains in code. |
| **S5** | Mixed remote Unsplash images and local uploads; many images lacked `width`/`height`; large `w=1920` hero images caused CLS and slow loads. | Templates across theme | **Fixed** | All Unsplash URLs removed from theme source. Default hero/deal/about image is local `assets/images/dashain-banner.jpg` (recompressed from 901 KB to ~282 KB at JPEG quality 70). Template images include `width`/`height`, `loading="lazy"` and `decoding="async"` where appropriate; quick-view image uses a tiny data-URI placeholder. Hero slides 2–5 default to empty (opt-in via Customizer), avoiding oversized hidden images. |
| **S6** | `style-rtl.css` static copy with no RTL generation workflow; lint configs minimal. | `style-rtl.css`; `.eslintrc`; `.stylelintrc.json` | **Fixed** | Added `tools/generate-rtl.rb` (directional property/value mirroring) and `npm run compile:rtl`; regenerated `style-rtl.css` and `assets/css/style-rtl.css` and verified they match generator output. `.stylelintrc.json` and `.eslintrc` extended with WordPress configs, ignore lists and globals; `package.json` metadata/version updated, lint scripts added. `tools/` is excluded from SFTP sync. |
| **S7** | Google Fonts loaded render-blocking without `preconnect`. | `functions.php:193-200` | **Fixed** | `giftland_resource_hints()` adds `preconnect` hints for `https://fonts.googleapis.com` and `https://fonts.gstatic.com` (crossorigin). |
| **S8** | RSS feeds (`/feed/`, `/comments/feed/`, `/shop/feed/`) exposed on a catalog site. | WordPress defaults | **Fixed** | `feed_links` and `feed_links_extra` removed from `wp_head`; `giftland_disable_feeds()` redirects any feed request with a 301 to the home page. |
| **S9** | `js/navigation.js` enqueued on every page even though `main.js` already implements mobile menu handling. | `functions.php:243-252` | **Fixed** | Duplicate `navigation.js` enqueue removed; `main.js` (enqueued with Bootstrap bundle) is the single source of mobile navigation handling. |

---

## 5. Detailed Evidence

### 5.1 Live URL test results (baseline audit, before fixes)

| URL | Result | Notes |
|---|---|---|
| `/` | 200 | No console/network errors |
| `/about/` | 200 | Title “About Us – Giftland” |
| `/shop/` | 200 | Title “Gift Products – Giftland” |
| `/shop/page/2/` | 200 | Pagination works |
| `/shop/page/3/` | 200 | Pagination works |
| `/cart/` | 200 | Cart renders empty state |
| `/contact/` | 200 | Top-bar phone `href=""`; help copy “EST” |
| `/wishlist/` | 200 | Wishlist renders empty state |
| `/personalize/` | 200 | Fake pagination links `href="#"` |
| `/product-details/` | 200 | Demo page |
| `/product/blue-oud/` | 200 | Generic “What’s Inside”; unrelated Unsplash gallery |
| `/my-account/` | **404** | No account area |
| `/order-tracking/` | **302 → `/shop/`** | Template unreachable |
| `/shop/does-not-exist/` | **200** | Soft 404; renders shop content |
| `/shop/?s=zzzznonsense` | 200 | Renders literal `&ldquo;zzzznonsense&rdquo;` |
| `/shop?filter=bestseller` | 200 | Filter ignored; all products shown |
| `/shop?filter=sale` | 200 | Filter ignored; all products shown |
| `/shop/?occasion=birthday&paged=2` | 200 | Not canonical; use `/shop/page/2/?occasion=birthday` |

### 5.2 Live content still showing placeholders at audit time

- All perfume products: `Rs. 49.99` (some `Rs. 54.99` old price) — **needs admin data cleanup (D1)**.
- Product names: `BLue Wave`, `PURLE QUDH`, `Posh Perfumes` (duplicate), `cake` and `Cake` (duplicate) — **needs admin data cleanup (D1)**.
- Blue Oud gallery: `IMG_4472` plus three unrelated Unsplash images — **template fixed (D4)**; existing media library attachments may need removal in WP Admin if they were uploaded as product gallery images.
- Blue Oud “What’s Inside”: soy candle, Swiss pralines, dried flower posy, rigid gift box — **template fixed (D3)**; if `_giftland_whats_inside` meta was saved for a product, edit it in WP Admin.
- Footer copyright/hours — **template fixed (H17)**.
- Contact help card EST/live chat copy — **resolver fixed (H16)**.
- Contact address spacing — **normalizer fixed (H16)**.
- Top bar `href=""` — **header fixed (H7)**.

### 5.3 Checkout flow — baseline behaviour (v1.0)

1. Customer fills checkout modal (`customer_name`, `customer_phone`, `customer_email`, `delivery_city`, `customer_address`, `gift_message`).
2. `handleGiftCheckout()` built a WhatsApp message from **client-side** cart data and total.
3. It opened WhatsApp in a new window.
4. It immediately POSTed hidden `order_total` / `order_items` to `admin-ajax.php`.
5. It immediately cleared `localStorage` cart and hid the modal.
6. Order saved as `Pending`; admin email attempted via `wp_mail()`.

**Risks (baseline):** unverified totals, orders recorded even if WhatsApp cancelled, no retry/error handling, cart lost before confirmation.

### 5.4 Checkout flow — after fixes (v1.1)

1. Customer fills the same checkout modal (fields unchanged, now labelled with `for`/`id`).
2. `handleGiftCheckout()` validates the form, builds hidden `order_cart_json` containing only item IDs, quantities and personalization, and sets `hiddenCouponCode` from the server-validated coupon.
3. WhatsApp is opened synchronously in the submit gesture with a message built from the current cart (including personalization, coupon, free delivery). **If the popup is blocked, the handler stops and no order is recorded.**
4. Only after WhatsApp opens, the form (nonce, honeypot, customer fields, cart JSON, coupon) is POSTed to `giftland_submit_order`.
5. Server: verifies nonce, rate limit, honeypot; validates customer fields; rebuilds the order from database prices with `giftland_build_order_from_cart()` (including coupon and shipping); stores order + meta and emails admin. Returns order number.
6. UI: success toast shows the order number and states the cart is still saved; on any error an error toast is shown and the cart/modal remain untouched.
7. Cart is only cleared when the customer clicks “Clear Cart”. Order status is `Pending` until the store confirms via WhatsApp.
8. Optional `/order-tracking/` and `/my-account/` pages let the customer look up status using order number + checkout email.

### 5.5 Contact & review forms — after fixes

- **Contact:** AJAX endpoint `giftland_submit_contact` (nonce, rate limit 5/10 min, honeypot) and non-JS fallback (`gl_contact_submit` + `template_redirect`) both call `giftland_process_contact_submission()`: validates name/email/message/max length, stores `contact_inquiry` + meta, sends `wp_mail()` to admin with `Reply-To`. Template shows `?contact_status=success|error` notice for non-JS; JS shows success only on real success and keeps values on error.
- **Review:** AJAX endpoint and non-JS fallback (`gl_review_submit`, `review_status` query arg) share `giftland_process_review_submission()`; rate limit 5/15 min + honeypot + duplicate check; pending moderation + admin email unchanged.
- **Newsletter:** `giftland_subscribe_newsletter` AJAX (nonce, rate limit 5/10 min, honeypot) validates email, stores in `giftland_newsletter_subscribers` option, notifies admin, de-duplicates.

---

## 6. Recommended Fix Order (baseline plan — all code items addressed)

1. **Security & money (C1–C7):** server-side order validation/recalculation, real coupon logic, remove client-trusted totals, rate limiting on all AJAX endpoints, escape all `innerHTML`/toast output, rotate FTP credentials and switch to real SFTP/SSH, remove destructive `hello-world` deletion. → **Done in code; C6 rotation pending.**
2. **Checkout reliability (H8, H9, C3):** do not clear cart until confirmation; handle AJAX errors; send contact notification email; show failure states. → **Done.**
3. **Confirmed live bugs (H1–H7, H16, H17):** quick-view image, homepage filter tabs, double-escaped search text, fake personalize pagination, soft 404s, top-bar `tel:` link, contact phone/timezone copy, footer copyright/hours. → **Done.**
4. **Feature gaps (H10–H14):** capture personalization fields, real newsletter, wishlist sharing, countdown target date, one shipping policy. → **Done.**
5. **Content QA (D1–D11):** clean catalog names/categories/prices, per-product descriptions/galleries/“What’s Inside”, replace US defaults, fix theme metadata/screenshot, remove unused files. → **Code done; D1/D2 live catalog cleanup pending.**
6. **UX/accessibility (U1–U13):** aria-labels, mobile font/tap sizes, non-JS fallbacks, reduced motion, filter UX, pagination URLs. → **Done.**
7. **SEO/performance (S1–S9):** per-page meta/OG, real favicon, optimized local images with dimensions, font preconnect, remove duplicate scripts/feeds, RTL/lint workflow. → **Done.**

---

## 7. Fix Log

### 7.1 Change history by issue

| Date | Issue ID(s) | Change made | Files changed | Verified |
|---|---|---|---|---|
| 2026-12-21 | C1, C3, H11, H14 (server side) | Added `giftland_build_order_from_cart()`, server-side pricing/validation, personalization storage, coupon re-validation, free shipping, admin email summary; order summary meta. | `inc/cpt/cart.php` | Code review + PHP balance check; live pending |
| 2026-12-21 | C2, C4, C6, D5, H14, H16, H17, U10 | New shared helpers: rate limiter, spam check, client IP, phone normalization/tel URL, contact resolvers, coupon definitions/discounts, free shipping label, brand helper, footer hours/address/copy normalizers. | `inc/security.php` (new) | Code review + PHP balance check; live pending |
| 2026-12-21 | C3, C1, C2, H14, U2, U7 | Cart template: checkout handler no longer clears cart; aborts when WhatsApp popup blocked; error handling; hidden cart JSON; dynamic coupon label; labelled fields; free-shipping copy; summary label. Removed dead clear-cart UI helper. | `template-parts/section/cart.php` | JS syntax check + PHP balance check; live pending |
| 2026-12-21 | C4, H8, H9, H10, U3 | Contact/newsletter backend: shared contact processor with validation, storage, `wp_mail()`, non-JS POST handler; newsletter subscribe endpoint with option storage + admin email; rate limits + honeypot. | `inc/cpt/contact.php` | Code review + PHP balance check; live pending |
| 2026-12-21 | H8, H9, U3, U10, D8, H16 | Contact template: non-JS `method`/`action`, `gl_contact_submit`, status notices, localized placeholders, resolver usage. | `template-parts/section/contact.php` | PHP balance check; live pending |
| 2026-12-21 | C4, U3 | Reviews: rate limit on review submission; added non-JS POST fallback via `gl_review_submit` and `template_redirect` handler. | `inc/cpt/reviews.php` | Code review + PHP balance check; live pending |
| 2026-12-21 | H15 | Missing product price returns empty instead of `Rs. 49.99`; admin notice lists products missing a price (transient cache). | `inc/cpt/product.php` | Code review + PHP balance check; live pending |
| 2026-12-21 | C7, H5, H6, S3, D11 | Page routing: versioned one-time page creation, removed `hello-world` deletion, exact single-segment fallback (real 404s for sub-paths), added `order-tracking` and `my-account` routes. | `inc/page-routes.php` | Code review + PHP balance check; live pending |
| 2026-12-21 | H5, D11 | Added order tracking page and guest account hub (order lookup form, nonce, accessible labels, no-JS informative fallback). | `page-order-tracking.php` (new), `page-my-account.php` (new) | PHP balance check; live pending |
| 2026-12-21 | C5, U4, U5, H12, H13, H1, H11, H2, U3 | Frontend JS: HTML/URL escaping helpers, safe toast rendering, safe cart/wishlist DOM, placeholder image, personalization capture, countdown target/expiry hide, reduced-motion carousel pause, newsletter AJAX handler with feedback, encoded wishlist share/import, category-prioritized suggestions, single move-all toast, quick-view product link/image safety. | `assets/js/main.js` | JavaScriptCore syntax check; live pending |
| 2026-12-21 | H7, H16, U2, U9 | Header: resolver-based top-bar phone + `tel:+977` URL and aria-label; visible on mobile; removed hardcoded meta/favicon. | `header.php` | PHP balance check; live pending |
| 2026-12-21 | H17, U10, U2, H1, U6 | Footer: resolver-based address/email, copyright with `©`/year/brand, hours normalizer, prefilled WhatsApp links, accessible social links, quick-view placeholder image + “View Full Details” link. | `footer.php` | PHP balance check; live pending |
| 2026-12-21 | H1, H2, H3, H4, H6, H10, H13, H14, D10, U2, U3, U7, U11, U12, U13 | Shop section: real `filter=bestseller|sale` queries, filter-preserving URL builder, exact taxonomy queries, no pluralization hack, real counts, real empty states/fallback, canonical pagination supporting `?paged=`, aria-current/labels, plain-text no-results, white subtitle contrast. | `template-parts/section/shop.php` | PHP balance check; live pending |
| 2026-12-21 | H4, D10, U3, U7 | Personalize section: removed fake pagination and starter fallbacks, real pagination and placeholder handling. | `template-parts/section/personalize.php` | PHP balance check; live pending |
| 2026-12-21 | D3, D4, D10, H11, H14, H15, U2, U3 | Product section: category-aware “What’s Inside” meta, real gallery only, dynamic tabs, personalization labels/maxlength, aria labels, review form non-JS fallback + notices, related real products, no Unsplash/demo fallbacks, free-delivery tab. | `template-parts/section/product.php` | PHP balance check; live pending |
| 2026-12-21 | U5, U6, U7, U2, D10 | Wishlist section: suggestions from real products, readable badge contrast, accessible buttons, shared-list/import copy, real product links. | `template-parts/section/wishlist.php` | PHP balance check; live pending |
| 2026-12-21 | H10, H13, H14, S4, U3, U7, D10, D3 | Homepage: functional newsletter form (nonce/honeypot/feedback), deal countdown data hooks, local hero banner defaults (slides 2–5 empty), free-delivery copy, image dimensions/lazy loading, honest checkout/fallback copy, removed demo cards, deal banner defaults de-demoed. | `front-page.php` | PHP balance check; live pending |
| 2026-12-21 | S4, D4, S5 | About section rewritten to render page editor content + featured image, fallback local banner image. | `template-parts/section/about.php` | PHP balance check; live pending |
| 2026-12-21 | S1, S2, S7, S8, S9, H15 (assets) | Functions: per-page meta/OG/Twitter/canonical, favicon fallback, font preconnect, feed removal/redirect, removed duplicate `navigation.js`. | `functions.php`, `assets/img/favicon.svg` (new) | PHP balance check; live pending |
| 2026-12-21 | D5, D6, D9, H13, H14, H16, H17, S4 | Customizer: Nepal contact defaults/address/email/hours/copyright, local hero/deal defaults, removed US/EST/PayPal copy, local testimonials, countdown target default empty, free-delivery perks. | `inc/customizer.php` | PHP balance check; live pending |
| 2026-12-21 | D1, D2, D4, S5 | Disabled auto-seeding of demo products/collections; removed Unsplash stock URLs and demo stock images from seed data. | `inc/cpt/shop.php`, `inc/cpt/personalize.php` | PHP balance check; live pending (existing live data cleanup still manual) |
| 2026-12-21 | D6 | Theme metadata updated to GiftLand Nepal v1.1.0; regenerated branded `screenshot.png` (1200×900). | `style.css`, `screenshot.png` | Metadata text + image dimensions checked |
| 2026-12-21 | D7 | Deleted unused `debug-diag.php` and duplicate `frontpage.php`. | (deleted) | File existence check |
| 2026-12-21 | U1, U7, U8, U9 | CSS: 44 px mobile targets/font sizes, stronger hero scrim, white subtitle text, reduced-motion media query. | `assets/css/style.css` | CSS diff + RTL regeneration check |
| 2026-12-21 | S6 | RTL generator and lint tooling: `tools/generate-rtl.rb`, regenerated RTL stylesheets, npm script, expanded stylelint/eslint configs and package metadata. | `tools/generate-rtl.rb` (new), `style-rtl.css`, `assets/css/style-rtl.css`, `package.json`, `.stylelintrc.json`, `.eslintrc` | Generator re-run checksums match; JSON parse passes |
| 2026-12-21 | S5 | Recompressed local banner image (901 KB → ~282 KB, quality 70) used as default hero/deal/about image. | `assets/images/dashain-banner.jpg` | File size check; visually checked |
| 2026-12-21 | C6 | Sanitized SFTP config: empty password, interactive auth, no upload on save, port 22, `audit`/`tools` ignored. | `.vscode/sftp.json` | JSON parse passes; **host password rotation still required** |
| 2026-12-21 | C6 | Audit kept out of theme deploy scope; documented deployment/rotation steps. | `audit/AUDIT-REPORT.md` (this file) | SFTP ignore includes `audit` |

### 7.2 Files added

- `inc/security.php`
- `page-order-tracking.php`
- `page-my-account.php`
- `assets/img/favicon.svg`
- `tools/generate-rtl.rb`

### 7.3 Files deleted

- `debug-diag.php`
- `frontpage.php`

---

## 8. Post-Fix Verification

### 8.1 Completed locally (21 Dec 2026)

- [x] JavaScript syntax check of `assets/js/main.js` via JavaScriptCore (`new Function(...)`).
- [x] JavaScript syntax check of the inline `<script>` blocks from `template-parts/section/cart.php`, `page-order-tracking.php` and `page-my-account.php` after replacing PHP echoes with placeholder strings.
- [x] JSON validation: `package.json`, `.stylelintrc.json`, `.vscode/sftp.json`.
- [x] PHP structural balance check across all theme PHP files (Ruby tokenizer check) — all files balanced.
- [x] RTL stylesheet consistency: re-running `ruby tools/generate-rtl.rb` produced identical checksums for `style-rtl.css` and `assets/css/style-rtl.css`.
- [x] Grep checks: no `unsplash` references outside `audit/`; no legacy US defaults in user-facing code outside normalizer logic; no `/product-details` demo links in product cards/suggestions; no `text-white-50` in custom templates; no hardcoded `9 of 36`; no fake `href="#"` pagination in personalize.
- [x] Static code review of all 57 register items against the changed files.
- [x] `screenshot.png` generated (1200×900) and visually inspected; banner image recompressed and inspected.

**Not verifiable locally:** PHP runtime lint (`php -l`), WordPress runtime behaviour, browser/DOM interaction, AJAX endpoints, emails, live HTTP status codes. No PHP/Node runtime and no staging environment were available in this workspace.

### 8.2 To verify on staging/live after upload (checklist — pending)

#### Checkout
- [ ] Add product to cart → cart badge and totals correct.
- [ ] Change quantity → subtotal and total recalculate; delivery shows FREE.
- [ ] Apply `GIFT20` → 20% discount applied server-side; apply invalid coupon → clear error.
- [ ] Tamper with hidden cart JSON / coupon via DevTools → server recomputes correct prices or rejects invalid items/coupon.
- [ ] Submit checkout → WhatsApp opens with correct items/total/personalization; order appears in WP admin as Pending.
- [ ] Block popups and submit → no order recorded; cart preserved; clear message shown.
- [ ] Cancel WhatsApp / simulate network failure → cart remains saved; no false success; error toast shown.
- [ ] Personalization fields appear in cart row, WhatsApp message and order details in WP admin.
- [ ] Order lookup on `/order-tracking/` and `/my-account/` works with order number + checkout email; wrong email returns no order.

#### Contact
- [ ] Submit valid message → success message, inquiry stored in WP Admin, **email received by store** (check `wp_mail` delivery/SMTP logs).
- [ ] Submit with server/network failure → error message shown, form values kept, no false success.
- [ ] Spam/rate-limit test → submissions throttled after limit.
- [ ] Disable JS → form still submits via POST and shows success/error notice.

#### Reviews & newsletter
- [ ] Submit review (JS and non-JS) → pending in WP Admin, admin email received.
- [ ] Duplicate email/product → blocked with message.
- [ ] Bot honeypot/rate-limit test → blocked.
- [ ] Newsletter signup → stored in `giftland_newsletter_subscribers` option, admin email received, duplicate email handled; `GIFT20` works at cart.

#### Shop / search / filters
- [ ] `/shop?filter=bestseller` and `/shop?filter=sale` show filtered results and active filter label.
- [ ] Search no-results message shows plain text correctly (no `&ldquo;`).
- [ ] Category + occasion + recipient + budget + search filters combine correctly and persist when changing one filter.
- [ ] Pagination preserves active filters; `/shop/page/2/?occasion=birthday` and `/shop/?occasion=birthday&paged=2` both resolve.
- [ ] `Showing X of Y` matches actual results.
- [ ] `/shop/does-not-exist/`, `/about/foo`, `/contact/xyz` return real 404 status.
- [ ] `/order-tracking/` and `/my-account/` return 200 (not 302/404).

#### Wishlist
- [ ] Add/remove/move-all works; one summary toast on move-all; badges stay in sync.
- [ ] Share wishlist link opens with the same items on another browser/device and cleans `?wl=` from the URL.
- [ ] Suggested products are real products, with matching categories surfaced first.
- [ ] Empty state and mobile card layout correct.

#### Content / UI / accessibility
- [ ] Live catalog prices, names and categories corrected in WP Admin (D1/D2).
- [ ] Product pages show product-specific “What’s Inside” and only real gallery images.
- [ ] No placeholder/demo text or images remain on live pages (review saved Customizer values too).
- [ ] Footer shows `© <year> GiftLand`, full hours, correct address/email.
- [ ] Contact phone is `tel:+977…` and dialable on mobile; top-bar phone visible on mobile.
- [ ] No fake pagination/newsletter/tab controls.
- [ ] Mobile: text legible, tap targets ≥ 44 px, no horizontal overflow.
- [ ] Keyboard navigation and screen-reader labels work for icon buttons; quick-view has “View Full Details” link.
- [ ] Reduced-motion preference stops hero carousel auto-rotation.
- [ ] Homepage hero/deal/about use local image or chosen custom images; deal countdown hidden when no target date set and section hides after expiry.

#### SEO / performance
- [ ] Unique title/meta description per page; canonical, OG and Twitter tags present in page source.
- [ ] Real favicon and apple-touch-icon present; no emoji favicon.
- [ ] Images have dimensions and are locally optimized.
- [ ] No 200-status soft 404s; feeds redirect.
- [ ] Google Fonts preconnect present in `<head>`; no duplicate `navigation.js` script tag.
- [ ] Lighthouse/PSI spot check for regressions (mobile + desktop).

#### Operational
- [ ] `php -l` (or `wp-cli`/host lint) run on all changed PHP files before/after upload.
- [ ] WordPress permalinks flushed after upload (Settings → Permalinks → Save Changes).
- [ ] Page caches/CDN purged; test in incognito/logged-out browser.
- [ ] Admin email delivery confirmed (orders, contact, reviews, newsletter).
- [ ] Exposed hosting password rotated (C6).

---

## 9. Deployment & Security Notes

### 9.1 Required manual actions before/after deployment

1. **Rotate the hosting password (C6).** The previous `.vscode/sftp.json` contained a plaintext password for user `hashtagweb` on `107.172.75.241`. Change it on the host, confirm SSH/SFTP is reachable on port 22 (the sanitized config uses `port: 22`, `interactiveAuth: true`, empty password), and never commit/sync credentials.
2. **Clean existing live catalog data (D1/D2).** Edit prices/names/duplicates in WP Admin → Gift Products and move `MESSITIO` and `CHOCOLATE MUSK` to the “Premium Perfume” category; delete any demo products that are not real. Remove unrelated stock images from Blue Oud’s gallery if they were saved as attachments/meta.
3. **Review saved Customizer values.** Legacy values in the database are normalized for phone/email/address/help copy/hours at render time, but saved hero slide images (slides 2–5), deal banner copy/images and testimonials may still contain old content. Check Appearance → Customize → Homepage Hero / Deal / Testimonials / Footer and update or clear them if needed (slides 2–5 default to empty when never saved).
4. **Backup first.** Take a database + file backup before deploying theme changes.
5. **Deploy.** Upload the theme excluding `audit/`, `tools/`, `.vscode/`, `node_modules/` (and `.DS_Store`). `.vscode/sftp.json` ignores `audit`, `tools`, `.vscode`, `.git`, `node_modules`, `.DS_Store`.
6. **Flush caches & permalinks.** After upload, visit Settings → Permalinks → Save Changes (or `wp rewrite flush`), purge any page/object/CDN cache, and re-test the URLs in §5.1 and §8.2.
7. **Email deliverability.** Confirm the host sends `wp_mail()` (orders, contact, reviews, newsletter) and consider an SMTP plugin if mail lands in spam.

### 9.2 Security notes

- **Do not upload `audit/AUDIT-REPORT.md` to the public theme directory.** It is kept in `audit/` and excluded from SFTP sync. Verify it is not publicly reachable after any manual upload.
- Rotate the exposed FTP password and move to SFTP/SSH keys on port 22. Remove credentials from any shared/copied workspace.
- `tools/generate-rtl.rb` is also excluded from SFTP (development only).
- Test fixes on staging first if available.
- Coupons are filterable via `giftland_coupons` and can be extended with fixed or percentage definitions in `inc/security.php`.

---

## 10. Sign-off

| Role | Name | Date | Signature/Notes |
|---|---|---|---|
| Developer |  |  | Implemented fixes in local theme source (v1.1) |
| Reviewer |  |  |  |
| Client |  |  |  |

**Remaining blockers to “Verified” status:** live deployment + §8.2 checklist, password rotation (C6), live catalog cleanup (D1/D2).

**Document history**

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-21 | OpenCode audit | Initial baseline issue register (57 items) |
| 1.1 | 2026-12-21 | OpenCode fix pass | Added Resolution column and statuses; 54 items Fixed (pending live verification), 3 In progress (C6 manual credential rotation, D1/D2 live catalog cleanup); added Fix Log, static verification results, deployment/manual actions, sign-off notes |
