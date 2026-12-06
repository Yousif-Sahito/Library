# CampusReads

CampusReads is a local PHP/MySQL library management demonstration for a university Web Engineering lab.

## Run locally
1. Start Apache and MySQL in XAMPP.
2. Open http://localhost/phpmyadmin/.
3. Import database.sql.
4. Open http://localhost/CampusReads/.

The default database settings are localhost, port 3306, database campusreads_db, username root, and a blank password. Edit config.php only if the local XAMPP configuration differs.

## Main pages
- index.php - Home
- books.php - Catalogue and live filters
- borrow.php - Validated borrowing form
- dashboard.php - Loans and catalogue CRUD
- about.php - Project information

## Screenshots
- Home page: docs/screenshots/home.png
- Book catalogue: docs/screenshots/catalogue.png
- Borrowing form: docs/screenshots/borrow-form.png
- Solved lab handout: docs/Web-Engineering-Lab-01-Solved.odt

## Safety
This demo has no login and is intended only for local use with fictional information. All mutations use POST and CSRF tokens. Borrowing, returns and quantity edits use transactions and row locks.
