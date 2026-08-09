# Deployment Guide

## Local setup (XAMPP/WAMP/MAMP)

1. Copy this folder into your server's web root (e.g. `htdocs/thegooddeed`).
2. Copy `inc/config.example.php` to `inc/config.php` and confirm the
   default local values match your MySQL setup (defaults work out of the
   box with a standard XAMPP install).
3. Start Apache and MySQL, open phpMyAdmin, and import `database.sql` into
   a fresh database. This creates the schema only — no seed data.
4. Visit `http://localhost/thegooddeed/signup.php` to create a member
   account, or see "Creating an admin account" below.

Note: no `img/` assets are bundled with this repo. Add your own images
into `img/` to restore backgrounds and photos across the site.

## Creating an admin account

There's no admin account by default. To create one, insert a row into the
`admins` table directly (via phpMyAdmin's SQL tab), with a password
hashed using PHP's `password_hash()`:

```php
<?php
echo password_hash("your-password-here", PASSWORD_DEFAULT);
```

Run that (e.g. `php -r 'echo password_hash("your-password", PASSWORD_DEFAULT);'`),
then insert the result into `admins`:

```sql
INSERT INTO admins (db_email, db_password) VALUES ('you@example.com', 'paste-the-hash-here');
```

## Deploying to a real host (e.g. InfinityFree)

Database credentials live in exactly one place: `inc/config.php` (copied
from `inc/config.example.php` and gitignored, since it holds real
secrets).

1. **Get your MySQL credentials** from your host's control panel (on
   InfinityFree: hosting account → MySQL Databases → note the Hostname,
   Database Name, Username, and Password).
2. **Edit `inc/config.php`** with those four values.
3. **Import the database.** Select your target database in phpMyAdmin
   first (click it in the sidebar), then use the Import tab to run
   `database.sql`. The file doesn't create or select a database itself —
   some hosts (InfinityFree included) don't allow an account to create
   arbitrary databases, so this keeps the import portable. Every table in
   the file is dropped and recreated on import, so it's always safe to
   re-run from scratch.
4. **Upload the files** via File Manager or FTP into your host's public
   web root (e.g. `htdocs`).
5. Test on a staging subdomain or a second free hosting account before
   pointing your real domain at it.

## Outgoing email (SMTP)

Many hosts — including InfinityFree's free plan — block PHP's built-in
`mail()` function. Signup verification and the contact form send through
a real SMTP account instead, using the bundled PHPMailer library.

1. Open `inc/config.php`.
2. Create a Gmail **App Password**: turn on 2-Step Verification on the
   sending Google account, then generate one at
   `myaccount.google.com/apppasswords`.
3. Fill in `$SMTP_USER` and `$SMTP_PASS` with that address and app
   password, and set `$SMTP_ENABLED = true`.

Leaving `$SMTP_ENABLED = false` is fine for local development — the rest
of the site works normally either way.

## Who needs to log in for what

- **No login required**: browsing the whole site, and submitting the
  volunteer sign-up forms, donate, contact, and feedback forms.
- **Login required**: posting to the blog, liking a post, commenting,
  viewing/editing your own profile, and the admin panel.
- Forms auto-fill your name, email, gender, and birthdate from your
  account when you're logged in, but don't require it.

## Donation payment methods

The donate form records a donor's pledge and preferred payment method —
it does not process real payments. The organization follows up manually
to actually collect funds. The list of payment methods is stored in the
`payment` table and editable from **Admin → Manage Payment**, no code
changes required. The table starts empty — add at least one payment
method there before the donate form's dropdown will have anything in it.
