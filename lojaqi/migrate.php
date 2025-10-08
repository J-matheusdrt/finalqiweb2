<?php
require_once __DIR__ . '/src/config/Database.php';

try {
    // Create database connection
    $database = new Database();
    $conn = $database->connect();
    
    // Read the SQL file
    $sql = file_get_contents(__DIR__ . '/src/config/database.sql');
    
    // Execute the SQL commands
    $conn->exec($sql);
    
    echo "Database tables created successfully!\n";
    
} catch(PDOException $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}