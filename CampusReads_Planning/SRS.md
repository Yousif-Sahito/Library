# Software Requirements Specification (SRS)
## CampusReads — Online Library Management System
Version 1.0 | Web Engineering Lab 13 | Fall 2026 | Sukkur IBA University, Department of Computer Systems Engineering

### 1. Purpose and scope
Build an original, functional, student-level website for browsing a campus library, borrowing and returning books and managing its catalogue. This is a local academic demonstration, not a public production service. The manual permits an online library website and requires five interconnected pages, responsiveness, JavaScript, validated forms, backend and appropriate database integration.

### 2. Environment and constraints
- HTML5, CSS3, vanilla JavaScript, PHP (PDO), XAMPP Apache and XAMPP MySQL/MariaDB; phpMyAdmin for database import and inspection.
- No React, Node.js runtime, external APIs, frameworks, paid tools or cloud database. No internet required at runtime.
- Detect actual XAMPP path and port; typical Windows path C:\xampp. Default database host localhost, port 3306, user root, blank password only if the local configuration actually uses it. Do not change credentials or global settings. Keep configuration editable.
- Simple green/white/gray design, ordinary cards, tables and forms, shared header/footer. No excessive animations or commercial complexity.
- Local-only demo dashboard with fictional student information; no login required. Not suitable for public deployment.

### 3. Users and architecture
Students browse and submit borrowing forms; a demo library operator manages books and returns. Browser → Apache/PHP → PDO → XAMPP MySQL/MariaDB. PHP renders HTML and processes POST requests; JS enhances frontend interactions.

### 4. Functional requirements
| ID | Requirement | Acceptance criterion |
|---|---|---|
| FR01 | Home (index.php): introduction, featured books, navigation and live statistics | Counts reflect SQL data; links work |
| FR02 | Books (books.php): title, author, category, total and available copies | At least 12 seeded books displayed from DB; unavailable books cannot be borrowed |
| FR03 | Live JS search by title/author, category and availability filters, reset | Combined filters and no-result message work |
| FR04 | Borrow (borrow.php): student name, CMS ID, email, book, borrow date, due date | Book preselected from catalogue; client/server validation; success or helpful error |
| FR05 | Borrow transaction | Insert active record and decrement stock atomically; reject unavailable books and duplicate active loans for same CMS ID/book |
| FR06 | Dashboard (dashboard.php): statistics, loan table, returned/active status and return controls | New loan visible; return increments stock once and records actual return date |
| FR07 | Dashboard catalogue CRUD | Add, view, edit, delete books; reject deletion with loan history and reducing copies below active loans |
| FR08 | About (about.php): problem, objectives, features, stack, editable student/course details | Content present and reachable |
| FR09 | Shared navigation and mobile toggle | Every page reachable; active page indicated |
| FR10 | Responsive layout | Usable at 360, 768, 1024 and 1440 px; tables scroll within container |
| FR11 | Error and security handling | Prepared SQL, escaped output, CSRF, POST-only mutations, safe errors, confirmation for deletes/returns |

### 5. Validation and business rules
Names nonempty, reasonable length; CMS ID 3–30 letters/digits/hyphens; email valid; IDs positive and existing; dates valid calendar dates; borrow date today (or later), due date strictly after borrow date; copy quantities integers >=0. Use Asia/Karachi date handling. Validate all on server even when JS is disabled. Use POST-Redirect-GET and flash messages. Keep form errors understandable.

Borrowing, returning and quantity edits must use transactions. Acquire the same book row lock first for all related mutations; re-read and validate relevant loan state under lock. For return, identify book then lock book and re-read record; reject already returned. Compute active loans before changing total copies. Roll back on failure. Keep available = total − active loans. Preserve loan history. Use foreign key RESTRICT. Never silently repair inconsistent data or report false success.

### 6. Database specification
Database: campusreads_db. Engine InnoDB; utf8mb4. SQL must work in typical XAMPP MariaDB/MySQL.
- books: id INT AUTO_INCREMENT PK; title VARCHAR(150); author VARCHAR(120); category VARCHAR(80); total_copies INT UNSIGNED; available_copies INT UNSIGNED; created_at TIMESTAMP.
- borrow_records: id INT AUTO_INCREMENT PK; book_id INT FK books.id ON DELETE RESTRICT; student_name VARCHAR(100); cms_id VARCHAR(30); email VARCHAR(150); borrow_date DATE; due_date DATE; returned_at DATETIME NULL; status ENUM('Borrowed','Returned'); created_at TIMESTAMP. Index book_id/status and cms_id/book_id/status.
- Seed 12 titles across programming, web, networks, OS, databases and mathematics; include one zero-stock title. No real student data. No destructive DROP statements in setup. Avoid duplicate seeds on repeated import or document one-time seed behavior.
- Use separate campusreads_test_db for destructive tests; never touch unrelated databases.

### 7. Nonfunctional requirements
Semantic HTML, labels, keyboard focus, readable contrast, responsive CSS Grid/Flexbox, lightweight local assets. Readable beginner-friendly PHP and JS, concise comments, no unnecessary abstractions. Do not expose credentials or raw stack traces. Document demo-only access model.

### 8. Deliverables and verification
Source code, database.sql, README with phpMyAdmin import and XAMPP run steps, wireframes, report, technology list, real screenshots, demo/viva guide, actual test report and rubric checklist. Test all five routes; filters; validation; borrow/return; duplicate borrow/return; unavailable stock; CRUD; deletion restriction; invalid IDs; quantity limits; CSRF; escaping; SQL injection-like input; consistency; mobile/tablet/desktop; PHP syntax; JS syntax if available; DB failure. Mark PASS/FAIL/NOT RUN with evidence. No fabricated screenshots or guaranteed marks.

### 9. Traceability to manual rubric (100 marks)
Creativity 10: campus-specific use case; HTML 10: five semantic pages; CSS 15: responsive design; JS 15: filters and validation; backend 15: PHP actions; DB 10: schema and transactions; functionality/navigation 10: end-to-end flows; quality 5: organized code; testing/errors 5: documented verification; demonstration 5: report and live demo. Actual grading is instructor's decision.
