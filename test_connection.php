<?php
// Place this file in your CultureStay project root.
// Place db.php inside the project's includes/ folder.

require_once __DIR__ . '/includes/db.php';

try {
    $stmt = $pdo->query('SELECT COUNT(*) AS total_users FROM users');
    $result = $stmt->fetch();

    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>CultureStay Database Test</title></head><body>';
    echo '<h1>Database connection successful!</h1>';
    echo '<p>Connected to <strong>culturestay_db</strong>.</p>';
    echo '<p>Number of sample users: <strong>' . htmlspecialchars((string) $result['total_users'], ENT_QUOTES, 'UTF-8') . '</strong></p>';
    echo '</body></html>';
} catch (PDOException $e) {
    http_response_code(500);
    error_log('CultureStay test query failed: ' . $e->getMessage());
    echo 'Connection worked, but the test query failed. Check that the SQL file was imported correctly.';
}
