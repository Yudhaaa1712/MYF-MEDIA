<?php
require_once 'config/database.php';

try {
    // Add project_url column if it doesn't exist
    $pdo->exec("ALTER TABLE projects ADD COLUMN project_url VARCHAR(255) AFTER image_url");
    echo "Column 'project_url' added successfully.<br>";
} catch (PDOException $e) {
    echo "Column might already exist or error: " . $e->getMessage() . "<br>";
}
?>
