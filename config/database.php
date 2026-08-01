<?php
/**
 * Database Configuration
 * Simple Login System - config/database.php
 *
 * Establishes a PDO connection to the PostgreSQL "lab_login" database
 * using parameterized queries throughout the app (no raw SQL concatenation).
 */

// ---- Connection settings -------------------------------------------------
// Adjust these to match your local PostgreSQL installation.
// It is good practice to move these into environment variables in a real
// deployment, but plain constants are used here for lab simplicity.
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'lab_login');
define('DB_USER', 'postgres');
define('DB_PASS', 'akomismo'); // <-- change this

/**
 * Returns a PDO connection to the PostgreSQL database.
 * Throws a PDOException on failure, which is caught by the caller.
 *
 * @return PDO
 */
function getDBConnection(): PDO
{
    $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // use real prepared statements
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // Do not leak sensitive connection details to the browser.
        error_log('Database connection failed: ' . $e->getMessage());
        die('Database connection failed. Please contact the administrator.');
    }
}
