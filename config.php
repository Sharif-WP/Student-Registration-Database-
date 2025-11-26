<?php
// Database configuration - edit these values for your environment
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'registration_db');
define('DB_USER', 'root');
define('DB_PASS', '');

function getPDO()
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            // If DB doesn't exist, try to create it (local dev convenience)
            if ($e->getCode() == 1049) { // unknown database
                try {
                    $tmp = new PDO('mysql:host=' . DB_HOST, DB_USER, DB_PASS);
                    $tmp->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci');
                    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]);
                } catch (PDOException $e2) {
                    die('Database error: ' . htmlspecialchars($e2->getMessage()));
                }
            } else {
                die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
            }
        }
    }
    return $pdo;
}

function ensure_students_table()
{
    $pdo = getPDO();
    $sql = "CREATE TABLE IF NOT EXISTS students (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(191) NOT NULL,
        sex VARCHAR(10) NOT NULL,
        age TINYINT UNSIGNED NOT NULL,
        address VARCHAR(255) NOT NULL,
        year VARCHAR(50) NOT NULL,
        semester VARCHAR(50) NOT NULL,
        department VARCHAR(100) NOT NULL,
        course VARCHAR(150) NOT NULL,
        course_code VARCHAR(50) NOT NULL,
        registration_number VARCHAR(100) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $pdo->exec($sql);
}

// Convenience function for escaping output in templates
function e($v)
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?>
