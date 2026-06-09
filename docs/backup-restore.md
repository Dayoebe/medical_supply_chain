# Luminary Backup and Restore Runbook

## Scope

Back up enough state to restore traceability, audit evidence, QR assets, public verification behavior, and staff access after infrastructure failure or operator error.

## What To Back Up

- Primary database, including users, roles, permissions, organizations, licenses, batches, medicine units, transfers, verification logs, recalls, suspicious reports, contact messages, and audit logs.
- `storage/app/public` QR assets and any uploaded operational files.
- Environment configuration excluding secrets in plain-text archives.
- Deployment release artifact or Git commit SHA.
- Queue, scheduler, and web server configuration.

## Recommended Schedule

- Database: automated daily full backup plus point-in-time recovery where the database provider supports it.
- Public storage: daily snapshot and after bulk QR generation jobs.
- Configuration: export on every production change.
- Restore drill: at least quarterly, and before major rollout phases.

Luminary schedules daily application-level database backups in `routes/console.php`. Production servers must run Laravel's scheduler every minute:

```bash
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

## Backup Procedure

1. Put the system in a controlled change window if a consistent logical dump is required.
2. Run `php artisan luminary:backup --dry-run` to confirm the configured disk, path, and table counts.
3. Run `php artisan luminary:backup` to capture the database backup and manifest.
4. Run `php artisan luminary:backup:verify` to verify checksum integrity and write restore-drill evidence.
5. Capture the database dump using the production database-native tool or provider snapshot if stricter RPO is required.
6. Snapshot `storage/app/public`.
7. Record the application release, PHP version, queue worker configuration, scheduler configuration, and `APP_URL`.
8. Store backups encrypted at rest in a restricted account.
9. Verify backup size, checksum, and restore readability in a non-production environment.

The application backup command supports:

```bash
php artisan luminary:backup
php artisan luminary:backup --dry-run
php artisan luminary:backup --path=backups/manual
php artisan luminary:backup:verify
php artisan luminary:backup:verify --manifest=backups/luminary-mysql-20260608-013000.manifest.json
php artisan luminary:backup:restore backups/luminary-mysql-20260608-013000.manifest.json
```

Configure backup behavior with:

- `LUMINARY_BACKUP_DISK`
- `LUMINARY_BACKUP_PATH`
- `LUMINARY_BACKUP_ENCRYPT`
- `LUMINARY_BACKUP_RETENTION_DAYS`
- `LUMINARY_BACKUP_SCHEDULE_TIME`

When `LUMINARY_BACKUP_ENCRYPT=true`, the application stores an encrypted backup payload and writes the manifest checksum for the encrypted file.

## Restore Procedure

1. Stop queue workers and scheduled jobs.
2. Back up the current broken state before replacing anything.
3. Restore the database into a staging database first.
4. Run sanity checks:
   - users and roles exist
   - organizations exist
   - active licenses exist
   - batches and medicine units exist
   - verification logs exist
   - audit logs exist
5. Restore public storage assets.
6. Point the app to the restored database only after staging checks pass.
7. Run migrations with `php artisan migrate --force`.
8. Rebuild caches with `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache`.
9. Restart queue workers and the scheduler.
10. Verify staff login, public verification, QR scan pages, audit export, and contact form.

The application command `php artisan luminary:backup:verify` does not overwrite production data. It verifies backup integrity and creates evidence under the configured backup path.

`php artisan luminary:backup:restore {manifest}` verifies the manifest and checksum, then stops without writing by default. To actually restore, an operator must pass `--force`. The command attempts a pre-restore backup first unless `--skip-current-backup` is passed after operator approval:

```bash
php artisan luminary:backup:restore backups/luminary-mysql-20260608-013000.manifest.json
php artisan luminary:backup:restore backups/luminary-mysql-20260608-013000.manifest.json --force
php artisan luminary:backup:restore backups/luminary-mysql-20260608-013000.manifest.json --force --skip-current-backup
```

Full restore into production must remain an operator-controlled procedure after staging validation.

## Post-Restore Evidence

Record:

- restore timestamp
- backup timestamp used
- operator
- reason for restore
- records verified
- issues found
- final decision to reopen production

Do not overwrite production with an unverified backup.
