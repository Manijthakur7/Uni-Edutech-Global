# Uni Edutech – admission website

Static site (HTML/CSS/JS) with a small JSON API, deployed on Vercel.

- Pages: `index.html`, `colleges.html`, `college.html`, `compare.html`, `exams.html`, `leads.html` (admin)
- University data: `js/data.js` (facts and fees from each university's official website)
- API: `api/index.js` (Vercel function) using `lib/api-core.js`
  - `GET /api/universities`, `/api/universities/:id`, `/api/courses`, `/api/exams`, `/api/news`, `/api/cities`
  - `POST /api/enquiries` – saves a student enquiry
  - `GET /api/enquiries` (+ `.csv`) – admin only (HTTP Basic, user `admin`)

## Vercel settings
- Environment variable `ADMIN_PASSWORD` – password for the Enquiries (Admin) page
- Storage → **Upstash for Redis** (connect to this project) – stores enquiries
  (provides `KV_REST_API_URL` / `KV_REST_API_TOKEN`)
