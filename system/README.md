# MyIntern Industrial Training Portal

KK34703 Web Engineering • Individual Project 1 • Modules 1–4

## Run on Windows with XAMPP

Use PHP 8.1 or newer with the pdo_mysql, fileinfo and mbstring extensions and a MySQL-compatible database. The local test stack used XAMPP PHP 8.2.12 and MariaDB 10.4.32. No Composer, Node, CDN, internet connection or URL rewriting is required.

1. Extract the ZIP. Open its top-level folder containing `database`, `system` and `report.pdf`.
2. Start MySQL in XAMPP. Import `database/database.sql` once into a fresh installation. One option is to start Apache, open phpMyAdmin, choose **Import** on the server home page, select the SQL file and click **Import**. The export creates and selects `myintern_lab`. It does not drop or clear existing tables. If a copy already exists, use the existing copy or a separate test instance.
3. Open PowerShell in the extracted top-level folder. Start PHP with the following command.

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8080 -t system
```

4. Open [MyIntern on localhost](http://127.0.0.1:8080/). Use **Create an account**. No student passwords or uploads are distributed.
5. Stop PHP with Ctrl+C. Alternatively, copy only the system folder to a new folder under XAMPP htdocs, start Apache and open its matching localhost URL. Keep the export and report outside the web root.

If phpMyAdmin is unavailable, open the XAMPP MySQL client on a fresh server with `C:\xampp\mysql\bin\mysql.exe -u root` and enter `source C:/path/to/database/database.sql` using the actual absolute path. The SQL file includes CREATE DATABASE and USE.

The app uses `myintern_lab` as its single database. The separate `myintern_db` export has incompatible versions of shared tables such as `students`, `companies` and `placements`; do not import it directly into `myintern_lab`. Module 6's logbook is integrated into the app's existing schema in `database/database.sql`.

The assignment hand-in uses one complete export: `database/database.sql`. Import it into a fresh database. For existing installations, `database/module5_update.sql`, `database/module6_update.sql` and `database/module7_update.sql` are optional module migrations; they update the same `myintern_lab` database rather than creating separate databases. Back up existing data before applying migrations.

## Configuration

The PHP process reads these optional environment variables. Set overrides in PowerShell before starting PHP, for example `$env:MYINTERN_DB_PORT = "3307"`.

| Variable | Local XAMPP default |
| --- | --- |
| MYINTERN_DB_HOST | 127.0.0.1 |
| MYINTERN_DB_PORT | 3306 |
| MYINTERN_DB_NAME | myintern_lab |
| MYINTERN_DB_USER | root |
| MYINTERN_DB_PASS | empty |

The default connection is for an isolated local lab. A dedicated user with SELECT, INSERT, UPDATE and DELETE on the lab database is preferable. Avoid storing any real secrets in PHP or SQL files. Set upload_max_filesize to at least 5M and post_max_size to at least 8M for the full upload range. Restart the server after changing php.ini. Set writable session and upload temporary directories.

## Demonstration

1. Register with made-up data, change the phone number and sign in again. The new number should be visible. Repeating a matric number or email is rejected.
2. Check one course and save. Reload, check the remaining entries and upload a harmless PDF of up to 5 MB. Confirm the saved credit total and download the transcript.
3. Choose Sabah and Web development. The two matching roles belong to Bayu Digital and Tamu Creative. Select a role to open an unsaved placement.
4. Provide increasing dates. Save a draft, then attach another harmless PDF and confirm. Reopen Placement and download the letter. A new company needs its own letter. Removing the placement leaves the transcript available.
5. Try a second student in a private window. The new account starts without the first student's progress or files.
6. Open Weekly logbook, save a draft for a week, edit it, and submit it. Sign in as the assigned academic supervisor, review that student, and mark the entry reviewed or approved with a comment. Sign in as the student again to see the resulting status and comment.

The ten employers are fictional. The checklist is a teaching example shared across programmes. Its six group totals come from [BLI01 section C](https://www.ums.edu.my/fki/media/attachments/2023/09/08/bli01---industrial-training-placement-choices.pdf#page=10), which refers to 2022/23. Six illustrative course entries come from the 2021/22 charts on the [FKI Software Engineering page](https://www.ums.edu.my/fki/index.php/what-we-offer/undergraduate/uh6481001). Other credits are grouped. These sources describe different sessions. Replace the courses rows with a verified cohort checklist before institutional use. The score is a self-check. Confirmation records the student's submission only.

The interface shows selected file names and reminds students to submit the form to upload them. JavaScript also provides immediate feedback for file size and extension, matching passwords and placement dates; the existing server-side validation remains authoritative. Deleting a placement or a document requires the existing confirmation checkbox and, when JavaScript is available, an additional confirmation prompt.

## How the application is organised

| Path | Responsibility |
| --- | --- |
| index.php and app/http.php | Route and method checks, session handling, CSRF, redirects and rendering |
| app/controllers/ | Profile, eligibility, company search, placement and PDF request handling |
| app/models/ | Prepared queries, rules, ownership, file storage and transactions |
| app/views/ | Escaped HTML, shared form fields, results and navigation |
| assets/ | PNG campus image and logo, responsive CSS, vanilla JavaScript and Public Sans with its OFL licence |

See report sections 2–3 for the architecture, entity relationships and transactions.

## Request reference

The entry point is `index.php?page=...`. Only login and registration are public. POST forms include a session CSRF token. Successful writes redirect with HTTP 303. Form validation returns a rendered page with feedback. A rejected CSRF token returns 403 and a wrong method returns 405.

| Page | Method | Purpose |
| --- | --- | --- |
| register, login | GET, POST | Show and process credentials |
| logout | POST | Destroy the current session |
| profile | GET, POST | Read or edit the signed-in student |
| eligibility | GET, POST | Read or save courses[] and optional multipart transcript |
| companies | GET | Render results for q, state and area |
| search | GET | Session-protected JSON used by the live search form |
| placement | GET, POST | Optional opportunity ID on GET. POST accepts draft, confirm or delete and an optional multipart letter |
| download | GET | Authenticated PDF attachment by kind, either transcript or letter |
| logbook | GET, POST | Create or edit a weekly draft, then submit it to the assigned academic supervisor for review |
| review | GET, POST | Also accepts `review_logbook` with an entry ID, status (`Reviewed` or `Approved`) and comment |

For example, `index.php?page=search&state=Sabah&area=Web%20development` returns HTTP 200 and JSON with numeric `count` and the escaped `html` partial. An empty search returns count 0 with an empty-state message. Search and download return 401 after sign-out. A missing document returns 404. This is a session-based HTML application with a small JSON endpoint.

## Limits

The 5 MB upload policy checks extension, detected MIME type, size and PDF markers. These checks cannot verify authenticity or scan for malware. The server stores bytes in 256 KiB database parts and forces attachment downloads. For a deployed service, use TLS, tighter server credentials and privileges, independent rate limits, scanned uploads, backups, retention rules and academic approval workflows. Never use real transcripts or sensitive details for a local class demonstration.
