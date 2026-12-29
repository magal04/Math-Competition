<?php
/**
 * Database connection for Math Competition.
 *
 * Local XAMPP defaults are provided for development. On a hosted server,
 * configure DB_HOST, DB_USER, DB_PASSWORD, and DB_NAME as environment variables.
 * Never commit real production credentials to GitHub.
 */

mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'math_competition';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    error_log('Math Competition database connection failed: ' . $conn->connect_error);
    http_response_code(500);
    exit('The application is temporarily unavailable. Please try again later.');
}

$conn->set_charset('utf8mb4');
