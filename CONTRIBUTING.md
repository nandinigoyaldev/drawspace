# Contributing

Draw Space is a small academic project. Keep changes focused and preserve the separation between the static frontend, PHP API, and PostgreSQL schema.

## Local setup

Follow the prerequisites and setup steps in [README.md](./README.md). Never commit `.env` files, database URLs, bearer tokens, or generated `frontend/dist/` and `backend/vendor/` directories.

## Before opening a pull request

Run the checks relevant to your change:

```bash
composer validate --no-check-publish --working-dir=backend
find backend/public backend/src -name '*.php' -print0 | xargs -0 -n1 php -l
cd frontend
DRAW_SPACE_API_URL=http://localhost:8080 npm run build
```

For frontend/API or schema changes, update the README and any affected project-report material. Document whether database-backed behavior was actually tested; do not mark a check passed based only on code inspection.

## Pull requests

- Explain the user-visible change and any deployment or schema steps.
- Include focused test results and note checks that require Neon credentials.
- Keep secrets and personal account data out of commits, screenshots, and issue reports.
