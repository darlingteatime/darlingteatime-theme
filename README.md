# darlingteatime-theme

A simple WordPress child theme extending Twenty Twenty-Five. Deployed to a Cloudways instance via git integration to `public_html/wp-content/themes/darlingteatime-theme/`.

---

## 🌐 Live Web Sandbox Preview (WebAssembly)

You can view, browse, and test this complete codebase live in your browser (no server or databases required!) using **WordPress Playground**:

👉 **[Launch Live Interactive Playground Preview](https://playground.wordpress.org/?blueprinturl=https://raw.githubusercontent.com/japek/darlingteatime-theme/main/blueprint.json)**

*This link will instantly spin up a secure in-browser sandbox, install WooCommerce, download and activate this theme branch, programmatically seed all 25 products with custom tea placeholders, and open directly to your `/shop/` page!*

---

## 🚀 Local Development Coordinates

When running the environment locally, use the following details:

| Resource | URL | Credentials |
| :--- | :--- | :--- |
| **Local WordPress Site** | `http://localhost:8888` | *View front-page & shop* |
| **WordPress Admin Dashboard** | `http://localhost:8888/wp-admin` | Username: **`admin`** <br> Password: **`password`** |
| **WordPress Test Site** | `http://localhost:8889` | *Used for automated testing* |

---

## 🛠️ Local Management Commands

Run these commands inside your **Ubuntu WSL terminal** (ensure you are in the project folder `~/Github/darlingteatime-theme`):

### 1. Start the Environment
```bash
npm run env:start
```
*Spins up the Docker containers natively inside WSL. Any code changes you make are instantly visible in your browser.*

### 2. Stop the Environment
```bash
npm run env:stop
```
*Stops the active containers without destroying your database.*

### 3. Re-Import / Seed Sample Data
```bash
npm run env:seed
```
*Resets theme/plugin states and programmatically pulls WooCommerce's sample product CSV (25 items including teas, mugs, clothing, etc.) directly into your local database using the custom script located in `bin/seed-products.php`.*

### 4. Run WP-CLI Commands
```bash
npm run env:cli -- <command>
# Example: List active plugins
npm run env:cli -- plugin list
```

### 5. Clean Database & Reset
```bash
npm run env:clean
```
*Resets the environment completely back to a fresh state (warning: destroys local database content).*

---

## 📝 Troubleshooting & Optimization Notes

- **Blazing Fast I/O:** By running this project directly inside Ubuntu (`~/Github/...`) rather than the Windows filesystem, you completely bypass the slow Windows-to-Linux translation layer. Response times are reduced from seconds to **~0.6s**!
- **VS Code Integration:** To edit code natively inside WSL with zero latency, open your Ubuntu terminal, navigate to this directory, and type:
  ```bash
  code .
  ```
  This will open VS Code on Windows but run its background server inside WSL, giving you native file access and smooth editing.
- **Docker Compose v5 Workaround:** `wp-env` stores its generated Compose files in `~/wp-env/<project-hash>/` (for this repo: `~/wp-env/26470388b34edbe84d57a8098048e588/`). With Docker Compose v5.x, `npm run env:start` may start only the `mysql` container and skip `wordpress` and `cli`. If `http://localhost:8888` does not respond or `npm run env:cli` reports `service "cli" is not running`, start the remaining containers directly:
  ```bash
  docker compose -f ~/wp-env/26470388b34edbe84d57a8098048e588/docker-compose.yml up -d wordpress cli
  ```

---

## 🔄 Keeping Local in Sync with `https://darlingteatime.com/` (Avoiding Drift)

1. **Keep Theme Changes in Files, Not the Site Editor DB:**
   Because `darlingteatime-theme` is a block theme (child of `twentytwentyfive`), edits made in **Appearance → Editor** (Site Editor) are saved to the WordPress database (`wp_template`, `wp_template_part`, `wp_navigation`, `wp_global_styles`) and override theme files on disk. Always commit layout, pattern, and style changes in `templates/`, `patterns/`, `theme.json`, `style.css`, and `blocks/` rather than leaving unexported Site Editor customizations on production.
2. **Match WordPress & WooCommerce Versions:**
   - **Production stack:** WordPress `7.1.5`, WooCommerce `11.3.1`, plus production-only plugins `breeze` (Cloudways cache) and `woocommerce-square` (Square payments/POS).
   - `.wp-env.json` uses `"core": null` and `woocommerce.zip`. If your cached local WooCommerce falls behind production, refresh it (e.g. `npx wp-env start --update` or `npm run env:cli -- wp wc update` after updating the plugin directory) and recreate the containers so the updated plugin mount is picked up.
3. **Align Site Identity & Expected Content Differences:**
   - Set the local site title and tagline to match production after a clean reset:
     ```bash
     npm run env:cli -- wp option update blogname "Darling Teatime"
     npm run env:cli -- wp option update blogdescription "Making the world more kawaii and colorful one piece at a time!"
     ```
   - `npm run env:seed` populates 25 WooCommerce sample products with a placeholder image (`bin/placeholder.png`), whereas production has live catalog items, hierarchical Shop category navigation (`Jewelry`, `Clothing`, etc.), and live pages/posts (`About`, `FAQ`, `Shipping Options`, `Shop Launch!`).