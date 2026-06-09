# Luminary Medical Supply Intelligence

Laravel, Livewire, Alpine.js, Tailwind CSS, and MySQL implementation for a production-oriented medical supply traceability platform.

## Core Capabilities

- Public website pages for homepage, about, services, how it works, security, FAQ, contact, privacy, terms, and public verification.
- Regulator dashboard for organizations, drug types, licenses, recalls, transfers, verification logs, and audit history.
- Manufacturer dashboard for licensed batch creation, UUID medicine unit generation, QR code creation, stock tracking, and pharmacy transfers.
- Pharmacy dashboard for incoming transfer acceptance/rejection, stock verification, dispensing, and suspicious medicine reports.
- Public verification page at `/verify/{uuid}` with manual UUID search at `/verify`.
- Production-style contact form that stores messages in `contact_messages`.
- Spatie roles/permissions, Laravel policies, Spatie Activitylog, and blockchain-ready `event_hash` fields.

## Requirements

- PHP 8.2+
- Composer
- Node.js 20+
- MySQL or MariaDB

This local checkout is configured for XAMPP MariaDB through:

```bash
DB_SOCKET=/opt/lampp/var/mysql/mysql.sock
```

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
mysql --protocol=SOCKET --socket=/opt/lampp/var/mysql/mysql.sock -uroot -e "CREATE DATABASE IF NOT EXISTS medical_supply_chain CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open:

```text
http://127.0.0.1:8000/verify
```

## Demo Accounts

Seeded access accounts:

```text
super@admin.com / admin
regulator@example.com
manufacturer@example.com
pharmacy@example.com
```

The super admin account can create staff users and delegate regulator, manufacturer, pharmacy, or super-admin access.

## Contact Email Delivery

Public contact form submissions are stored in `contact_messages` and emailed to:

```bash
CONTACT_MAIL_TO="oyetoke.ebenezer@gmail.com"
```

The local default mailer is `MAIL_MAILER=log`, which writes emails to the Laravel log. For real delivery in production, configure `MAIL_MAILER` and the SMTP, Postmark, SES, or other provider credentials.

## Tests

The CLI PHP build in this environment does not include SQLite, so tests use a dedicated MySQL database:

```bash
mysql --protocol=SOCKET --socket=/opt/lampp/var/mysql/mysql.sock -uroot -e "CREATE DATABASE IF NOT EXISTS medical_supply_chain_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
composer test
php artisan test
```

## Traceability Design

Every important workflow action writes application audit activity and stores a SHA-256 `event_hash` on the affected business record. This gives the MVP a Laravel-native audit trail now and leaves a clean path to anchor hashes to Hyperledger Fabric or another ledger later.
