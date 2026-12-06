# CampusReads Wireframes

## Home
Header/navigation -> hero with title and two buttons -> three database statistics -> featured book cards -> how-it-works steps -> footer.

## Books
Header -> page heading -> search/category/availability/reset controls -> responsive book cards -> footer.

## Borrow Book
Header -> heading -> labelled borrowing form -> submit feedback -> footer.

## Dashboard
Header -> five statistics -> borrowing records table -> add/edit book form -> catalogue management table -> footer.

## About
Header -> project introduction and objectives -> features and stack -> editable course/student details -> footer.

## Database Relationship
One books row can have many borrow_records rows. borrow_records.book_id is a foreign key to books.id with ON DELETE RESTRICT.
