<?php
/**
 * Database config for Cure Grocery / Sales System
 * Compatible with PHP 8.x and Cloudflare D1
 */
require_once __DIR__ . '/../db_config.php';

try {
    $dbConfig = new DatabaseConnection();
    $db = $dbConfig->getPdo();
    $conn = $dbConfig->getMysqli();
    $mysqli = $conn;
} catch (Exception $e) {
    error_log("Database connection error: " . $e->getMessage());
    $db_connection_error = $e->getMessage();
}
?>