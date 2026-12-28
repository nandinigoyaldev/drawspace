# Vercel, Render, and Neon Deployment Checklist

## Neon

1. Create a Neon project.
2. Copy the PostgreSQL connection string.
3. Run `backend/database/schema.sql`.
4. Verify tables: `users`, `drawings`, `auth_tokens`.
5. Test unique email and foreign-key constraints.

## Render

1. Create a Docker Web Service with `backend/` as root.
2. Set `DATABASE_URL`.
3. Set `ALLOWED_ORIGINS` to the exact Vercel origin.
4. Set `TOKEN_TTL_HOURS`.
5. Deploy and test `/health`.
6. Test HTTPS and CORS from the deployed frontend.

## Vercel

1. Set root directory to `frontend/`.
2. Set the API URL in the `draw-space-api` meta tag on all five HTML pages, or before `config.js` loads using `window.DRAW_SPACE_API_URL`.
3. Deploy and verify every page.
4. Verify the SVG favicon.
5. Test desktop and mobile layouts.

## Final acceptance

- Execute all registration, login, drawing, ownership and logout tests.
- Replace untested CSV statuses with actual results.
- Capture real dashboard and saved-drawing screenshots.
- Record provider URLs and software versions.
- Do not commit database credentials or bearer tokens.
