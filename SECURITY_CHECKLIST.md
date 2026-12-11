# Security checklist — The Meridian News App (ECS303)

| # | Risk (OWASP) | Protection in this project | Where | How it was checked |
|---|---|---|---|---|
| 1 | SQL injection | Every query with user input uses PDO prepared statements with `?` placeholders | all pages, `includes/functions.php` | Tried `' OR '1'='1` in search, category and id: no extra rows, no errors |
| 2 | Cross-site scripting (XSS) | All output goes through `e()` (`htmlspecialchars`) | all pages | Saved `<script>` in an article title, signup name and search: shown as text, not run |
| 3 | Plain-text passwords | `password_hash()` to store, `password_verify()` to check | `signup.php`, `login.php`, `admin/login.php`, `db/set_admin_password.php` | Stored values are 60-character bcrypt hashes |
| 4 | Session fixation | `session_regenerate_id(true)` after every successful login | `login.php`, `admin/login.php` | Code review |
| 5 | Logout | POST + token, clears `$_SESSION`, cookie and session | `logout.php`, `admin/logout.php` | Pages show logged-out state afterwards; GET does not log out |
| 6 | CSRF | Hidden token in every state-changing form, checked with `csrf_check()` | `includes/auth.php`, all POST forms | POST without token returns 400 |
| 7 | Broken access control | `require_admin()` at the top of each admin page; readers have no admin session | `admin/*.php` | Logged-out and reader requests redirected; reader POSTs changed no data |
| 8 | Insecure file upload | Real MIME type check (`finfo`), only JPG/PNG/WebP, max 2 MB, random file name, PHP blocked in `uploads/` (Apache) | `admin/article_form.php`, `uploads/.htaccess` | PHP renamed to .png, SVG, GIF and a 3 MB file were all rejected |
| 9 | Weak input handling | Server-side validation on every form; non-text form values rejected (`post_str()`) | all forms | Empty, short, array and invalid-category inputs rejected |
| 10 | Brute-force login | 5 wrong tries, then a one-minute lock | `includes/auth.php` | 6th attempt showed "Too many attempts" |
| 11 | Privilege escalation at sign-up | Role is always `reader`; the form's role field is ignored | `signup.php` | Posted `role=admin`, account stayed reader |
| 12 | Secrets in code | Database login lives in `includes/config.local.php` (ignored by Git); admin password is typed hidden and never stored in a file | `includes/config.php` | Searched the project for the old password: none |
| 13 | Exposed files | `.htaccess` blocks `includes/`, `db/`, `database/`, dot-files and directory listings; `db/` scripts run from the command line only | `.htaccess`, `includes/.htaccess`, `db/.htaccess`, `database/.htaccess` | Tested through Apache: 403 / 404 |

## Not covered
- HTTPS (needed on a real server).
- Rate limiting beyond the simple login lock.
- Roles reporter and editor (a later course stage).
