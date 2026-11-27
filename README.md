# Trideca — Web-Based Land Verification and Marketplace System

Trideca is a web-based land verification and marketplace system built to curb land fraud in Kenya. Sellers submit land parcels with supporting documents (title deed, survey map, identification). A verification officer reviews each submission and approves, rejects, or returns it for correction. **Only approved parcels are published** to buyers, together with their verification report. Buyers can search and filter verified parcels by location, price and size, save parcels, and send inquiries to sellers. A super admin manages user accounts and platform reports.

Built by **Sidney Kereto (226887)** for the Diploma in Business Information Technology, Strathmore University.

## Stack

- PHP 8.3 / Laravel 13 (Breeze, Blade)
- MySQL (XAMPP locally) / SQLite for tests
- Tailwind CSS (via Vite), Chart.js for the admin dashboard
- Google Maps JavaScript API (parcel location map — needs a key)

## User roles

| Role | What they can do |
|---|---|
| Buyer | Search/filter verified parcels, view parcel + verification report, save parcels, send inquiries |
| Seller | Register, submit parcels with 3 documents, track verification status, view buyer inquiries |
| Verification Officer | Review the pending queue, download submitted documents, approve / reject / return with comments and a verification checklist |
| Super Admin | Manage users (suspend/activate), create officer accounts, view dashboard reports |

## Demo accounts (password for all: `password`)

| Email | Role |
|---|---|
| admin@trideca.test | Super Admin |
| officer@trideca.test | Verification Officer (Mary Njeri) |
| seller@trideca.test | Seller (Peter Kamau) |
| buyer@trideca.test | Buyer (Jane Wanjiru) |

## Setup (local, XAMPP)

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `trideca` (phpMyAdmin, collation `utf8mb4_unicode_ci`). `.env` is already configured for it (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_DATABASE=trideca`, `DB_USERNAME=root`, `DB_PASSWORD=`).

```bash
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. For daily work use two terminals: `php artisan serve` and `npm run dev`.

## Demo walkthrough

1. Log in as `seller@trideca.test` and submit a parcel (title deed, survey map, ID — PDF/JPG/PNG, max 5 MB each).
2. Log in as `officer@trideca.test`, open the Review Queue, review the documents, and Approve it with comments.
3. Visit the home page — the parcel appears with a VERIFIED badge and its verification report. Pending parcels never appear.
4. Log in as `buyer@trideca.test` to save the parcel or send the seller an inquiry.
5. Log in as `admin@trideca.test` for the dashboard (parcels by status), user management, and officer creation.
6. Security check: log in as a seller and open `/officer/queue` — you get a 403.

## How it works

- **Verification workflow:** seller submission creates the parcel with status `Pending` plus 3 document records and an audit-log entry, all inside one database transaction. The officer's decision is recorded as a `verification_reports` row (decision, comments, checklist JSON) and the parcel status is updated in the same transaction, together with a notification to the seller and an audit-log entry. Reports are only ever inserted, never edited — the audit trail is permanent.
- **Publication rule:** the public marketplace and parcel pages only ever return parcels with status `Approved`. A direct URL to a pending parcel returns 404.
- **Protected documents:** uploads are stored in `storage/app/private` (outside the public web folder) and can only be downloaded by a verification officer through the review screen.
- **Role-based access:** the `role` middleware checks the logged-in user's role (and that the account is `Active`) on every protected route group. A suspended account gets a 403.
- **Column naming:** primary keys are named `id` following Laravel naming conventions. Extra tables beyond the original design: `audit_logs`, `user_notifications`, and the `checklist` JSON column on `verification_reports`.

## Tests

```bash
php artisan test
```

32 tests, 99 assertions — all passing. Covers the full workflow (seller submits → officer approves → buyer sees it), access control (seller cannot open the officer queue or admin pages, buyer cannot open seller pages), suspended accounts, registration with account type, and the public 404 for pending parcels. Tests run against an in-memory SQLite database (`phpunit.xml`).

## Limitations / deferred

- **M-Pesa (Daraja sandbox):** not implemented — listed as a deferred extension. No `payments` table.
- **Google Maps:** the map code is in the parcel detail page and renders only when a parcel has latitude/longitude **and** a `GOOGLE_MAPS_KEY` is set in `.env`. No key is configured.
- **Live Ardhi Sasa integration:** not available; officers record the outcome of an independent official search in the verification checklist.
- Verification is an administrative due-diligence aid and does not replace legal advice, a professional survey, or the registry's own records.

## Project structure

- `app/Http/Controllers/Seller/ParcelController.php` — parcel submission
- `app/Http/Controllers/Officer/ReviewController.php` — verification queue, review, decision
- `app/Http/Controllers/PublicParcelController.php` — public marketplace (approved only)
- `app/Http/Controllers/Buyer/ParcelInteractionController.php` — saved parcels, inquiries
- `app/Http/Controllers/Admin/AdminController.php` — dashboard, users, officer creation
- `app/Http/Controllers/NotificationController.php` — notifications
- `app/Http/Middleware/RoleMiddleware.php` — role + status checks
- `app/Models/` — Role, Parcel, Document, VerificationReport, Inquiry, SavedParcel, UserNotification, AuditLog
- `database/migrations/` — 9 migrations (roles, role fields on users, parcels, documents, verification_reports, inquiries, saved_parcels, user_notifications, audit_logs)
- `database/seeders/DatabaseSeeder.php` — 4 roles + 4 demo accounts
