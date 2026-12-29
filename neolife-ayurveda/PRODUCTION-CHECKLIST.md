# NeoLives Mart Enterprise Ayurveda — Production Launch Checklist (v2.27.0)

Run through this short list before opening live customer traffic:

1. **Theme & Caches**
   - Upload `neolife-ayurveda.zip` (or `Neolife-ayush.zip` for flat-root hosts) under **Appearance → Themes → Add New → Upload Theme** and replace the previous version.
   - Purge all caches (LiteSpeed / WP Rocket / WP Super Cache / Cloudflare / browser cache).
   - Exclude these dynamic URLs from page caching: `/cart/`, `/checkout/`, `/my-account/`, `/?add-to-cart=*`, `/wp-admin/*`.

2. **HTTPS & Security**
   - Confirm `https://neolivesmart.store` forces SSL/TLS with valid certificate and **WordPress Address / Site Address** both use `https://`.
   - Keep WordPress core, WooCommerce, Razorpay, Shiprocket, and SMTP plugins updated.
   - Verify **Appearance → Customize → Brand & Theme Protection** has your authorized domain configured.

3. **Payments (Razorpay)**
   - Enter **Live Key ID** & **Live Key Secret** in **WooCommerce → Settings → Payments → Razorpay** and configure the webhook URL.
   - Place one small live test order (UPI/Card) and verify order confirmation email + refund flow.

4. **Shipping & Live PIN Check (Shiprocket)**
   - Connect your Shiprocket API user credentials in **Appearance → Shiprocket PIN Check** (and official Shiprocket plugin if used for label generation).
   - Test a serviceable and non-serviceable 6-digit Indian PIN code on Header, Product Page, and Cart.
   - Confirm Shiprocket/AST tracking AWB displays automatically inside the Order Details and Thank You tracking card.

5. **Transactional Email (SMTP)**
   - Configure **WP Mail SMTP** or **FluentSMTP** with your domain SPF/DKIM/DMARC records so order confirmation and tracking emails never hit spam.

6. **Catalog & Legal Verification**
   - Upload real photos for every medicine in **Products → Edit → Product Image** (the theme always displays your uploaded image first).
   - Verify prices, stock status, GST/tax settings, and real company details on all Legal & Policy pages.
