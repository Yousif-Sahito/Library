<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';

$errors = [];
$values = [
    'student_name' => '',
    'cms_id' => '',
    'email' => '',
    'book_id' => (string)($_GET['book_id'] ?? ''),
    'borrow_date' => date('Y-m-d'),
    'due_date' => date('Y-m-d', strtotime('+7 days')),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf()) {
        $errors[] = 'Invalid or expired security token. Please reload and try again.';
    }
    foreach ($values as $key => $unused) {
        $values[$key] = trim((string)($_POST[$key] ?? ''));
    }

    if ($values['student_name'] === '' || mb_strlen($values['student_name']) > 100 || preg_match('/[^\pL\pN\s\'-.]/u', $values['student_name'])) {
        $errors[] = 'Enter a valid student name (maximum 100 characters).';
    }
    if (!preg_match('/^[A-Za-z0-9-]{3,30}$/', $values['cms_id'])) {
        $errors[] = 'CMS ID must be 3–30 letters, digits or hyphens.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 150) {
        $errors[] = 'Enter a valid email address.';
    }
    $bookId = filter_var($values['book_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($bookId === false) {
        $errors[] = 'Select a valid book.';
    }
    $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Karachi'));
    $borrowDate = DateTimeImmutable::createFromFormat('!Y-m-d', $values['borrow_date']);
    $dueDate = DateTimeImmutable::createFromFormat('!Y-m-d', $values['due_date']);
    $validBorrowDate = $borrowDate && $borrowDate->format('Y-m-d') === $values['borrow_date'];
    $validDueDate = $dueDate && $dueDate->format('Y-m-d') === $values['due_date'];
    if (!$validBorrowDate) {
        $errors[] = 'Enter a valid borrowing date.';
    } elseif ($borrowDate < $today) {
        $errors[] = 'Borrowing date cannot be in the past.';
    }
    if (!$validDueDate) {
        $errors[] = 'Enter a valid expected return date.';
    } elseif ($validBorrowDate && $dueDate <= $borrowDate) {
        $errors[] = 'Expected return date must be later than the borrowing date.';
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();
            $bookStmt = $pdo->prepare('SELECT * FROM books WHERE id = ? FOR UPDATE');
            $bookStmt->execute([$bookId]);
            $book = $bookStmt->fetch();
            if (!$book) {
                throw new RuntimeException('The selected book does not exist.');
            }
            if ((int)$book['available_copies'] < 1) {
                throw new RuntimeException('This book is currently unavailable.');
            }
            $duplicate = $pdo->prepare("SELECT COUNT(*) FROM borrow_records WHERE book_id = ? AND cms_id = ? AND status = 'Borrowed'");
            $duplicate->execute([$bookId, $values['cms_id']]);
            if ((int)$duplicate->fetchColumn() > 0) {
                throw new RuntimeException('This student already has an active loan for this book.');
            }

            $insert = $pdo->prepare(
                'INSERT INTO borrow_records (book_id, student_name, cms_id, email, borrow_date, due_date, status)
                 VALUES (?, ?, ?, ?, ?, ?, \'Borrowed\')'
            );
            $insert->execute([
                $bookId, $values['student_name'], $values['cms_id'], $values['email'],
                $values['borrow_date'], $values['due_date'],
            ]);
            $update = $pdo->prepare('UPDATE books SET available_copies = available_copies - 1 WHERE id = ?');
            $update->execute([$bookId]);
            $pdo->commit();
            flash('success', 'Book borrowed successfully. You can view it in the Dashboard.');
            redirect('dashboard.php');
        } catch (RuntimeException $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = $exception->getMessage();
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'The borrowing could not be saved. Please try again.';
        }
    }
}
$books = $pdo->query('SELECT id, title, available_copies FROM books ORDER BY title')->fetchAll();
?>
<main class="container section">
    <div class="page-heading">
        <p class="eyebrow">Student loan form</p>
        <h1>Borrow a Book</h1>
    </div>
    <?php if ($errors): ?><div class="notice error"><strong>Please fix the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form id="borrow-form" class="form-card" method="post" action="borrow.php" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="form-grid">
            <label>Student name <input name="student_name" maxlength="100" value="<?= e($values['student_name']) ?>" required></label>
            <label>CMS ID <input name="cms_id" maxlength="30" value="<?= e($values['cms_id']) ?>" pattern="[A-Za-z0-9-]{3,30}" required></label>
            <label>Email address <input name="email" type="email" maxlength="150" value="<?= e($values['email']) ?>" required></label>
            <label>Selected book
                <select name="book_id" required>
                    <option value="">Choose a book</option>
                    <?php foreach ($books as $book): ?>
                        <option value="<?= (int)$book['id'] ?>" <?= (string)$book['id'] === $values['book_id'] ? 'selected' : '' ?> <?= (int)$book['available_copies'] < 1 ? 'disabled' : '' ?>>
                            <?= e($book['title']) ?> (<?= (int)$book['available_copies'] ?> available)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Borrowing date <input name="borrow_date" type="date" value="<?= e($values['borrow_date']) ?>" required></label>
            <label>Expected return date <input name="due_date" type="date" value="<?= e($values['due_date']) ?>" required></label>
        </div>
        <p id="borrow-form-error" class="form-error" role="alert"></p>
        <button class="button" type="submit">Submit Borrowing Request</button>
    </form>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

