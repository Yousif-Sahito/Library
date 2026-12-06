# Actual Test Report

Test environment: Windows 10, XAMPP Apache, PHP 8.5.13, PDO MySQL, MariaDB at 127.0.0.1:3306.

| Area | Case | Result | Evidence |
|---|---|---|---|
| Routes | Home, Books, Borrow, Dashboard, About | PASS | HTTP 200 from all five routes |
| Assets | CSS and JavaScript | PASS | Both assets returned HTTP 200 |
| PHP | Syntax on every PHP file | PASS | No syntax errors reported |
| Database | Seed | PASS | 12 titles; 42 total copies; 41 available before test loans |
| Borrow | Valid POST, stock decrement | PASS | Record 1 Borrowed; book 1 changed 5 to 4 copies |
| Borrow | Duplicate active loan | PASS | Server displayed active-loan rejection |
| Borrow | Return and stock increment | PASS | Record 1 Returned; book 1 restored from 4 to 5 |
| Borrow | Duplicate return | PASS | No second stock increment |
| CRUD | Add test book | PASS | Test book received id 13 |
| CRUD | Edit test book | PASS | Test book title edited then deleted |
| CRUD | Delete no-history book | PASS | Test book id 13 removed |
| CRUD | Quantity below active loans | PASS | Clean Code remained 4 total and 3 available under active loan |
| CRUD | Delete with history | PASS | Server rejected id 1 because history exists |
| Security | Invalid CSRF | PASS | Mutation rejected |
| Database | Stock invariant | PASS | 0 inconsistent books and 0 negative/over-total books after repair |
| JS | Syntax | PASS | `node --check assets/js/script.js` completed successfully |
| Browser | 360/768/1024/1440 viewport checks | NOT RUN | Automated browser interaction was not available; CSS breakpoints are present |
| Screenshots | Required image evidence | NOT RUN | No fabricated screenshots; use README/manual steps |

## Known limitation
Real browser automation and screenshot capture were not completed. The application is locally deployed and server/database behavior was verified through HTTP and SQL.
