<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
postOnly();
if (!validateCsrf()) { flash('error','Invalid security token.'); redirect('../dashboard.php'); }
$id = filter_var($_POST['book_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$title = trim((string)($_POST['title'] ?? ''));
$author = trim((string)($_POST['author'] ?? ''));
$category = trim((string)($_POST['category'] ?? ''));
$total = filter_var($_POST['total_copies'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
if ($id === false || $title === '' || strlen($title) > 150 || $author === '' || strlen($author) > 120 || $category === '' || strlen($category) > 80 || $total === false || $total > 100000) {
    flash('error','Invalid book details or quantity.');
    redirect('../dashboard.php');
}
try {
    $pdo->beginTransaction();
    $lock = $pdo->prepare('SELECT * FROM books WHERE id = ? FOR UPDATE');
    $lock->execute([$id]);
    $book = $lock->fetch();
    if (!$book) throw new RuntimeException('Book not found.');
    $active = $pdo->prepare("SELECT COUNT(*) FROM borrow_records WHERE book_id = ? AND status = 'Borrowed'");
    $active->execute([$id]);
    $activeCount = (int)$active->fetchColumn();
    if ($total < $activeCount) throw new RuntimeException('Total copies cannot be lower than active loans (' . $activeCount . ').');
    $available = $total - $activeCount;
    $update = $pdo->prepare('UPDATE books SET title=?, author=?, category=?, total_copies=?, available_copies=? WHERE id=?');
    $update->execute([$title, $author, $category, $total, $available, $id]);
    $pdo->commit();
    flash('success','Book updated successfully.');
} catch (RuntimeException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error',$exception->getMessage());
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error','The book could not be updated.');
}
redirect('../dashboard.php');

