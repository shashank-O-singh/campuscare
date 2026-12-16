# CampusCare — Campus Maintenance Request Tracker

CampusCare is a full-stack web application for reporting and tracking repair issues in a college campus. Students create requests and follow their status; staff can review, prioritize, assign, and update requests. It is an original training project concept and is not the Internshala accommodation project.

## Features

- Responsive React interface with dashboard summary cards, search, category/status filters, and request detail view.
- Registration and login using PHP sessions and password hashing.
- Create requests with category, location, priority, description, and optional image URL.
- Student view is limited to the student's own requests.
- Staff dashboard lists campus requests and supports status changes and staff notes.
- MySQL schema with users and maintenance requests, indexes, and constraints.
- Input validation, prepared SQL statements, CSRF token checks, and role checks in the API.

## Stack

React, JavaScript, HTML, CSS, Bootstrap 5, PHP 8+, MySQL 8+, Vite, Git. The API uses JSON over HTTP; PHP handles server-side validation and persistence.

## Run locally

1. Install PHP 8+, MySQL 8+, Node.js 18+, and npm.
2. Create the `campuscare` database and load `sql/schema.sql`.
3. Copy `api/config.example.php` to `api/config.php` and set local database credentials.
4. Start the PHP API from this directory: `php -S localhost:8000 api/router.php`.
5. In another terminal run `npm install` then `npm run dev`.
6. Open the Vite URL shown in the terminal. Set `VITE_API_BASE=http://localhost:8000` in `.env.local` if needed.

To create local demo users, run `php api/create_demo_users.php` after configuring the database. The script creates valid password hashes and does not overwrite existing accounts.

## 30-day individual plan

Days 1–3 requirements, user flows, wireframes; 4–7 HTML/CSS and Bootstrap layout; 8–11 React components and state; 12–14 forms, validation, filtering; 15–19 PHP sessions and REST endpoints; 20–23 MySQL schema and CRUD; 24–26 staff workflow and dashboard; 27–28 responsive polish and accessibility; 29–30 manual verification, documentation, and demonstration.

## Project boundaries

This is an academic demo, not a production campus service. Configure HTTPS, mail delivery, secure deployment secrets, upload scanning, rate limiting, and institutional authorization before real use. For an academic submission, describe work actually completed and replace sample names/data with verified details.
