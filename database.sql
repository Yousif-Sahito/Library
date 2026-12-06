CREATE DATABASE IF NOT EXISTS campusreads_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campusreads_db;

CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(120) NOT NULL,
    category VARCHAR(80) NOT NULL,
    total_copies INT UNSIGNED NOT NULL DEFAULT 0,
    available_copies INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT chk_books_stock CHECK (available_copies <= total_copies)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS borrow_records (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    book_id INT UNSIGNED NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    cms_id VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    returned_at DATETIME NULL,
    status ENUM('Borrowed','Returned') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_borrow_book_status (book_id, status),
    INDEX idx_borrow_cms_status (cms_id, book_id, status),
    CONSTRAINT fk_borrow_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT * FROM (
    SELECT 'Introduction to Algorithms' AS title, 'Thomas H. Cormen' AS author, 'Programming' AS category, 5 AS total_copies, 5 AS available_copies
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Introduction to Algorithms');

INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Clean Code', 'Robert C. Martin', 'Programming', 4, 4
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Clean Code');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Eloquent JavaScript', 'Marijn Haverbeke', 'Programming', 3, 3
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Eloquent JavaScript');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'HTML and CSS: Design and Build Websites', 'Jon Duckett', 'Web Engineering', 6, 6
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'HTML and CSS: Design and Build Websites');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Web Engineering', 'Gerti Kappel', 'Web Engineering', 3, 3
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Web Engineering');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Computer Networking: A Top-Down Approach', 'James F. Kurose', 'Computer Networks', 4, 4
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Computer Networking: A Top-Down Approach');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Data Communications and Networking', 'Behrouz A. Forouzan', 'Computer Networks', 3, 3
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Data Communications and Networking');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Operating System Concepts', 'Abraham Silberschatz', 'Operating Systems', 5, 5
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Operating System Concepts');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Modern Operating Systems', 'Andrew S. Tanenbaum', 'Operating Systems', 2, 2
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Modern Operating Systems');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Database System Concepts', 'Abraham Silberschatz', 'Database Systems', 4, 4
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Database System Concepts');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Fundamentals of Database Systems', 'Ramez Elmasri', 'Database Systems', 3, 3
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Fundamentals of Database Systems');
INSERT INTO books (title, author, category, total_copies, available_copies)
SELECT 'Discrete Mathematics and Its Applications', 'Kenneth H. Rosen', 'Mathematics', 0, 0
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Discrete Mathematics and Its Applications');

