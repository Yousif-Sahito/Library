<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';
$stats = [
    'titles' => (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn(),
    'copies' => (int)$pdo->query('SELECT COALESCE(SUM(total_copies),0) FROM books')->fetchColumn(),
    'available' => (int)$pdo->query('SELECT COALESCE(SUM(available_copies),0) FROM books')->fetchColumn(),
    'active' => (int)$pdo->query("SELECT COUNT(*) FROM borrow_records WHERE status='Borrowed'")->fetchColumn(),
    'returned' => (int)$pdo->query("SELECT COUNT(*) FROM borrow_records WHERE status='Returned'")->fetchColumn(),
];
$loans = $pdo->query(
    'SELECT br.*, b.title FROM borrow_records br JOIN books b ON b.id = br.book_id ORDER BY br.created_at DESC, br.id DESC'
)->fetchAll();
$books = $pdo->query('SELECT * FROM books ORDER BY title')->fetchAll();
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$editBook = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
    $stmt->execute([$editId]);
    $editBook = $stmt->fetch() ?: null;
}
?>
<main class="container section">
    <div class="page-heading"><p class="eyebrow">Local demonstration dashboard</p><h1>Library Dashboard</h1></div>
    <div class="stats-grid dashboard-stats">
        <article class="stat-card"><strong><?= $stats['titles'] ?></strong><span>Book Titles</span></article>
        <article class="stat-card"><strong><?= $stats['copies'] ?></strong><span>Total Copies</span></article>
        <article class="stat-card"><strong><?= $stats['available'] ?></strong><span>Available Copies</span></article>
        <article class="stat-card"><strong><?= $stats['active'] ?></strong><span>Active Loans</span></article>
        <article class="stat-card"><strong><?= $stats['returned'] ?></strong><span>Returned Books</span></article>
    </div>
    <section class="dashboard-section">
        <h2>Borrowing Records</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Student</th><th>CMS ID</th><th>Book</th><th>Borrow Date</th><th>Due Date</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($loans as $loan): ?>
                    <tr>
                        <td><?= (int)$loan['id'] ?></td><td><?= e($loan['student_name']) ?></td><td><?= e($loan['cms_id']) ?></td><td><?= e($loan['title']) ?></td>
                        <td><?= e($loan['borrow_date']) ?></td><td><?= e($loan['due_date']) ?></td>
                        <td><span class="status <?= strtolower($loan['status']) ?>"><?= e($loan['status']) ?></span><?php if ($loan['status'] === 'Borrowed' && $loan['due_date'] < date('Y-m-d')): ?> <span class="overdue">Overdue</span><?php endif; ?></td>
                        <td><?php if ($loan['status'] === 'Borrowed'): ?><form method="post" action="actions/return-book.php" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="record_id" value="<?= (int)$loan['id'] ?>"><button class="button small return-button" type="submit">Return</button></form><?php else: ?><span>Returned</span><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$loans): ?><tr><td colspan="8">No borrowing records yet.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <section class="dashboard-section">
        <h2><?= $editBook ? 'Edit Book' : 'Add a Book' ?></h2>
        <form class="form-card compact" method="post" action="<?= $editBook ? 'actions/edit-book.php' : 'actions/add-book.php' ?>">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <?php if ($editBook): ?><input type="hidden" name="book_id" value="<?= (int)$editBook['id'] ?>"><?php endif; ?>
            <div class="form-grid">
                <label>Title <input name="title" maxlength="150" required value="<?= e($editBook['title'] ?? '') ?>"></label>
                <label>Author <input name="author" maxlength="120" required value="<?= e($editBook['author'] ?? '') ?>"></label>
                <label>Category <input name="category" maxlength="80" required value="<?= e($editBook['category'] ?? '') ?>"></label>
                <label>Total copies <input name="total_copies" type="number" min="0" max="100000" required value="<?= e((string)($editBook['total_copies'] ?? '1')) ?>"></label>
            </div>
            <button class="button" type="submit"><?= $editBook ? 'Save Changes' : 'Add Book' ?></button>
            <?php if ($editBook): ?><a class="button secondary" href="dashboard.php">Cancel edit</a><?php endif; ?>
        </form>
    </section>
    <section class="dashboard-section">
        <h2>Manage Catalogue</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Total</th><th>Available</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($books as $book): ?>
                    <tr><td><?= (int)$book['id'] ?></td><td><?= e($book['title']) ?></td><td><?= e($book['author']) ?></td><td><?= e($book['category']) ?></td><td><?= (int)$book['total_copies'] ?></td><td><?= (int)$book['available_copies'] ?></td>
                    <td><a class="table-action" href="dashboard.php?edit=<?= (int)$book['id'] ?>#">Edit</a>
                        <form method="post" action="actions/delete-book.php" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>"><button class="table-action delete-button" type="submit">Delete</button></form>
                    </td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

