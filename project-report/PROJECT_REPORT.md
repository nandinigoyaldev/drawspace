# DRAW SPACE — PROJECT REPORT

## 1. QR Code / Project Links

Add final deployment, source repository, and demonstration-video QR codes here after deployment.

## 2. Approved Synopsis

The separately supplied approved synopsis and proposal documents must be attached exactly as signed. This report package must not replace or alter those documents.

# CHAPTER 1: INTRODUCTION

The visual presentation uses an original voxel/block-building theme inspired by the appearance of construction games, using green, soil, stone, and pixel-like interface details without copying or embedding branded game assets.

## 1.1 Background

Draw Space is a browser-based personal digital drawing application. It uses HTML5 Canvas for drawing operations, JavaScript for pointer interactions and history, PHP/PDO for server-side REST operations, and PostgreSQL for persistent account and drawing storage.

## 1.2 Problem Statement

Temporary canvas content is lost when a browser page closes unless it is serialized and stored by a server. Draw Space addresses this by associating JSONB drawing data with an authenticated account and exposing owner-scoped save, open, update, and delete operations.

## 1.3 Objectives

- Provide account registration and login.
- Allow signed-in users to update profile details and change their password.
- Provide freehand pencil, eraser, line, rectangle, circle, text, and fill operations.
- Support colour, brush size, opacity, background, undo, redo, clear, and PNG export.
- Persist real drawing state in PostgreSQL rather than browser-only snapshots.
- Prevent access to drawings owned by another user.
- Separate presentation, API, and database responsibilities.

## 1.4 Scope

The implemented scope is one-account, personal drawing storage. Collaboration, sharing, cloud storage outside Neon/PostgreSQL, advanced layers, and version-history beyond undo/redo are not implemented.

## 1.5 Feasibility

### Technical Feasibility

The chosen stack is supported by Vercel static hosting, Render PHP containers, and Neon PostgreSQL.

### Economic Feasibility

The frontend and development tools use an open or free-tier suitable stack; production charges depend on provider usage.

### Operational Feasibility

The interface uses familiar authentication, gallery, toolbar, and canvas controls.

### Schedule Feasibility

The project is divided into frontend, API, database, deployment, testing, and report stages.

# CHAPTER 2: TOOLS AND DEVELOPMENT ENVIRONMENT

## 2.1 Hardware Requirements

| Component | Minimum | Purpose |
|---|---|---|
| Processor | Modern 64-bit processor | Browser, editor, PHP server |
| Memory | 4 GB RAM | Browser and development services |
| Storage | 5 GB available | Source, database and documentation |
| Input | Keyboard and pointing device | Application operation |

## 2.2 Actual Local Verification Environment

| Software | Recorded state |
|---|---|
| Operating system | macOS |
| PHP | 8.5.10 CLI |
| Composer | 2.10.3 |
| Node.js | 26.9.0 |
| PDO extensions | `pdo_pgsql` and `pgsql` detected |
| Frontend server | Python 3 HTTP server |

Deployment database and browser versions must be recorded after final deployment.

## 2.3 Technology Roles

- HTML5: pages, forms and canvas.
- CSS3: layout, design and responsive breakpoints.
- JavaScript: pointer input, canvas state and API calls.
- HTML5 Canvas: freehand and shape rendering.
- PHP: registration, login, validation and REST handling.
- PDO: prepared PostgreSQL database operations.
- Neon/PostgreSQL: relational and JSONB persistence.
- Vercel: static frontend delivery.
- Render: Dockerized PHP API delivery.

# CHAPTER 3: SYSTEM ANALYSIS

## 3.1 Existing System

Temporary browser canvases lose work after the page closes and generally do not provide authenticated, persistent ownership.

## 3.2 Proposed System

Draw Space provides public landing, registration and login pages, then an authenticated dashboard and drawing workspace.

## 3.3 Functional Requirements

| ID | Implemented requirement |
|---|---|
| FR-01 | Server validates and creates a user account |
| FR-02 | Server verifies password and issues an opaque token |
| FR-03 | Logout revokes the current token |
| FR-04 | Canvas workspace is available |
| FR-05 | Brush, eraser, line, rectangle, circle, text and fill tools |
| FR-06 | Drawing content can be created and edited |
| FR-07 | Title and JSONB data are saved |
| FR-08 | Dashboard lists only the current user's drawings |
| FR-09 | Owned drawings can be opened and updated |
| FR-10 | Owned drawings can be deleted |
| FR-11 | Drawing ID queries include the authenticated owner |

## 3.4 Non-Functional Requirements

- Passwords use `password_hash()` and `password_verify()`.
- SQL is parameterized through PDO.
- API errors do not expose database details.
- Opaque bearer tokens are random and stored as SHA-256 hashes.
- CORS is restricted to exact configured origins.
- Interfaces are responsive and keyboard-visible through focus states.

## 3.5 User Roles

Guest: landing, registration and login.

Authenticated user: dashboard, account settings, editor, save, open, update, delete and export.

## 3.6 Use Cases

Register, log in, draw, edit, undo, redo, clear, save, open, update, delete and log out.

# CHAPTER 4: SYSTEM DESIGN

## 4.1 Architecture

Presentation layer: static Vercel HTML/CSS/JavaScript.

Application layer: PHP REST API on Render.

Data layer: Neon/PostgreSQL.

See `diagrams/architecture.svg`, `diagrams/erd.svg`, and `diagrams/data-flow.svg`.

## 4.2 Database Design

`users` stores accounts and unique emails.

`drawings` stores the owner foreign key, title, JSONB drawing state, and timestamps.

`auth_tokens` stores the owner and SHA-256 token hash, expiry and creation timestamp.

Every update and delete query is scoped by both `drawing_id` and `user_id`.

## 4.3 Interface Design

The landing page introduces the product. Authentication pages share the brand. The dashboard contains a search, sort control and drawing gallery. The editor groups tools on the left, canvas in the center and properties on the right.

## 4.4 Workflow

Guest → register/login → bearer token → dashboard → create/open drawing → edit canvas → save JSONB → reopen/update/export/delete.

# CHAPTER 5: IMPLEMENTATION

## 5.1 Frontend

The frontend is contained in the `frontend/` directory. `api.js` adds the bearer token to protected requests. `editor.js` stores drawing elements in JSON, scales pointer coordinates to the logical 1200×800 canvas, previews shapes during pointer movement, and snapshots state for undo/redo.

## 5.2 Canvas Operations

- Pencil: polyline points.
- Eraser: background-colored stroke.
- Line: start/end coordinates.
- Rectangle: origin and width/height.
- Circle: center and radii.
- Text: browser text insertion with color and scaled size.
- Fill: updates the saved background color.
- Undo/redo: in-memory snapshots.
- Export: renders the JSON state into a 1200×800 PNG.

## 5.3 Backend

PHP routes public registration and login before bearer middleware. Protected routes call authentication middleware and pass the authenticated user to controllers. Drawing operations verify ownership in SQL.

## 5.4 Database Connectivity

`Database.php` parses `DATABASE_URL`, creates PDO with `pgsql`, uses SSL mode configuration, and enables exception mode. The Neon connection string is environment-only.

# CHAPTER 6: TESTING

Executed verification:

- PHP syntax: passed.
- JavaScript syntax: passed.
- Composer dependency setup: passed.
- PDO PostgreSQL extension detection: passed.
- `/health`: HTTP 200 passed.
- Frontend landing page: HTTP 200 passed.
- Favicon: HTTP 200 passed.
- CORS preflight: HTTP 204 passed.
- Responsive layouts and account-settings interactions: browser checks passed at mobile, tablet, and desktop widths using mocked API responses.
- GitHub Actions workflow added for frontend builds, Composer metadata validation, and PHP syntax checks; no remote workflow run is claimed yet.
- Database CRUD and account tests: not executed until a reachable Neon/local PostgreSQL database is configured.

See `TEST_RESULTS.md` and `TEST_CASES.csv`.

# CHAPTER 7: INPUT AND OUTPUT SCREENS

Browser captures are in `screenshots/`:

- `landing.png`
- `registration.png`
- `login.png`
- `editor.png`

These captures show the current frontend. Authenticated dashboard and saved-drawing screenshots require a running PostgreSQL/Neon-backed test account.

# CHAPTER 8: SECURITY

Passwords are hashed with PHP `password_hash()`. Raw opaque tokens are not stored in PostgreSQL; only SHA-256 token hashes are stored. Protected endpoints require a valid, unexpired token. Drawing operations include owner conditions. Input is validated, SQL uses prepared statements, and database internals are omitted from responses. CORS uses an environment allowlist.

Limitations:

- No database or penetration test has yet been executed in production.
- Browser bearer tokens in local storage are susceptible to a successful XSS attack.
- No automated rate limiting is implemented.
- Account email addresses are not verified.
- HTTPS is mandatory at deployment to protect authorization headers.

# CHAPTER 9: LIMITATIONS

- No collaboration or sharing.
- No server-side canvas rendering.
- No undo revision history after a page reload.
- No JPEG export or layers.
- Production test accounts and deployment remain required.

# CHAPTER 10: FUTURE SCOPE

Potential enhancements include sharing, WebSocket collaboration, layers, JPEG export, version history, server-side thumbnail generation, rate limiting, and post-logout browser cleanup.

# CHAPTER 11: CONCLUSION

Draw Space implements the proposed personal drawing workflow: public introduction, registration, login, private gallery, canvas editing, persistent JSONB storage, export, account settings, and ownership checks. Run the 15 recorded test cases against the final Neon database and deployment before reporting database-backed cases as passed.

# CHAPTER 12: REFERENCES

1. MDN Web Docs, Canvas API.
2. PHP Manual, Password Hashing.
3. PHP Manual, PDO.
4. PostgreSQL 16 Documentation.
5. Neon PostgreSQL Documentation.
6. Render Docker Web Services Documentation.
7. Vercel Static Projects Documentation.

# APPENDIX A

Attach signed approved synopsis exactly as approved.

# APPENDIX B

Attach signed proposal proforma and guide biodata.

# APPENDIX C

The complete source bundle is `COMPLETE_SOURCE_CODE.txt`.

# APPENDIX D

Database schema, deployment environment example, and deployment checklist are included in this package and the repository.
