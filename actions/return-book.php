<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
postOnly();
if (!validateCsrf()) { flash('error','Invalid security token.'); redirect('../dashboard.php'); }
$recordId = filter_var($_POST['record_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($recordId === false) { flash('error','Invalid borrowing record ID.'); redirect('../dashboard.php'); }
try {
    $pdo->beginTransaction();
    $recordStmt = $pdo->prepare('SELECT book_id, status FROM borrow_records WHERE id = ?');
    $recordStmt->execute([$recordId]);
    $record = $recordStmt->fetch();
    if (!$record) throw new RuntimeException('Borrowing record not found.');
    $bookLock = $pdo->prepare('SELECT * FROM books WHERE id = ? FOR UPDATE');
    $bookLock->execute([(int)$record['book_id']]);
    $book = $bookLock->fetch();
    if (!$book) throw new RuntimeException('The associated book was not found.');
    $recheck = $pdo->prepare("SELECT status FROM borrow_records WHERE id = ? FOR UPDATE");
    $recheck->execute([$recordId]);
    $loan = $recheck->fetch();
    if (!$loan) throw new RuntimeException('Borrowing record not found.');
    if ($loan['status'] !== 'Borrowed') throw new RuntimeException('This record has already been returned.');
    $updateLoan = $pdo->prepare("UPDATE borrow_records SET status='Returned', returned_at=NOW() WHERE id=?");
    $updateLoan->execute([$recordId]);
    $updateBook = $pdo->prepare('UPDATE books SET available_copies = available_copies + 1 WHERE id=?');
    $updateBook->execute([(int)$record['book_id']]);
    $pdo->commit();
    flash('success','Book returned successfully.');
} catch (RuntimeException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error',$exception->getMessage());
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error','The book could not be returned.');
}
redirect('../dashboard.php');
