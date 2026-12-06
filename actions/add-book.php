<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
postOnly();
if (!validateCsrf()) { flash('error','Invalid security token.'); redirect('../dashboard.php'); }

$title = trim((string)($_POST['title'] ?? ''));
$author = trim((string)($_POST['author'] ?? ''));
$category = trim((string)($_POST['category'] ?? ''));
$total = filter_var($_POST['total_copies'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
if ($title === '' || strlen($title) > 150 || $author === '' || strlen($author) > 120 || $category === '' || strlen($category) > 80) {
    flash('error','Enter valid title, author and category values.');
    redirect('../dashboard.php');
}
if ($total === false || $total > 100000) {
    flash('error','Total copies must be an integer from 0 to 100000.');
    redirect('../dashboard.php');
}
try {
    $stmt = $pdo->prepare('INSERT INTO books (title, author, category, total_copies, available_copies) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$title, $author, $category, $total, $total]);
    flash('success','Book added successfully.');
} catch (PDOException $exception) {
    flash('error','The book could not be added.');
}
redirect('../dashboard.php');

