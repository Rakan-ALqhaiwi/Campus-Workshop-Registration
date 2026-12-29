<?php
// Local development defaults; configure environment variables when needed.
$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';
$database = getenv('DB_NAME') ?: 'campus_workshop_db';

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Database connection failed. Start MySQL and check database configuration.");
}
mysqli_set_charset($conn, 'utf8mb4');
?>
