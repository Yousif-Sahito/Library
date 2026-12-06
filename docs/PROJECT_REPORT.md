# CampusReads - Project Report

## Title
CampusReads — Smart Library Management System

## Editable details
- Student name: [Add student name]
- CMS ID: [Add CMS ID]
- Section: [Add section]
- Instructor name: [Add instructor name]
- University: Sukkur IBA University
- Department: Department of Computer Systems Engineering
- Course: Web Engineering Lab 13

## Introduction
CampusReads is a local library catalogue and loan management website. It allows students to browse books and submit borrowing requests, while the dashboard displays loans and manages the catalogue.

## Problem
Physical browsing and manual registers make availability and borrowing history difficult to verify.

## Objectives
- Demonstrate HTML, CSS and JavaScript.
- Use PHP and PDO for server-side processing.
- Use MySQL InnoDB for persistent relational data.
- Implement transactional borrow, return and catalogue operations.
- Provide responsive navigation and layouts.

## Technology and architecture
Browser → HTML/CSS/JavaScript → Apache/PHP → PDO → MySQL. The database contains books and borrow_records. borrow_records.book_id is a foreign key with RESTRICT behavior.

## Features
The home page shows database statistics and featured books. The books page has live title/author search and category/availability filters. Borrowing validates input, prevents duplicate active loans and uses transactions. The dashboard provides loans, returns and CRUD. The about page documents the project.

## Challenges and limitations
Local XAMPP configuration, database availability and browser/screenshot automation were environment concerns. CampusReads is intentionally local-only and has no production authentication.

## Conclusion
The implemented project satisfies the practical requirements and was verified by PHP lint, HTTP route checks and live MySQL mutation checks.
