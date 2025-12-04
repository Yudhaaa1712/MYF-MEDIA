<?php
require_once 'config/database.php';

try {
    // Truncate projects table to remove dummy data
    $pdo->exec("TRUNCATE TABLE projects");
    echo "Dummy data removed successfully. Projects table is now empty.<br>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
