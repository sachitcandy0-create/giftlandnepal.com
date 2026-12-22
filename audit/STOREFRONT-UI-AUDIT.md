# GiftLand Nepal storefront audit

## Issues fixed in the theme

| Area | Finding | Change |
| --- | --- | --- |
| Product photography | Fixed-height image frames cropped tall and wide photos. Extra gallery URLs entered on separate lines were read as one URL. Products without a featured image could show a blank frame. | Center the full photo in a responsive frame. Show the featured photo first, followed by the saved legacy image and additional gallery images. Read both commas and line breaks, discard duplicates and use a visible fallback when no photo loads. |
| Gallery controls | Clickable containers relied on inline scripts and exposed the selected photo only through a visual border. | Use keyboard-accessible thumbnail links with a visible focus indicator and a programmatic current state. Without JavaScript, each thumbnail opens its image. |
| Product details | The legacy details page could present a generic product when the catalog was empty. Long prices, badges and titles could crowd narrow layouts. | Show an empty state when there are no products, and let product details and purchase controls wrap. |
| Colors and icons | Homepage actions used bright blue while other purchase actions used rose. Bootstrap styling and repeated hex values led to inconsistent colors. Breadcrumbs on light pages had poor contrast. | Standardize shared surfaces, links and controls on GiftLand’s existing rose and slate palette. Keep colors with a specific meaning for stock, offers and WhatsApp. Use the bundled Bootstrap Icons for the updated controls. |
| Header and catalog | Wide logos and desktop controls competed for space. Narrow product grids, sorting controls and empty states could leave too little room for their contents. | Constrain logos, move the CTA into the mobile menu, allow controls to wrap and use one product card per row below 360 CSS pixels on the main grids. |
| Cart | The desktop table forced horizontal scrolling on smaller viewports. A missing image could produce a broken thumbnail. Legacy cleanup could discard a whole cart or wishlist after a text match. | Stack cart details below 1200 CSS pixels, preserve table relationships, use labelled quantity buttons and handle missing image URLs. Remove the obsolete cleanup to preserve saved lists. |
| Quick View and stock | The details link led to the shop, the previous price stayed hidden and stock was always advertised as available. Some listings allowed adding unavailable items. | Link to the selected product, show the previous price when present, display the product’s actual stock status and disable adding out-of-stock products. Newly saved wishlist items also retain the stock state from the listing or detail page. |

## Verification completed locally

- PHP syntax passed for all 51 PHP files. The main JavaScript passed a syntax check in JavaScriptCore. All 70 Bootstrap icon names referenced by the storefront templates and main script exist in the bundled stylesheet.
- Four PHP gallery cases passed with WordPress calls stubbed, covering featured-photo priority, legacy image URLs, mixed separators, duplicates and missing images.
- A Chromium fixture using the theme styles and scripts passed at 320, 375, 768, 1024, 1280 and 1440 CSS pixels. Checks covered horizontal overflow in the sample layouts, portrait image fitting, switching gallery photos, recovery from a failed photo, and the Quick View link, price and stock state.

## Remaining verification

- The local workspace contains the theme source. The catalog database, live media and store configuration were unavailable for this pass. Verify the homepage, shop, personalization, product pages, wishlist, cart, contact and order tracking in a running WordPress installation, including mobile Safari and Android Chrome.
- Check live products with wide, tall and missing images. If an uploaded photo already crops the product, has large empty margins or frames it off-center, replace it or choose a better featured photo in WordPress.
- Verify contact, review, newsletter and checkout submissions with staging test data. This pass made no production changes and placed no orders.
- The prior audit contains outstanding hosting and catalog tasks that require access outside this theme workspace. See [the previous website audit](AUDIT-REPORT.md).
