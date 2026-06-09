# Luminary SEO, AI Discoverability, and Installable App Report

## Implemented

- Public pages expose page titles, descriptions, canonical URLs, Open Graph, Twitter card metadata, and JSON-LD structured data.
- Private app and guest/auth layouts emit `noindex, nofollow, noarchive`.
- Root discovery files exist:
  - `/robots.txt`
  - `/sitemap.xml`
  - `/llms.txt`
  - `/llms-full.txt`
  - `/ai.txt`
- AI-readable files summarize the public product surface, preferred sources, public/private route policy, and verification capability.
- Public trust pages now cover implementation, API integrations, compliance, data retention, support, and status readiness.
- Web responses include browser security headers for content sniffing protection, frame protection, referrer control, opener policy, and restricted browser permissions.
- Luminary is installable from the browser through:
  - `/site.webmanifest`
  - `/sw.js`
  - app icons in `/icons`
  - install buttons on public pages and verification screen
  - offline fallback at `/offline.html`

## Public URLs Intended For Indexing

- `/`
- `/about`
- `/services`
- `/how-it-works`
- `/implementation`
- `/api-integrations`
- `/compliance`
- `/data-retention`
- `/security`
- `/verify`
- `/support`
- `/status`
- `/faq`
- `/contact`
- `/privacy`
- `/terms`

## Private URLs Excluded From Indexing

- `/dashboard`
- `/profile`
- `/super-admin`
- `/regulator`
- `/manufacturer`
- `/pharmacy`
- auth and password reset routes

## Launch Checklist

- Replace `https://luminary.health` in static discovery files if the final production domain is different.
- Set `APP_URL` to the final HTTPS domain before deployment.
- Submit `/sitemap.xml` in Google Search Console and Bing Webmaster Tools.
- Verify `/llms.txt`, `/llms-full.txt`, and `/ai.txt` return 200 after deployment.
- Test the browser install prompt on Chrome desktop, Android Chrome, Edge, and Safari Add to Home Screen.
- Verify QR camera scanning works on HTTPS production; browsers generally block camera access on non-secure origins except localhost.

## Validation Commands

- `php artisan view:cache`
- `npm run build`
- `./vendor/bin/pint --test`
- `php artisan test --filter=PublicPagesTest`
- `composer test`
