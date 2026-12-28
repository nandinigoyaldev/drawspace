# Draw Space Test Evidence

This report distinguishes executed checks from deployment tests that still require Neon/PostgreSQL and browser credentials.

| Check | Executed | Result |
|---|---|---|
| PHP syntax | Yes | Passed |
| JavaScript syntax | Yes | Passed |
| Composer install/autoload | Yes | Passed |
| PostgreSQL PDO extension | Yes | Passed |
| `/health` | Yes | HTTP 200 |
| Landing HTTP response | Yes | HTTP 200 |
| Favicon HTTP response | Yes | HTTP 200 |
| CORS OPTIONS | Yes | HTTP 204 |
| Responsive page overflow | Yes | Landing, registration, login, dashboard, editor, and settings checked at 375px, 768px, and 1280px; no horizontal overflow |
| Mobile editor settings | Yes | Settings drawer opens and remains interactive at 375px and 768px |
| Account settings layout | Yes | Settings page checked at 375px, 768px, and 1280px; no horizontal overflow |
| Dashboard gallery rendering | Yes | Mock API returned one drawing; gallery rendered at all three viewport widths without overflow |
| Settings form interaction | Yes | Mock profile/password responses; profile updates in the summary, token clears, and password change prompts re-login |
| GitHub Actions workflow | No | Workflow added; remote GitHub run is pending. Its build, Composer, and PHP checks passed locally |
| JSONB response normalization | Yes | PHP unit probe confirmed string JSONB becomes an object with integer drawing ID |
| Registration database flow | No | Database not configured |
| Login database flow | No | Database not configured |
| Drawing CRUD | No | Database not configured |
| Ownership isolation | No | Database not configured |
| Token logout | No | Database not configured |
| Profile and password endpoints | No | Database-backed account updates require testing after deployment |
| Deployed browser testing | No | Deployment not yet performed |
| Deployed bearer-token header forwarding | Yes | Render returned “Invalid or expired session” for a deliberately invalid bearer token instead of “Authentication required”; valid-user flow remains untested |

No test case is marked passed merely because source code appears to implement it.
