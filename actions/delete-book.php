<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
postOnly();
if (!validateCsrf()) { flash('error','Invalid security token.'); redirect('../dashboard.php'); }
$id = filter_var($_POST['book_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) { flash('error','Invalid book ID.'); redirect('../dashboard.php'); }
try {
    $pdo->beginTransaction();
    $lock = $pdo->prepare('SELECT id FROM books WHERE id = ? FOR UPDATE');
    $lock->execute([$id]);
    if (!$lock->fetch()) throw new RuntimeException('Book not found.');
    $history = $pdo->prepare('SELECT COUNT(*) FROM borrow_records WHERE book_id = ?');
    $history->execute([$id]);
    if ((int)$history->fetchColumn() > 0) throw new RuntimeException('A book with borrowing history cannot be deleted.');
    $delete = $pdo->prepare('DELETE FROM books WHERE id = ?');
    $delete->execute([$id]);
    $pdo->commit();
    flash('success','Book deleted successfully.');
} catch (RuntimeException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error',$exception->getMessage());
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error','The book could not be deleted.');
}
redirect('../dashboard.php');

