<?php
require_once __DIR__ . '/config.php';

try {
    $pdo = getPDO();
    ensure_students_table();
    echo "<h2>Connection successful</h2>";
    echo "<p>Database: " . htmlspecialchars(DB_NAME) . " is available and students table exists (or was created).</p>";
    // Show a small sample count
    $stmt = $pdo->query('SELECT COUNT(*) as c FROM students');
    $row = $stmt->fetch();
    echo "<p>Students count: " . (int)$row['c'] . "</p>";
} catch (Exception $e) {
    echo "<h2>Connection failed</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}

?>
