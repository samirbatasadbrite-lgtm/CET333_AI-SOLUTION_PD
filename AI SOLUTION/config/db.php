<?php
// config/db.php
// MySQL database connection configuration for AI-Solutions website

$host = 'localhost';
$db   = 'ai_solutions';
$user = 'root';
$pass = ''; // default XAMPP password is empty
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If the database has not been imported yet, show a friendly warning.
    die("Database Connection Error: " . $e->getMessage() . "<br><br><strong>Please verify that MySQL is running in XAMPP and that the database 'ai_solutions' has been created and seeded using 'database.sql'.</strong>");
}
?>
