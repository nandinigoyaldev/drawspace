# PDF Report Alignment

The supplied PDF is a chapter-and-field template. The following table records which sections and features are supplied by the actual application and report package.

| PDF requirement | Status | Evidence/location |
|---|---|---|
| QR / project links | Deployment links not yet real | `PROJECT_REPORT.md`, section 1 |
| Approved synopsis | Source not available to insert | Signed document must be inserted separately |
| Introduction / feasibility | Included | `PROJECT_REPORT.md`, chapter 1 |
| Tools and environment | Included with actual verified versions | `PROJECT_REPORT.md`, chapter 2 |
| Existing and proposed system | Included | `PROJECT_REPORT.md`, chapter 3 |
| Functional/non-functional requirements | Included | `PROJECT_REPORT.md`, section 3.3 |
| User roles and use cases | Included | `PROJECT_REPORT.md`, sections 3.5–3.6 |
| Data-flow diagrams | Included | `diagrams/data-flow.svg` |
| Entity relationship diagram | Included | `diagrams/erd.svg` |
| Data dictionary | Included in report and schema | `PROJECT_REPORT.md`, `../backend/database/schema.sql` |
| System architecture | Included | `diagrams/architecture.svg` |
| Module design | Included | `PROJECT_REPORT.md`, chapter 4 |
| Database design | Included | PostgreSQL tables and indexes |
| Interface design | Included | All frontend pages |
| High-level workflow | Included | `PROJECT_REPORT.md`, section 4.4 |
| Project folder structure | Included and actual | `../README.md` |
| Frontend implementation | Included | `PROJECT_REPORT.md`, chapter 5 |
| Canvas operations | Implemented | Pencil, eraser, line, rectangle, circle, text, fill |
| Backend implementation | Included | PHP REST controllers and middleware |
| Database connectivity | Included | PDO/Neon/PostgreSQL |
| Program excerpts and source appendix | Included | `COMPLETE_SOURCE_CODE.txt` |
| Testing methodology | Included | `TEST_RESULTS.md` |
| 13 test cases | Included | `TEST_CASES.csv` |
| Test summary | Honest untested state recorded | `TEST_RESULTS.md` |
| Defects and corrections | Executed defects not yet deployed | No unsupported passes claimed |
| Registration screenshots | Included | `screenshots/registration.png` |
| Login screenshots | Included | `screenshots/login.png` |
| Workspace screenshot | Included | `screenshots/editor.png` |
| Landing screenshot | Included | `screenshots/landing.png` |
| Dashboard and saved-drawing screenshots | Pending configured database/browser account | Not fabricated |
| Future enhancements | Included | `PROJECT_REPORT.md`, chapter 10 |
| Conclusion | Included | `PROJECT_REPORT.md`, chapter 11 |
| References | Included | `PROJECT_REPORT.md`, chapter 12 |
| Complete source code | Included | `COMPLETE_SOURCE_CODE.txt` |
| SQL schema | Included | `../backend/database/schema.sql` |
| Appendix proposal/guide biodata | Source documents not provided | Must insert signed copies |

## Material folder differences

The supplied PDF mentions MySQL. The implementation intentionally follows the more recent Neon/PostgreSQL architecture requested by the project owner, so the report uses PostgreSQL, PDO, JSONB, and Neon consistently.

The PDF proposes individual PHP pages such as `register.php`, `login.php`, `workspace.php`, and drawing action pages. The actual project uses static frontend HTML and REST endpoints under `backend/public/index.php`. This is a valid modular implementation and is documented truthfully rather than showing files that do not exist.
