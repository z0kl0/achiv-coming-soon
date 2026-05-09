# ACHIV — Coming Soon Page

A minimal, self-hosted pre-launch page for the ACHIV Collection (Spring/Summer 2026). Built to capture email subscribers without relying on any third-party form or marketing service — the entire data pipeline is owned and controlled.

---

![Desktop View](screenshots/desktop.png)
![Mobile View](screenshots/mobile.png)

---

## Overview

The goal was a single-purpose page: collect email addresses from people interested in the collection drop, store them securely, and do nothing else. No analytics scripts, no embedded widgets, no external dependencies beyond a Google Fonts stylesheet.

---

## Technical Decisions

### Self-Hosted Form Handling
Most "coming soon" pages offload form handling to services like Mailchimp, Formspree, or ConvertKit. This project deliberately avoids that — the form POSTs directly to a PHP backend, and subscriber data lives in a MySQL database on the same host. No third-party ever touches the data.

### PHP + PDO (Parameterized Queries)
The backend uses PHP's PDO library rather than raw `mysqli`. Every query uses prepared statements with bound parameters, which eliminates SQL injection at the API boundary regardless of what gets submitted.

### Three-Layer Email Validation
A submitted email passes three checks before it ever reaches the database:

1. **Format check** — `FILTER_VALIDATE_EMAIL` confirms it's shaped like an email address
2. **DNS/MX check** — `checkdnsrr()` queries the domain's mail exchange records to verify the domain is actually capable of receiving email, catching typos like `@gmial.com` that pass format checks
3. **Duplicate check** — a `SELECT` before the `INSERT` returns a clean, specific message if the address is already subscribed

### Vanilla JS — No Framework
The front end is a single `script.js` with one responsibility: intercept the form submit, manage button state during the async request, and render the response message. No build step, no bundler, no React. The interaction is simple enough that a framework would be pure overhead.

### CSS Design Tokens — Material You Influence
The stylesheet is built on a `--sys-*` custom property system directly inspired by the M3 (Material You) design token approach. All colors, spacing, and typography reference tokens defined once in `:root`, making the design easy to update globally without hunting through the stylesheet.

```css
:root {
  --sys-color-bg: #ffffff;
  --sys-color-text: #000000;
  --sys-color-accent: #c6dbf0;
  --sys-font-mono: 'Chivo Mono', monospace;
  --sys-spacing-xl: clamp(3rem, 8vw, 5rem);
}
```

### Responsive Without Media Queries
Layout adapts to any screen width using CSS Grid's `place-items` centering and `clamp()` for fluid spacing. The page looks correct on a 320px phone and a 4K monitor without a single `@media` breakpoint.

---

## Stack

| Layer | Choice |
|---|---|
| Frontend | HTML, CSS, Vanilla JS |
| Backend | PHP 8, PDO |
| Database | MySQL |
| Hosting | Hostinger |
| Fonts | Google Fonts (Chivo Mono) |

---

## Local Setup

Clone the repo and copy the example config:

```bash
cp config.example.php config.php
```

Fill in your own database credentials in `config.php`. That file is gitignored and will never be committed.

```php
$host     = 'localhost';
$dbname   = 'your_database_name';
$username = 'your_database_username';
$password = 'your_database_password';
```

The expected database schema is a single `subscribers` table:

```sql
CREATE TABLE subscribers (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email     VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## Credentials & Security

Database credentials are never hardcoded. They live in `config.php`, which is listed in `.gitignore`. The `config.example.php` file in the repo shows the expected structure with placeholder values.
