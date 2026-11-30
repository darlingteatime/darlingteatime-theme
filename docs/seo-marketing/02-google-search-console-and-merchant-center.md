# 02 — Google Search Console & Google Merchant Center

## Why This Matters

- **Google Search Console (GSC)** tells you exactly which queries bring shoppers to `darlingteatime.com`, which pages are indexed, and whether Core Web Vitals or mobile usability issues are holding rankings back.
- **Google Merchant Center (GMC)** unlocks **Free Listings in Google Shopping**—putting your product photos, prices, and store name directly in Google's Shopping tab and image/search carousels at zero ad spend.

---

## Part A: Google Search Console Setup

1. Go to [Google Search Console](https://search.google.com/search-console) and add a **Domain property** (`darlingteatime.com`).
2. Verify ownership via DNS `TXT` record at your domain registrar/Cloudflare.
3. Submit your XML sitemap URL (e.g., `sitemap_index.xml` or `wp-sitemap.xml`) under **Indexing → Sitemaps**.
4. Use **URL Inspection** on:
   - `https://darlingteatime.com/`
   - `https://darlingteatime.com/shop/`
   - Your top 3–5 best-selling products and `/product/custom-project/`
5. Check **Experience → Core Web Vitals** and **Shopping → Product snippets** weekly for warnings (e.g., missing `brand`, `gtin`/`mpn`, or `aggregateRating`).

### Bonus: Bing Webmaster Tools
- Create an account on [Bing Webmaster Tools](https://www.bing.com/webmasters) and **import directly from Google Search Console** (takes ~2 minutes). Bing powers DuckDuckGo, Yahoo, and Copilot Shopping search results.

---

## Part B: Google Merchant Center (Free Product Listings)

1. Install the official **Google for WooCommerce** (formerly Google Listings & Ads) plugin—or connect a clean product feed plugin.
2. Create/link a **Google Merchant Center** account and verify/claim `https://darlingteatime.com`.
3. Configure shipping & return policies in Merchant Center to match your **Shipping Options** and **FAQ** pages:
   - Accurate shipping rates/thresholds prevent feed disapprovals.
   - Clearly mark handmade/made-to-order handling times.
4. Set product identifiers properly for handmade goods:
   - Set `identifier_exists` to `false` (no UPC/GTIN/EAN required for custom handmade crafts).
   - Set **Brand** to `Darling Teatime`.
   - Map Google Product Categories accurately (e.g., `Apparel & Accessories > Jewelry > Earrings`, `Apparel & Accessories > Clothing > Dresses`).
5. Ensure product images meet GMC rules:
   - No promotional text, watermarks, or borders overlaid on the main product photo.
   - Clear, well-lit photo of the actual item (at least 800×800px recommended).
