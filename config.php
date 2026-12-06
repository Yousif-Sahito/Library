<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dbConfig = [
    'host' => '127.0.0.1',
    'port' => '3306',
    'database' => 'campusreads_db',
    'username' => 'root',
    'password' => '',
];

function databaseConnection(array $config): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['port'],
        $config['database']
    );

    return new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

try {
    $pdo = databaseConnection($dbConfig);
} catch (PDOException $exception) {
    http_response_code(500);
    require_once __DIR__ . '/includes/header.php';
    echo '<main class="container"><div class="notice error"><strong>Database unavailable</strong><p>CampusReads could not connect to MySQL. Start MySQL in XAMPP and import database.sql.</p></div></main>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

