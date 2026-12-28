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
5. Deploy. Copy the service's public `https://....onrender.com` URL from the Render service dashboard.
6. Open `<Render URL>/health`; proceed only when it reports `"database":"connected"`.
7. After deploying the current backend changes, send a request to `/api/auth/me` with `Authorization: Bearer deliberately-invalid-test-token`. It should respond `401` with `"Invalid or expired session"` (not `"Authentication required"`), confirming Apache passed the header through to PHP. Then test login using the browser.

## Vercel

1. Set root directory to `frontend/`.
2. Set Framework Preset to `Other`; `frontend/vercel.json` runs `npm run build` and serves `dist/`.
3. Add `DRAW_SPACE_API_URL` in Vercel Project Settings → Environment Variables, with value equal to the Render HTTPS origin only (example: `https://draw-space-api.onrender.com`). Do not append `/api` or a path.
4. Select Production scope. Preview deployments need their own allowed origins in Render if they are to call the API.
5. Redeploy after adding/changing the variable. The build intentionally fails if a Vercel build has no valid HTTPS API origin.
6. Verify all pages and the SVG favicon.

The static frontend cannot read a Vercel variable directly at browser runtime. The `frontend/scripts/build.js` build step serializes this public API origin into `dist/assets/js/runtime-config.js`; the URL is not a secret.

## Final acceptance

- Confirm Render `ALLOWED_ORIGINS` equals the exact production Vercel origin, including `https://` and excluding a trailing slash.
- Test browser registration, login, drawing save/open, ownership denial and logout.
- Check browser DevTools for CORS or network errors.
- Replace untested CSV statuses with actual results.
- Capture real dashboard and saved-drawing screenshots.
- Record provider URLs and software versions.
- Do not commit database credentials or bearer tokens.
