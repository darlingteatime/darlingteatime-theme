# 04 — Core Web Vitals & Media Optimization

## Why This Matters

Google uses **Core Web Vitals** (**LCP** < 2.5s, **INP** < 200ms, **CLS** < 0.1) as a ranking signal, and fast mobile pages directly increase e-commerce conversion rates.

---

## 1. Image Pipeline (Biggest Win for E-Commerce)

Product photography is usually 70–85% of a WooCommerce page's byte weight.
- **Format:** Serve **WebP** or **AVIF** for all product and blog images.
  - Cloudways + Breeze or an image plugin (e.g., **ShortPixel**, **Imagify**, or **Converter for Media**) can auto-convert existing JPEGs/PNGs to WebP/AVIF on upload.
- **Dimensions:** Don't upload 4000×4000px camera originals when the theme renders `woocommerce_thumbnail` or 1200px max product zoom. Resize originals to **1600px max width/height** before or on upload.
- **Aspect Ratio & CLS:** Ensure product images have explicit `width` and `height` attributes (WordPress `wp_get_attachment_image()` does this automatically) so layout doesn't shift while images load.

---

## 2. Fonts & CSS/JS Optimization

- **Self-host Google Fonts (`Lora` & `Playfair Display`):**
  - Instead of fetching CSS + font files from `fonts.googleapis.com` / `fonts.gstatic.com`, download the `.woff2` files into `assets/fonts/` in the theme and register them in `theme.json` under `settings.typography.fontFamilies[].fontFace`.
  - Benefits: eliminates external DNS/TLS handshake, removes render-blocking stylesheet, and prevents FOIT/FOUT layout shifts.
- **Evaluate `parent-style` in `functions.php`:**
  - `darlingteatime-theme` is a child of `twentytwentyfive` (a block theme). Confirm whether `twentytwentyfive/style.css` is needed at all on the frontend; if not, removing that enqueue saves an HTTP request.

---

## 3. Cloudways + Breeze Caching Settings

On your Cloudways production stack:
- **Breeze Page Cache:** Enabled for anonymous visitors (automatically bypassed for cart/checkout/logged-in users).
- **Gzip / Brotli Compression:** Enabled at the server/Nginx or Cloudflare level.
- **CSS/JS Minification:** Test enabling CSS/JS minification in Breeze, then verify:
  - Top Products Carousel autoscroll still works (`blocks/top-products-carousel/view.js`).
  - WooCommerce Mini-Cart and Checkout work cleanly.
- **Object Cache (Redis):** If available on your Cloudways plan, enable Redis object caching to speed up WooCommerce product queries and admin pages.

---

## 4. Verification Benchmarks

Run **Google PageSpeed Insights** (`https://pagespeed.web.dev/`) on:
1. `https://darlingteatime.com/` (Home)
2. `https://darlingteatime.com/shop/` (Shop archive)
3. A top-selling product page

Target **90+ Performance** and **95–100 SEO & Accessibility** on both Mobile and Desktop.
