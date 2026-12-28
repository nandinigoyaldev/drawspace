# Draw Space Project Report Package

This folder contains report and academic evidence aligned to the submitted Draw Space application.

## Contents

- `Draw_Space_Rewritten_Black_and_White.pdf` - supplied project-report reference copy
- `PDF_ALIGNMENT.md` - feature and folder-structure comparison with the supplied PDF
- `FEATURE_ALIGNMENT.csv` - implementation and verification matrix
- `PROJECT_REPORT.md` - implementation-aligned report with the report's chapter structure
- `TEST_RESULTS.md` - honest test evidence and limitations
- `TEST_CASES.csv` - 15 test cases
- `DEPLOYMENT_CHECKLIST.md` - Vercel, Render, and Neon checklist
- `COMPLETE_SOURCE_CODE.txt` - source-code appendix bundle
- `screenshots/` - browser captures from the locally served frontend
- `diagrams/` - editable SVG system diagrams

The Vercel frontend build requires the public Render origin in `DRAW_SPACE_API_URL`; the build validates it and writes browser configuration to the ignored `frontend/dist/` output. Vercel uses `frontend/vercel.json` to run the build and serve `dist/`.

This folder is the academic report and evidence package, not an application runtime directory. Keep it as the single `project-report/` folder in the repository submission.

No credential, password, or private database URL is included in this package.
