(function () {
    'use strict';

    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function () {
            const open = navLinks.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', String(open));
        });
    }

    document.querySelectorAll('.notice-close').forEach(function (button) {
        button.addEventListener('click', function () { button.closest('.notice').remove(); });
    });

    const search = document.getElementById('book-search');
    const category = document.getElementById('category-filter');
    const availability = document.getElementById('availability-filter');
    const reset = document.getElementById('reset-filters');
    const books = Array.from(document.querySelectorAll('.filterable-book'));
    const noBooks = document.getElementById('no-books');

    function filterBooks() {
        if (!search || !category || !availability) return;
        const term = search.value.trim().toLowerCase();
        let visible = 0;
        books.forEach(function (book) {
            const titleMatch = book.dataset.title.includes(term) || book.dataset.author.includes(term);
            const categoryMatch = !category.value || book.dataset.category === category.value;
            const availabilityMatch = !availability.value || book.dataset.availability === availability.value;
            const show = titleMatch && categoryMatch && availabilityMatch;
            book.hidden = !show;
            if (show) visible++;
        });
        if (noBooks) noBooks.hidden = visible !== 0;
    }
    if (search) [search, category, availability].forEach(function (control) {
        control.addEventListener(control === search ? 'input' : 'change', filterBooks);
    });
    if (reset) reset.addEventListener('click', function () {
        search.value = ''; category.value = ''; availability.value = ''; filterBooks();
    });

    const borrowForm = document.getElementById('borrow-form');
    if (borrowForm) {
        borrowForm.addEventListener('submit', function (event) {
            const name = borrowForm.elements.student_name.value.trim();
            const cms = borrowForm.elements.cms_id.value.trim();
            const email = borrowForm.elements.email.value.trim();
            const bookId = borrowForm.elements.book_id.value;
            const borrowDate = borrowForm.elements.borrow_date.value;
            const dueDate = borrowForm.elements.due_date.value;
            const error = document.getElementById('borrow-form-error');
            const today = new Date();
            const todayText = today.getFullYear() + '-' + String(today.getMonth()+1).padStart(2,'0') + '-' + String(today.getDate()).padStart(2,'0');
            let message = '';
            if (!name || !cms || !email || !bookId || !borrowDate || !dueDate) message = 'All borrowing fields are required.';
            else if (!/^[A-Za-z0-9-]{3,30}$/.test(cms)) message = 'CMS ID must be 3–30 letters, digits or hyphens.';
            else if (!borrowForm.elements.email.checkValidity()) message = 'Enter a valid email address.';
            else if (borrowDate < todayText) message = 'Borrowing date cannot be in the past.';
            else if (dueDate <= borrowDate) message = 'Expected return date must be later than borrowing date.';
            if (message) { event.preventDefault(); error.textContent = message; }
            else { error.textContent = ''; }
        });
    }

    document.querySelectorAll('.delete-button').forEach(function (button) {
        button.addEventListener('click', function (event) {
            if (!window.confirm('Delete this book? This is only allowed when there is no borrowing history.')) event.preventDefault();
        });
    });
    document.querySelectorAll('.return-button').forEach(function (button) {
        button.addEventListener('click', function (event) {
            if (!window.confirm('Mark this borrowing record as returned?')) event.preventDefault();
        });
    });
})();
