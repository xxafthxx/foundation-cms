# Foundation CMS

A complete website for a non-profit foundation, paired with a lightweight custom admin CMS so that page sections,
imagery, events, news and partners can be managed without touching code.

> This public version runs as a fictional demo organisation, **Northwind Foundation** (`info@example.org`,
> `+1 555 0100`). All contact, bank and partner details are placeholders. The public interface copy is in Bulgarian,
> as in the original project.

## Features

**Public site**
- Pages: home, about, initiatives, news, events, partners, donate, contact, privacy, terms
- Content-led layout: hero, mission, impact stats, initiative cards, active campaign, news, partners, donation CTA
- Contact form that stores messages in the database
- Donation page with suggested amounts and bank-transfer details block
- Responsive design (desktop / tablet / mobile) with a mobile menu
- Works without a database: every section falls back to `app/default_content.php`

**Admin CMS (`/admin`)**
- Session-based login (`password_hash` / `password_verify`), password change screen
- Section editor driven by per-section schemas: only fields that the front end actually renders are shown
- Repeaters for cards, stats, news posts, events, partners, donation amounts - add, remove and reorder rows
- Media library: upload (JPG/PNG/WEBP/GIF, 5 MB max, MIME-checked, random filenames), reuse and delete images
- Global settings (site name, top bar text, email, phone, address, footer intro)
- Inbox for contact-form messages
- "Safe empty states": clearing a field in the admin hides that element on the public site instead of leaving gaps

## Stack

- PHP 8.0+ (no framework, no Composer dependencies), `mysqli` with prepared statements
- MySQL / MariaDB (utf8mb4)
- Plain CSS and a few lines of vanilla JavaScript
- Apache `.htaccess` rules to block direct access to `app/`, `database/` and to disable script execution in `uploads/`

## Architecture

```
index.php, about.php, ...   Public pages - each renders its sections through section_data()
app/
  config.php                Loads config.local.php / private config / environment variables
  config.example.php        Template for your own credentials
  db.php                    mysqli connection, escaping helpers, section_data(), site_setting()
  default_content.php       JSON defaults for every page section (used until a section is saved)
  page_helpers.php          Shared render helpers (hero, buttons, partners)
  header.php, footer.php    Site chrome
  auth.php                  Admin session helpers
admin/                      CMS: dashboard, sections, section-edit, media, settings, messages, password
assets/                     CSS / JS
database/
  schema.sql                Tables + demo settings (fictional data only)
  create_admin.php          CLI helper to create the first admin user
uploads/                    Media library storage (empty in the repo)
```

Each section is stored as one row in `site_sections` (`page_slug`, `section_key`, common fields plus an
`extra_json` column for repeaters and section-specific values). Once a section is saved in the admin, the stored
values become the source of truth; otherwise defaults are used.

## Setup

1. **Requirements:** PHP 8.0+ with `mysqli`, MySQL 5.7+/MariaDB 10.3+, Apache (or any server; `.htaccess` rules are Apache-specific).
2. **Database:**
   ```bash
   mysql -u root -p -e "CREATE DATABASE foundation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   mysql -u root -p foundation < database/schema.sql
   ```
3. **Config:** copy `app/config.example.php` to `app/config.local.php` and fill in your DB credentials
   (or place it at `../foundation_private/config.php` outside the web root, or set the `DB_HOST`, `DB_NAME`,
   `DB_USER`, `DB_PASS`, `BASE_URL` environment variables).
4. **First admin:**
   ```bash
   php database/create_admin.php "Admin" admin@example.org
   ```
5. **Run locally:**
   ```bash
   php -S localhost:8000
   ```
   Open http://localhost:8000 for the site and http://localhost:8000/admin/login.php for the CMS.
   Make sure `uploads/` is writable by the web server.

Placeholder images are loaded from Unsplash; replace them through the media library.

---

© xxafthxx. All rights reserved.
