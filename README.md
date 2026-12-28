# <img src="frontend/assets/icons/logo.svg" width="36" align="center"> Draw Space

**A focused browser-based sketchbook for ideas, notes, and finished artwork.**

Create drawings in a polished vanilla JavaScript editor, organize them in a personal dashboard, and save them securely to PostgreSQL.

<p>
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white">
  <img alt="PostgreSQL" src="https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white">
  <img alt="JavaScript" src="https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=000">
  <img alt="Vercel" src="https://img.shields.io/badge/Vercel-000000?logo=vercel&logoColor=white">
  <img alt="Render" src="https://img.shields.io/badge/Render-46E3B7?logo=render&logoColor=000">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-green">
</p>

---

<img src="project-report/screenshots/landing.png" alt="Draw Space landing page" width="100%">

## Why Draw Space?

Draw Space combines a lightweight drawing experience with a real account and cloud-persistence layer. It is fast to run locally, simple enough for a student or small project, and structured like a production full-stack application.

- **Create naturally** — Brush, eraser, line, rectangle, circle, text, and fill tools
- **Edit confidently** — Undo, redo, opacity, brush size, and canvas clearing
- **Save your work** — Store drawing data in PostgreSQL and reopen it anytime
- **Stay organized** — Search, sort, open, update, and delete personal drawings
- **Keep control** — Token-based sessions, scoped ownership checks, and password hashing
- **Work anywhere** — Responsive layouts for desktop, tablet, and mobile

---

## In Action

<table>
  <tr>
    <td width="50%">
      <img src="project-report/screenshots/editor.png" alt="Drawing editor">
    </td>
    <td width="50%">
      <img src="project-report/screenshots/login.png" alt="Login screen">
    </td>
  </tr>
  <tr>
    <td width="50%">
      <img src="project-report/screenshots/registration.png" alt="Registration screen">
    </td>
    <td width="50%"></td>
  </tr>
</table>

---

## Feature Highlights

| Workspace | Drawing Tools | Account & Storage |
|---|---|---|
| Personal dashboard | Pencil and brush | Registration and login |
| Search and sorting | Eraser | Secure bearer sessions |
| Responsive editor | Lines and shapes | SHA-256 token storage |
| PNG export | Text and fill | PostgreSQL JSONB data |
| Untitled drawing support | Real undo/redo | Drawing ownership checks |
| Account settings | Canvas clearing | Logout and session revocation |

---

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, vanilla JavaScript ES6+, HTML5 Canvas |
| Backend | PHP 8.2+, Composer, PDO |
| Database | PostgreSQL / Neon |
| Static hosting | Vercel |
| API hosting | Render |
| Source validation | GitHub Actions |

---

## Quick Start

### Prerequisites

- PHP 8.2 or newer with `pdo_pgsql`
- Composer
- PostgreSQL or a Neon database
- Python 3 or another static file server

### 1. Initialize the database

```bash
psql "$DATABASE_URL" -f backend/database/schema.sql
```

### 2. Configure and run the API

```bash
cd backend
composer install
cp .env.example .env
export DATABASE_URL='postgresql://USER:PASSWORD@HOST/DATABASE?sslmode=require'
export ALLOWED_ORIGINS='http://localhost:5500,http://127.0.0.1:5500'
export TOKEN_TTL_HOURS='168'
php -S 127.0.0.1:8080 -t public public/index.php
```

### 3. Start the frontend

Open a second terminal:

```bash
cd frontend
python3 -m http.server 5500
```

Visit **http://localhost:5500**.

The browser automatically uses `http://localhost:8080` as the API origin on localhost.

---

## Environment Variables

### Backend

| Variable | Required | Purpose |
|---|:---:|---|
| `DATABASE_URL` | Yes | PostgreSQL / Neon connection string |
| `ALLOWED_ORIGINS` | Yes | Comma-separated exact frontend origins |
| `APP_URL` | No | Public backend URL |
| `APP_ENV` | No | Runtime environment label |
| `TOKEN_TTL_HOURS` | No | Token lifetime; defaults to 168 hours |

### Frontend

| Variable | Required | Purpose |
|---|:---:|---|
| `DRAW_SPACE_API_URL` | Production | Public API origin, such as `https://api.example.com` |

Use the origin only—do not add `/api`, a path, query string, or fragment. Never place database credentials or authentication secrets in frontend variables.

---

## Project Structure

```text
draw-space/
├── frontend/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── icons/
│   ├── scripts/build.js
│   ├── *.html
│   └── vercel.json
├── backend/
│   ├── public/index.php
│   ├── src/
│   │   ├── Config/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Helpers/
│   ├── database/schema.sql
│   ├── composer.json
│   └── Dockerfile
├── project-report/
├── CONTRIBUTING.md
├── SECURITY.md
└── README.md
```

`project-report/` contains academic documentation and submission evidence. It is not required to run the application.

---

## API Overview

| Method | Endpoint | Access |
|---|---|---|
| `POST` | `/api/auth/register` | Public |
| `POST` | `/api/auth/login` | Public |
| `POST` | `/api/auth/logout` | Bearer token |
| `GET` | `/api/auth/me` | Bearer token |
| `PUT` | `/api/auth/profile` | Bearer token |
| `PUT` | `/api/auth/password` | Bearer token |
| `GET` | `/api/drawings` | Bearer token |
| `POST` | `/api/drawings` | Bearer token |
| `GET` | `/api/drawings/{id}` | Bearer token |
| `PUT` | `/api/drawings/{id}` | Bearer token |
| `DELETE` | `/api/drawings/{id}` | Bearer token |
| `GET` | `/health` | Public |

Send authenticated requests with:

```http
Authorization: Bearer <raw-token>
```

---

## Deployment

### Neon

1. Create a Neon project and database.
2. Copy the pooled or direct PostgreSQL connection string.
3. Confirm it includes `sslmode=require`.
4. Run `backend/database/schema.sql`.
5. Add `DATABASE_URL` to Render.

### Render

1. Create a Web Service from the repository.
2. Set the root directory to `backend`.
3. Render detects the Dockerfile.
4. Configure `DATABASE_URL`, `ALLOWED_ORIGINS`, `APP_URL`, `APP_ENV`, and `TOKEN_TTL_HOURS`.
5. Set `ALLOWED_ORIGINS` to the exact Vercel origin, for example `https://draw-space.vercel.app`.
6. Verify `https://YOUR-SERVICE.onrender.com/health`.

The Docker image runs Apache on port 80 and routes requests to `public/index.php`.

### Vercel

1. Import the repository.
2. Set the root directory to `frontend`.
3. Use the `Other` framework preset.
4. Set the output directory to `dist`.
5. Set `DRAW_SPACE_API_URL` to the Render HTTPS origin.
6. Redeploy after changing the API URL.

The build command generates the static frontend and writes the public API origin into the browser runtime configuration.

---

## Database Model

| Table | Purpose |
|---|---|
| `users` | Account identity, unique email, password hash, creation timestamp |
| `drawings` | Owner, title, JSONB drawing data, creation and update timestamps |
| `auth_tokens` | User, SHA-256 token hash, expiration, creation timestamp |

Foreign keys cascade on deletion. Drawing and token queries are parameterized and ownership-scoped.

---

## Security

- Passwords use `password_hash()` and `password_verify()`.
- Raw authentication tokens exist only in the browser and API responses.
- PostgreSQL stores only SHA-256 token hashes.
- CORS accepts exact configured origins.
- API responses avoid exposing database implementation details.

This project is a college/demo application and does not implement email verification or login rate limiting.

---

## Troubleshooting

| Problem | Check |
|---|---|
| `Database service unavailable` | `DATABASE_URL`, SSL, Neon access, and `pdo_pgsql` |
| CORS failure | Exact origin in `ALLOWED_ORIGINS`, with no trailing slash |
| Authentication refresh failure | Token in local storage and backend token TTL |
| 404 API routes | Apache fallback routing and `/api/...` handling |
| Empty canvas after save | Browser API URL and network response |

## Development Checks

```bash
cd backend
php -l public/index.php
composer validate --no-check-publish

cd ../frontend
npm run build
```

GitHub Actions validates frontend build output and PHP syntax on pushes and pull requests.

---

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for setup and contribution guidance.

## Security

See [SECURITY.md](SECURITY.md) for supported versions and responsible disclosure instructions.

---

<p align="center">
  <strong>Draw Space</strong><br>
  A small room for big ideas.
</p>
