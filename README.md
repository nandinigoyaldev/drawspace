# Draw Space

Draw Space is a full-stack, browser-based creative workspace for creating, saving, reopening, updating, and exporting digital drawings. It uses a responsive vanilla JavaScript frontend, a PHP REST API, and PostgreSQL JSONB drawing storage.

## Features

- Original voxel/block-building visual theme across landing, authentication, dashboard, and editor
- User registration and login with password hashing
- Opaque bearer tokens stored as SHA-256 hashes
- Token expiration and logout revocation
- Personal drawing dashboard with search and sorting
- Account settings for updating name/email and changing the password
- Pencil, eraser, line, rectangle, circle, text, and background fill tools
- Brush size and opacity controls
- Real undo/redo history
- Canvas clearing with confirmation
- PNG export
- PostgreSQL-backed drawing data and ownership checks
- Responsive desktop, tablet, and mobile layouts
- Custom brand logo and SVG favicon

## Technology

- Frontend: HTML5, CSS3, vanilla JavaScript ES6+, HTML5 Canvas
- Backend: PHP 8.2+, Composer, PDO
- Database: PostgreSQL / Neon
- Frontend hosting: Vercel
- Backend hosting: Render

## Folder structure

```text
draw-space/
  frontend/
    index.html
    login.html
    register.html
    dashboard.html
    settings.html
    editor.html
    vercel.json
    scripts/
    assets/
      css/
      js/
      icons/
  backend/
    public/index.php
    src/
      Config/
      Controllers/
      Middleware/
      Helpers/
    database/schema.sql
    composer.json
    Dockerfile
    .env.example
  project-report/
    PROJECT_REPORT.md
    Draw_Space_Rewritten_Black_and_White.pdf
    COMPLETE_SOURCE_CODE.txt
  .github/workflows/ci.yml
  README.md
  CONTRIBUTING.md
  SECURITY.md
```

`project-report/` is the academic submission and evidence package. It is not required to run or deploy the application; keep it as one folder when submitting the repository.

## Local setup

Requirements:

- PHP 8.2 or later with `pdo_pgsql`
- Composer
- PostgreSQL or a Neon database
- A browser

1. Create the database schema:

```bash
# Replace the URL and run in your Neon or local PostgreSQL environment
psql "$DATABASE_URL" -f backend/database/schema.sql
```

2. Install backend dependencies:

```bash
cd backend
composer install
cp .env.example .env
```

The local PHP server can load exported environment variables:

```bash
export DATABASE_URL='postgresql://USER:PASSWORD@HOST/DATABASE?sslmode=require'
export ALLOWED_ORIGINS='http://localhost:5500,http://127.0.0.1:5500'
export TOKEN_TTL_HOURS='168'
php -S 127.0.0.1:8080 -t public public/index.php
```

3. Serve the frontend from a separate terminal:

```bash
cd frontend
python3 -m http.server 5500
```

Open `http://localhost:5500`. The frontend automatically uses `http://localhost:8080` for the API on localhost.

## Environment variables

| Variable | Required | Purpose |
|---|---:|---|
| `DATABASE_URL` | Yes | Neon/PostgreSQL connection string |
| `APP_ENV` | No | Runtime environment label |
| `APP_URL` | No | Public backend URL |
| `ALLOWED_ORIGINS` | Yes | Comma-separated exact frontend origins |
| `TOKEN_TTL_HOURS` | No | Authentication token lifetime; default 168 |

The Vercel build reads `DRAW_SPACE_API_URL` and emits it into a generated browser config. This variable is a public API origin, not a secret. Never put database credentials or authentication secrets in frontend variables.

For Vercel, set `DRAW_SPACE_API_URL` in the Vercel Project Environment Variables to the Render HTTPS origin, such as `https://draw-space-api.onrender.com`. Do not append `/api` or a path. Redeploy after setting or changing it. If the frontend and API origins differ, add the exact Vercel origin to Render's `ALLOWED_ORIGINS` environment variable.

## Neon setup

1. Create a Neon project and database.
2. Copy the pooled or direct PostgreSQL connection string.
3. Ensure it includes `sslmode=require`.
4. Run `backend/database/schema.sql` once.
5. Add `DATABASE_URL` to Render environment variables.

## Render deployment

1. Create a new Web Service from this repository.
2. Set the root directory to `backend`.
3. Render detects `Dockerfile`.
4. Add `DATABASE_URL`, `ALLOWED_ORIGINS`, `APP_URL`, `APP_ENV`, and `TOKEN_TTL_HOURS`.
5. Set `ALLOWED_ORIGINS` to the exact Vercel frontend origin, for example `https://draw-space.vercel.app`.
6. Deploy and verify `https://YOUR-SERVICE.onrender.com/health`.

The Docker image runs Apache on port 80 and routes requests to `public/index.php`.
It also forwards the `Authorization` header to PHP; authenticated API routes depend on this for bearer-token sessions.

## Vercel deployment

1. Import the repository in Vercel.
2. Set the Root Directory to `frontend`.
3. Use the `Other` framework preset and set the output directory to `dist`.
4. The configured build command (`npm run build`) injects `DRAW_SPACE_API_URL` into the static output.
5. Set `DRAW_SPACE_API_URL` to the Render HTTPS origin and redeploy after changing it.

Do not include `/api` in `DRAW_SPACE_API_URL`; API paths such as `/api/auth/login` are appended to it.

## API endpoints

| Method | Endpoint | Access | Purpose |
|---|---|---|---|
| POST | `/api/auth/register` | Public | Create account and session |
| POST | `/api/auth/login` | Public | Authenticate |
| POST | `/api/auth/logout` | Bearer token | Revoke current session |
| GET | `/api/auth/me` | Bearer token | Return current user |
| PUT | `/api/auth/profile` | Bearer token | Update account name and email |
| PUT | `/api/auth/password` | Bearer token | Change password and revoke all active sessions |
| GET | `/api/drawings` | Bearer token | List owned drawings |
| POST | `/api/drawings` | Bearer token | Create drawing |
| GET | `/api/drawings/{id}` | Bearer token | Open owned drawing |
| PUT | `/api/drawings/{id}` | Bearer token | Update owned drawing |
| DELETE | `/api/drawings/{id}` | Bearer token | Delete owned drawing |
| GET | `/health` | Public | Health check |

Send bearer authentication as `Authorization: Bearer <raw-token>`.

## Database tables

- `users`: account identity, unique email, password hash, creation timestamp
- `drawings`: drawing owner, title, JSONB drawing data, creation and update timestamps
- `auth_tokens`: user, SHA-256 token hash, expiration, creation timestamp

Foreign keys use cascading deletion. Drawing and token queries are parameterized and ownership-scoped.

## Security notes

Passwords use `password_hash()` and `password_verify()`. Raw auth tokens exist only in the browser and response. PostgreSQL stores only their SHA-256 hash. API responses avoid database details. CORS accepts exact configured origins.

This project does not currently implement email verification or login rate limiting. Treat it as a college/demo application, not as an authentication service for sensitive or high-risk use.

## GitHub checks

The GitHub Actions workflow builds the static frontend and checks PHP syntax and Composer metadata on pushes and pull requests. It does not connect to Neon or verify account and drawing flows; those require a configured test database and explicit integration testing.

## Troubleshooting

- `Database service unavailable`: verify `DATABASE_URL`, SSL, Neon access, and `pdo_pgsql`.
- CORS failure: add the exact browser origin to `ALLOWED_ORIGINS`, with no trailing slash.
- Authentication refresh failure: confirm the token is in local storage and the backend token TTL has not expired.
- 404 API routes: verify Apache fallback routing and that `/api/...` is served by `public/index.php`.
- Empty canvas after save: ensure the browser loaded the correct API URL and inspect the network response.

## Verification status

Run syntax and HTTP tests after configuring the database. The current environment has PHP and Composer but no PostgreSQL CLI. Database integration tests require a reachable PostgreSQL/Neon database and should be performed against the deployed or local database before reporting success.
