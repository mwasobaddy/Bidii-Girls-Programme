# Bidii Girls Programme

A website and admin dashboard for a community programme supporting girls. The public side presents the programme's work and campaigns; the admin side lets staff publish content, manage sponsors and team members, and review enquiries.

There is no public deployment linked from this repository.

## What it does

**Public site**

- Home, about, projects, campaigns, blog, gallery, team, partners and contact pages.
- Individual project, campaign and blog detail pages.
- Volunteer and partner enquiry forms.
- Newsletter sign-up.
- A donate form that starts an M-Pesa STK push through HashBack.

**Admin**

- Dashboard with published content and activity counts.
- Create, edit and delete blog posts, projects, campaigns and gallery images.
- Manage sponsors and team members.
- Upload images into named folders, with a file type and size check.

## Stack

- Laravel 11, PHP 8.2, MySQL
- Inertia.js with React and JSX
- Tailwind CSS and Vite
- `tymon/jwt-auth` for API tokens, Laravel Sanctum for first-party access
- Ziggy for route names in JavaScript
- Intervention Image for uploads
- HashBack for M-Pesa STK initiation

## Structure

- `routes/web.php` serves the Inertia pages, including the admin area.
- `routes/api.php` serves the JSON API used by the pages: content lists, dashboard statistics, authentication, uploads and the M-Pesa endpoints.
- The controllers are flat in `app/Http/Controllers`. The admin screens live in `resources/js/Pages/admin`.
- `app/Models` contains the content types: posts, projects, campaigns, gallery images, sponsors, team members, donations, messages and subscribers.

## Getting started

Requirements: PHP 8.2, Composer, Node 20 or newer, and MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
npm install
npm run build
composer run dev
```

Set `APP_URL`, the `DB_*` values, mail settings, `HASHBACK_API_KEY` and `HASHBACK_ACCOUNT_ID` in `.env`.

## Donations

`POST /api/mpesa/initiate` validates the amount, phone number and reference, then sends an STK request to HashBack. The `account_id` is public. The `api_key` is secret and is read from `HASHBACK_API_KEY` on the server. The browser sends only the amount, phone number and reference. Never commit the key.

HashBack charges for every prompt that reaches a phone, so the endpoint is rate limited and should be monitored even when a payer cancels. The callback endpoint returns 501 until it can verify the provider response, update the donation ledger and reconcile the payment. Do not treat the donation flow as production-ready before that.

## Tests

```bash
php artisan test
```

The suite currently contains the Laravel defaults plus authentication and profile tests. It does not cover the content admin or the donation flow.

## Limitations

- No public URL is configured.
- The M-Pesa callback is a stub and returns 501 until it is implemented.
- The HashBack key is read from `.env`. Rotate any key that was ever committed; never put a real key back in the repository.
- Image optimisation is only partly implemented.

## Author

Kelvin Mwangi Wanjohi, Nairobi, Kenya.

- Email: kelvinramsiel@gmail.com
- LinkedIn: [linkedin.com/in/kelvin-mwangi-wanjohi](https://www.linkedin.com/in/kelvin-mwangi-wanjohi)
- GitHub: [github.com/mwasobaddy](https://github.com/mwasobaddy)
