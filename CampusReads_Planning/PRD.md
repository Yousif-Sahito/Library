# Product Requirements Document (PRD)
## CampusReads — Smart Library Management System
Version 1.0 | Web Engineering Lab 13 | Fall 2026

### Product vision
A simple local library website that lets campus students find available books and record loans without manually checking shelves or registers. Demonstrate course concepts in an understandable student-level implementation.

### Audience and needs
- Student: find a book by title, author or category; see availability; submit a borrowing form.
- Demo library operator: see records, return books, maintain the catalogue and monitor inventory.

### Goals and success measures
Five interconnected pages load through XAMPP; seeded books come from the real database; search/filter works; valid loans and returns update inventory; invalid operations are rejected; CRUD works; layouts remain usable on mobile and desktop; student can explain the complete flow. Measure via actual tests, not invented usage statistics.

### Scope and priorities
| Priority | Feature |
|---|---|
| Must | Home, Books, Borrow, Dashboard, About; navigation and responsive CSS |
| Must | JS search, category/availability filtering, form validation |
| Must | PHP backend and XAMPP MySQL/MariaDB database via PDO |
| Must | Borrow and return, stock consistency, real SQL statistics |
| Must | Catalogue CRUD, safe validation and error handling |
| Should | Overdue indicator, confirmations, mobile navigation, simple local book illustrations |
| Out of scope | Login, online payment, cloud hosting, AI, email delivery, external APIs, complex dashboards or frameworks |

### User journey
Home → Books → search/filter → Borrow → submit valid form → Dashboard → return book → availability restored. Operator can also add, edit or delete eligible catalogue entries from Dashboard.

### Page wireframes (rough, before coding)
- Home: header/navigation | welcome + explore button | three statistics | featured books | footer.
- Books: header | search + category + availability + reset | responsive book cards | footer.
- Borrow: header | labelled form with selected book and dates | submit + error/success feedback | footer.
- Dashboard: header | statistics | borrowing table and return buttons | book management form/table | footer.
- About: header | introduction | objectives | technologies | course/student details | footer.

### Design direction
Dark green navigation, white/light gray background, simple borders, ordinary buttons, system fonts and CSS book illustrations. Avoid professional landing-page effects, complex animations and purchased templates. Use a consistent student-project look and a mobile menu. Keep code readable.

### Delivery strategy
Inspect XAMPP → plan → schema and backend → frontend → integration → independent QA → review and retest → local deployment → screenshots and short report → final rubric audit. Use existing Apache/MySQL services and phpMyAdmin; no extra database server. Separate test database only if available and safe.

### Risks and limitations
XAMPP installation path, database credentials, ports and tool approvals may vary. Browser automation may be unavailable; document manual steps rather than invent evidence. The dashboard has no authentication and is for localhost with fictional data only. Student must review, personalize and understand the project in line with the manual's original-work instruction.

### Release acceptance
All required features implemented; five pages reachable; core database transactions actually verified; no unresolved critical defects; honest test report; source code, SQL, report, screenshots and demonstration guide ready. If environment blocks verification, label the project partially verified and list exact remaining actions.
