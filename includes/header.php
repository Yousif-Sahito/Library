<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
$current = basename((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusReads - Smart Library Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <nav class="navbar container" aria-label="Primary navigation">
        <a class="brand" href="index.php" aria-label="CampusReads home">
            <span class="brand-mark" aria-hidden="true">CR</span>
            <span>CampusReads</span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-links">Menu</button>
        <div class="nav-links" id="nav-links">
            <a href="index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="books.php" class="<?= $current === 'books.php' ? 'active' : '' ?>">Books</a>
            <a href="borrow.php" class="<?= $current === 'borrow.php' ? 'active' : '' ?>">Borrow Book</a>
            <a href="dashboard.php" class="<?= $current === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="about.php" class="<?= $current === 'about.php' ? 'active' : '' ?>">About</a>
        </div>
    </nav>
</header>
<?php if ($flash): ?>
<div class="container">
    <div class="notice <?= e($flash['type']) ?>" role="status">
        <?= e($flash['message']) ?>
        <button class="notice-close" type="button" aria-label="Dismiss message">x</button>
    </div>
</div>
<?php endif; ?>

