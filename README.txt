UNI EDUTECH – ADMISSION WEBSITE (PHP + MySQL)
=============================================

Contents
--------
  PAGES (main folder)
  index.php                     Home page
  colleges.php                  College list with filters and sorting
  college.php                   One university  (college.php?id=lpu)
  compare.php                   Compare up to 3 universities  (compare.php?ids=lpu,bennett)
  exams.php                     Entrance exams
  leads.php                     Enquiries – admin only (user: admin, password: ADMIN_PASSWORD)
  404.php                       Page not found

  SHARED PARTS (includes folder)
  includes/header.php           Header (logo, search, phone, Talk to an Expert, menu) – used by every page
  includes/footer.php           Footer, contact strip and the enquiry form popup – used by every page
  includes/data.php             Built-in data (used when no database is configured)
  includes/bootstrap.php        Settings, database connection, helpers, page_start()/page_end()
  includes/init.php             Loaded first by every page
  includes/api.php              JSON API          includes/storage.php   Where enquiries are saved
  api/index.php                 Entry point for the JSON API (/api/…); on Vercel also for every page
  database/uni_edutech.sql      MySQL database: all tables + current universities, courses, fees, exams, news
  styles.css, js/site.js, images/
  .htaccess                     Rules for Apache / cPanel hosting
  vercel.json                   Settings for Vercel hosting
  router.php                    For running on your own computer
  .env.example                  Settings template (copy to .env)
  tools/export-sql.php          Rebuilds database/uni_edutech.sql from includes/data.php

Requirements: PHP 8.1 or newer (with pdo_mysql, curl, mbstring), MySQL 5.7+ or MariaDB 10.3+.


1) INSTALL ON CPANEL / SHARED HOSTING (Hostinger, GoDaddy, BigRock …)
---------------------------------------------------------------------
  a. cPanel > MySQL Databases: create a database and a user, give the user ALL PRIVILEGES on it.
  b. cPanel > phpMyAdmin: open the new database > Import > choose database/uni_edutech.sql > Go.
  c. File Manager: upload the contents of this folder into public_html (or your domain's folder).
  d. Copy .env.example to .env and fill in ADMIN_PASSWORD, DB_NAME, DB_USER, DB_PASS
     (DB_HOST is usually "localhost").
  e. Open your domain. The Enquiries page is  https://your-domain/leads.php  (user: admin).

  The .htaccess file already blocks direct access to the code, .env, database and saved data folders.


2) RUN ON YOUR OWN COMPUTER (Windows)
-------------------------------------
  Install PHP (e.g.  winget install PHP.PHP.8.5 ), then in this folder run:
      php -S 127.0.0.1:5500 router.php
  and open http://127.0.0.1:5500.  Without database settings it uses includes/data.php and saves
  enquiries in data/enquiries.jsonl.


3) VERCEL
---------
  vercel.json uses the community PHP runtime (vercel-php). Set ADMIN_PASSWORD in the project's
  Environment Variables. For enquiries either add a MySQL database (DB_HOST, DB_NAME, DB_USER, DB_PASS)
  or connect Storage > Upstash for Redis.


CHANGING INFORMATION
--------------------
  With a database: edit the tables in phpMyAdmin (universities, university_courses for fees,
  university_facts, news, settings for phone/email/address …). Changes show immediately.
  Without a database: edit includes/data.php.
  To turn data.php into a fresh SQL file:  php tools/export-sql.php

  Fees, packages and rankings come from each university's official website (some placement figures
  are from third-party sites and are labelled as such on the page). Re-check them every admission session.

SECURITY
--------
  - ADMIN_PASSWORD must be at least 12 characters (letters, numbers and symbols). A shorter one keeps
    the Enquiries page switched off. After 10 wrong passwords an address is locked out for 15 minutes.
  - The Enquiries page only opens over https:// (http is redirected). Turn on SSL in cPanel (AutoSSL).
    .htaccess sends every visitor to https; if the site shows "too many redirects", see the note in .htaccess.
  - The includes, database, tools and data folders, .env and the .sql file can never be opened from a browser.
    If your host is not Apache/LiteSpeed (e.g. plain nginx), ask them to block these folders and .env.
  - Every page sends security headers (Content-Security-Policy, X-Frame-Options, HSTS on https) and PHP
    errors are never shown to visitors.
  - Enquiry forms are protected against spam (hidden trap field, 10 per minute per address) and only
    accept requests from this website.
  - Never upload or share your real .env file. Keep PHP updated (8.1 or newer).

DATABASE TABLES
---------------
  settings              brand name, tagline, phone, email, address, admission session
  streams, courses, course_exams, exams, cities
  universities          one row per university, including placement figures and notes
  university_approvals, university_exams, university_courses (fees), university_facts
  news, reviews         (reviews is empty – add only genuine student reviews)
  enquiries             every form submission from the website
  rate_limits           spam protection for the forms (rows expire automatically)
