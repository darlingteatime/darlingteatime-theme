# 01 — WordPress SEO Plugin, Sitemaps & WooCommerce Product Schema

## Why This Matters

While `darlingteatime-theme` can output baseline `Organization` and `WebSite` JSON-LD schema and Open Graph fallbacks, WooCommerce product pages need rich **Product** structured data (price, currency, availability, SKU, aggregateRating/reviews), canonical URLs, XML sitemaps, and per-page meta title/description editing. A dedicated, lightweight SEO plugin handles all of this cleanly without bloating the theme.

## Recommended Plugin Choice

1. **The SEO Framework (TSF)** *(Recommended for speed & zero bloat)*
   - Extremely fast, no upsell clutter, clean UI, and automatic Open Graph + Twitter Cards + XML sitemap.
   - Pair with WooCommerce's built-in product structured data (or TSF's Extension Manager for deeper WooCommerce schema).
2. **Rank Math SEO** *(Alternative if you want built-in 404 monitor, redirects, and rich WooCommerce schema UI)*
   - Includes a dedicated WooCommerce module out of the box, breadcrumb blocks, and Google Search Console integration.
   - Disable unused modules (e.g., Role Manager, News Sitemap, Video Sitemap) to keep overhead low.

> **Avoid:** Running multiple SEO plugins at once (they will output duplicate `<title>`, canonical, and JSON-LD tags).

## Configuration Checklist

### 1. XML Sitemaps
- Enable XML sitemaps (usually `/sitemap_index.xml` or `/wp-sitemap.xml`).
- **Include:** Posts, Pages, Products (`product`), Product Categories (`product_cat`).
- **Exclude (`noindex`):**
  - Cart (`/cart/`), Checkout (`/checkout/`), My Account (`/my-account/`).
  - Product tags (`product_tag`) if you only have a few items per tag (prevents thin-content indexing).
  - Internal search results (`?s=...`).
  - Attachment pages (redirect attachment URLs to the parent post/product or the image itself).

### 2. Title & Meta Description Templates
Set clean defaults so new products and posts are automatically well-formatted:
- **Homepage:** `Darling Teatime | Handmade Kawaii Jewelry, Clothing & Custom Crafts`
  - Meta description: `Making the world more kawaii and colorful one piece at a time! Shop handmade jewelry, dresses, bloomers, crochet, 3D-printed accessories, and custom projects.`
- **Products:** `%%title%% | Darling Teatime`
- **Product Categories:** `%%term_title%% — Handmade Kawaii %%term_title%% | Darling Teatime`
- **Blog Posts:** `%%title%% | Darling Teatime Blog`

### 3. Permalinks & Canonicals
- Verify **Settings → Permalinks** uses clean URLs (e.g., `/%postname%/` for posts and `/product/%product_cat%/` or `/product/` for products). Do **not** change existing live product URLs without setting up 301 redirects first.
- Verify every page has a self-referencing `<link rel="canonical" ...>` tag.

### 4. Validation
After configuring:
1. Open `https://darlingteatime.com/sitemap_index.xml` (or `/wp-sitemap.xml`) in an incognito browser to confirm it loads with HTTP 200 and lists products/categories.
2. Test a live product URL in Google's **Rich Results Test** (`https://search.google.com/test/rich-results`) and confirm `Product` (with `offers`, `price`, `availability`) and `Organization` / `WebSite` validate with zero errors.
