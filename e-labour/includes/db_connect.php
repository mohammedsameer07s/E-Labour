<?php
// Database Configuration
define('DB_SERVER', 'localhost'); // Usually 'localhost'
define('DB_USERNAME', 'root');    // Your MySQL username (default is often 'root')
define('DB_PASSWORD', '');        // Your MySQL password (default is often empty)
define('DB_DATABASE', 'hire_labour_db'); // The database name you created

// Define upload path constant for easier access
define('UPLOAD_PATH', dirname(dirname(__FILE__)) . '/uploads/labour_images/'); // Filesystem path
define('UPLOAD_URL', '/e-labour/uploads/labour_images/'); // URL path

// Create database connection using MySQLi (compatible with PHP 5.4+)
$db = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

// Check connection
if (!$db) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Start session on all pages that include this file (or need sessions)
if (session_status() == PHP_SESSION_NONE) {
    // Set secure session configuration
    ini_set('session.cookie_httponly', 1);  // Prevent JavaScript access to session cookie
    ini_set('session.cookie_secure', 0);    // Set to 1 if using HTTPS only
    session_start();
}
?>