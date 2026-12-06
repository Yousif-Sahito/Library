<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';
$stats = [
    'titles' => (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn(),
    'available' => (int)$pdo->query('SELECT COALESCE(SUM(available_copies),0) FROM books')->fetchColumn(),
    'borrowed' => (int)$pdo->query("SELECT COUNT(*) FROM borrow_records WHERE status='Borrowed'")->fetchColumn(),
];
$featured = $pdo->query('SELECT * FROM books ORDER BY id LIMIT 6')->fetchAll();
?>
<main>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">Sukkur IBA University Library</p>
                <h1>Find your next book.<br><span>Borrow it simply.</span></h1>
                <p>CampusReads helps students browse the catalogue, check availability and keep track of borrowed books.</p>
                <div class="hero-actions">
                    <a class="button" href="books.php">Explore Books</a>
                    <a class="button secondary" href="borrow.php">Borrow Book</a>
                </div>
            </div>
            <div class="hero-card" aria-label="CampusReads feature">
                <div class="library-illustration"><span>CampusReads</span></div>
            </div>
        </div>
    </section>
    <section class="container section">
        <div class="stats-grid">
            <article class="stat-card"><strong><?= $stats['titles'] ?></strong><span>Total Book Titles</span></article>
            <article class="stat-card"><strong><?= $stats['available'] ?></strong><span>Available Copies</span></article>
            <article class="stat-card"><strong><?= $stats['borrowed'] ?></strong><span>Currently Borrowed</span></article>
        </div>
    </section>
    <section class="container section">
        <div class="section-heading"><div><p class="eyebrow">Library catalogue</p><h2>Featured Books</h2></div><a href="books.php">View all books</a></div>
        <div class="book-grid">
        <?php foreach ($featured as $book): ?>
            <article class="book-card">
                <div class="book-cover <?= e(str_replace(' ', '-', strtolower($book['category']))) ?>">
                    <span><?= e(substr($book['title'], 0, 1)) ?></span>
                </div>
                <div class="book-content">
                    <span class="category"><?= e($book['category']) ?></span>
                    <h3><?= e($book['title']) ?></h3>
                    <p><?= e($book['author']) ?></p>
                    <p><strong><?= (int)$book['available_copies'] ?></strong> of <?= (int)$book['total_copies'] ?> available</p>
                    <?php if ($book['available_copies'] > 0): ?>
                        <a class="button small" href="borrow.php?book_id=<?= (int)$book['id'] ?>">Borrow</a>
                    <?php else: ?>
                        <button class="button small" disabled>Unavailable</button>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    </section>
    <section class="container section how">
        <p class="eyebrow">Simple process</p>
        <h2>How CampusReads Works</h2>
        <div class="steps">
            <article><span>1</span><h3>Browse</h3><p>Search the catalogue and check real-time availability.</p></article>
            <article><span>2</span><h3>Borrow</h3><p>Submit the borrowing form with your student details.</p></article>
            <article><span>3</span><h3>Track</h3><p>View active loans and return books from the dashboard.</p></article>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

