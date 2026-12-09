# README

# Trideca, A Web-Based Land Verification & Marketplace System

Trideca is a Laravel-based land verification and digital real estate marketplace designed to reduce land ownership fraud in Kenya. The platform introduces a multi-stage audit workflow where sellers submit identity documentation and land ownership instruments for independent administrative review.

Unverified seller accounts and unapproved land parcels are strictly isolated from the public marketplace. Only listings audited and approved by a Verification Officer, accompanied by an immutable statutory audit report, are published for buyers.

---

## Key Features & Architecture

- **Dual-Layer KYC & Listing Verification:** Sellers undergo identity verification (National ID/Passport & KRA PIN) before gaining access to list properties. Submitted parcels undergo statutory document inspection.
- **Dual-Tab Officer Portal:** Verification Officers manage pending seller identity applications and land parcel audit queues from a centralized interface.
- **Statutory Due-Diligence Checklist:** Audits evaluate official search records, Green Card registration, spousal consent compliance, beacon confirmation, and encumbrances.
- **Secure Private Storage:** Sensitivity-marked documents (ID scans, KRA certificates, title deeds, survey maps) are stored outside the web root (`storage/app/private`) and served exclusively via authenticated controller streams.
- **Immutable Audit Trail:** Verification reports and system actions are logged permanently (`verification_reports` and `audit_logs`) to ensure non-repudiation.
- **Public Marketplace Guard:** Public endpoints enforce strict database filtering—parcels with `Pending`, `Returned`, or `Rejected` status return `404 Not Found`.

---

## Tech Stack

- **Framework:** Laravel 13.x (PHP 8.5)
- **Authentication & Frontend:** Laravel Breeze, Blade Templates, Alpine.js, Tailwind CSS (via Vite)
- **Database:** MySQL 8.6, Maria DB version 10.11.16 via XAMPP (Local development via XAMPP) / SQLite (Testing)

---

## User Roles & Capabilities

| Role | Operational Scope |
| --- | --- |
| **Buyer** | Browse verified listings, view attached verification reports, save parcels, and send inquiries directly to sellers. |
| **Seller** | Complete account KYC submission, manage land listings, monitor audit progress, and manage buyer inquiries. |
| **Verification Officer** | Review seller identity applications, stream private land documents, execute statutory checklist audits, and issue listing approvals, returns, or rejections. |
| **Super Admin** | Administrative user management (activation, suspension, deletion), officer account provisioning, platform analytics, and system announcements. |

---

---

## Pre-seeded Test Accounts

All seeded accounts use the default password: `password`

| Role | Email Address | Name |
| --- | --- | --- |
| **Super Admin** | `admin@trideca.test` | System Administrator |
| **Verification Officer** | `officer@trideca.test` | Mary Njeri |
| **Seller** | `seller@trideca.test` | Peter Kamau |
| **Buyer** | `buyer@trideca.test` | Jane Wanjiru |

---

## System Verification Workflow

```
[Seller Registration] ──> [Pending KYC Status] ──> [Officer Approves Identity] ──> [Seller Verified]
                                                                                        │
[Buyer Views Marketplace] <── [Public Listing] <── [Officer Approves Parcel] <── [Submit Land Listing]
```

1. **KYC Registration:** A new seller registers providing ID and KRA PIN details.
2. **Identity Review:** Verification Officer navigates to `/officer/queue`, inspects uploaded credentials under the **Seller KYC Approvals** tab, and approves the profile.
3. **Property Submission:** The verified seller accesses `/seller/parcels/create` to upload property details, title deed scans, and survey maps.
4. **Statutory Audit:** The officer audits the listing under the **Land Parcel Audits** tab, completing the checklist and issuing a decision (`Approved`, `Returned`, or `Rejected`).
5. **Marketplace Listing:** Upon approval, the parcel receives a `VERIFIED` badge and is published to the public marketplace alongside the official audit report.

---
