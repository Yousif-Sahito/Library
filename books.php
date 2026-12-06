<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';
$books = $pdo->query('SELECT * FROM books ORDER BY title')->fetchAll();
$categories = $pdo->query('SELECT DISTINCT category FROM books ORDER BY category')->fetchAll();
?>
<main class="container section">
    <div class="page-heading">
        <p class="eyebrow">Book catalogue</p>
        <h1>Browse Books</h1>
        <p>Search by title or author, then narrow the catalogue using the filters.</p>
    </div>
    <section class="filters" aria-label="Book filters">
        <label>Search <input id="book-search" type="search" placeholder="Title or author"></label>
        <label>Category
            <select id="category-filter">
                <option value="">All categories</option>
                <?php foreach ($categories as $row): ?><option value="<?= e($row['category']) ?>"><?= e($row['category']) ?></option><?php endforeach; ?>
            </select>
        </label>
        <label>Availability
            <select id="availability-filter">
                <option value="">Any availability</option>
                <option value="available">Available</option>
                <option value="unavailable">Unavailable</option>
            </select>
        </label>
        <button id="reset-filters" class="button secondary" type="button">Reset Filters</button>
    </section>
    <p id="no-books" class="no-results" hidden>No books match your filters.</p>
    <div class="book-grid" id="books-grid">
    <?php foreach ($books as $book): ?>
        <article class="book-card filterable-book"
            data-title="<?= e(strtolower($book['title'])) ?>"
            data-author="<?= e(strtolower($book['author'])) ?>"
            data-category="<?= e($book['category']) ?>"
            data-availability="<?= $book['available_copies'] > 0 ? 'available' : 'unavailable' ?>">
            <div class="book-cover <?= e(str_replace(' ', '-', strtolower($book['category']))) ?>"><span><?= e(substr($book['title'], 0, 1)) ?></span></div>
            <div class="book-content">
                <span class="category"><?= e($book['category']) ?></span>
                <h3><?= e($book['title']) ?></h3>
                <p>by <?= e($book['author']) ?></p>
                <p><?= (int)$book['total_copies'] ?> total | <?= (int)$book['available_copies'] ?> available</p>
                <span class="status <?= $book['available_copies'] > 0 ? 'available' : 'unavailable' ?>"><?= $book['available_copies'] > 0 ? 'Available' : 'Unavailable' ?></span>
                <?php if ($book['available_copies'] > 0): ?>
                    <a class="button small" href="borrow.php?book_id=<?= (int)$book['id'] ?>">Borrow</a>
                <?php else: ?>
                    <button class="button small" disabled>Unavailable</button>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

