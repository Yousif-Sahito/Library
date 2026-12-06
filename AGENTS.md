# CampusReads

- CampusReads is a plain PHP/PDO/MySQL student project in XAMPP.
- Primary routes: index.php, books.php, borrow.php, dashboard.php, about.php.
- Shared rendering is in includes/header.php and includes/footer.php.
- Mutations are POST-only and located in actions/.
- Database configuration is in config.php.
- All stock changes use transactions and database row locks.
- Keep output escaped with e(), use csrfToken() and validateCsrf(), and use PRG for mutations.
- Do not add frameworks, external runtime dependencies or public authentication.
