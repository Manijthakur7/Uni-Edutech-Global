# Uni Edutech – admission website (PHP)

PHP website deployed on Vercel with the community PHP runtime (`vercel-php`).

## Structure
- `api/index.php` – single entry point: routes every page and the JSON API
- `api/_app/partials/header.php`, `footer.php` – shared header and footer, included on every page
- `api/_app/pages/*.php` – one file per page (home, colleges, college, compare, exams, leads, not-found)
- `api/_app/data.php` – universities, courses, fees, packages, exams, news and contact details
- `api/_app/bootstrap.php` – settings and helpers; `api.php` – JSON API; `storage.php` – enquiry storage
- `styles.css`, `js/site.js` (menus, search suggestions, enquiry popup, compare tray, tabs), `images/`

## Pages
`/`, `/colleges.php`, `/college.php?id=lpu`, `/compare.php?ids=lpu,bennett`, `/exams.php`, `/leads.php` (admin)

## API
- `GET /api/universities`, `/api/universities/{id}`, `/api/courses`, `/api/exams`, `/api/news`, `/api/cities`
- `POST /api/enquiries` – saves a student enquiry
- `GET /api/enquiries` (+ `.csv`) – admin only (HTTP Basic, user `admin`)

## Vercel settings
- Environment variable `ADMIN_PASSWORD` – password for the Enquiries (Admin) page
- Storage → **Upstash for Redis** (connect to this project) – stores enquiries

## Run locally
`php -S 127.0.0.1:5500 router.php`
