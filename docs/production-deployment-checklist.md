# Luminary Production Deployment Checklist

## Domain and Environment

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Set `APP_URL` to the final HTTPS domain.
- Replace `https://luminary.health` in static discovery files if the final domain differs.
- Set `LUMINARY_PRODUCTION_DOMAIN`, `LUMINARY_MONITORING_URL`, and `LUMINARY_INCIDENT_REPORT_URL` for live status reporting.
- Use strong unique values for `APP_KEY`, database credentials, mail credentials, and integration secrets.
- Ensure HTTPS is enforced by the load balancer or web server.

## Database and Storage

- Run `php artisan migrate --force`.
- Run `php artisan luminary:backup --dry-run`.
- Run `php artisan luminary:backup` and confirm a manifest is written.
- Run `php artisan luminary:backup:verify` and archive the restore-drill evidence file.
- Run `php artisan luminary:backup:restore {manifest}` without `--force` to confirm the selected backup verifies before any real restore drill.
- Confirm database provider point-in-time recovery is configured where available.
- Confirm storage backups cover QR assets and public files.
- Confirm queue worker and scheduler logs are retained.

## Security

- Confirm security headers are present on public and staff pages.
- Confirm login throttling, contact throttling, and verification throttling are active.
- Enable two-factor authentication for privileged staff accounts.
- Review staff delegation and remove demo accounts that are not needed.
- Rotate default seeded passwords before launch.
- Confirm authenticated dashboards return `noindex` metadata.

## Public Discovery

- Check `/robots.txt`.
- Check `/sitemap.xml`.
- Check `/llms.txt`.
- Check `/llms-full.txt`.
- Check `/ai.txt`.
- Check `/openapi.yaml`.
- Check `/api/openapi.yaml`.
- Check `/status.json`.
- Submit the sitemap in Google Search Console and Bing Webmaster Tools.
- Verify Open Graph/Twitter previews for the homepage and verification page.

## API Integrations

- Issue production integration tokens with `php artisan luminary:api-token staff@example.com "Partner API" --ability=*`.
- For narrower tokens, use comma-separated abilities such as `--ability=drug-types:write,licenses:write,audit:read`.
- Confirm authenticated API requests return JSON under `/api/v1`.
- Confirm public verification is available at `/api/v1/verify/{uuid}`.
- Give integrators `/openapi.yaml` as the source contract.

## Application Function

- Verify contact form sends to the configured implementation mailbox.
- Verify public UUID search.
- Verify QR camera scanning on HTTPS.
- Verify printable verification certificate.
- Verify regulator organization creation.
- Verify license issuance.
- Verify manufacturer batch creation.
- Verify UUID/QR generation.
- Verify transfer to pharmacy.
- Verify pharmacy receiving, dispensing, and suspicious report.
- Verify recall status appears in public verification.
- Verify audit export CSV downloads.
- Run `php artisan luminary:performance-smoke --iterations=50`.
- Confirm the performance report p95 is under the target in `LUMINARY_VERIFICATION_P95_TARGET_MS`.

## Operations

- Configure monitoring for uptime, HTTP 5xx rate, queue failures, scheduler failures, mail failures, and verification spikes.
- Confirm `/status` and `/status.json` show live application checks.
- Configure the server cron entry: `* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1`.
- Start queue workers under a process monitor, for example `php artisan queue:work --tries=3 --timeout=90`.
- Confirm support severity ownership and escalation contacts.
- Run a restore drill before national or private network expansion.

## Release Verification Commands

- `php artisan view:cache`
- `npm run build`
- `./vendor/bin/pint --test`
- `php artisan test`
- `php artisan route:list`
- `php artisan luminary:backup --dry-run`
- `php artisan luminary:backup:verify`
- `php artisan luminary:backup:restore {manifest}` without `--force`
- `php artisan luminary:performance-smoke --iterations=25`

Keep the final deployment notes with the release SHA, migration result, build artifact timestamp, and smoke-test evidence.
