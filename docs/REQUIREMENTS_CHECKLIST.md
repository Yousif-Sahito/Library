# Requirements Checklist

| Requirement | Status | Evidence |
|---|---|---|
| Five primary pages | PASS | index.php, books.php, borrow.php, dashboard.php, about.php |
| Shared navigation and active state | PASS | includes/header.php |
| Database statistics | PASS | index.php and dashboard.php |
| 12 seeded books and zero-stock example | PASS | database.sql |
| Search/category/availability/reset | PASS | books.php and assets/js/script.js |
| Borrow form and server/client validation | PASS | borrow.php and assets/js/script.js |
| Atomic borrowing and duplicate prevention | PASS | borrow.php transaction and HTTP test |
| Return and duplicate-return protection | PASS | actions/return-book.php and HTTP test |
| Catalogue CRUD and delete-history restriction | PASS | actions/*.php and dashboard.php |
| Quantity guard for active loans | PASS | actions/edit-book.php and HTTP test |
| CSRF and POST-only mutations | PASS | csrf helpers and action endpoints |
| Escaped output and prepared statements | PASS | e() and PDO prepared statements |
| Responsive and mobile navigation | PASS | assets/css/style.css and assets/js/script.js |
| Documentation and viva guide | PASS | docs/ and README.md |
