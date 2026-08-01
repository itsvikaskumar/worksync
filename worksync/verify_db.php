<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\verify_db.php

header('Content-Type: text/plain');

echo "=== WorkSync Database Connection Check ===\n";

try {
    require_once __DIR__ . '/config/db.php';
    echo "SUCCESS: Connected to database server successfully!\n";
    echo "Database: " . DB_NAME . "\n";
    
    // Check if tables exist
    $tables = ['users', 'projects', 'project_members', 'tasks', 'comments', 'notifications'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
        if ($stmt->fetch()) {
            $count = $pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
            echo " - Table '{$table}' exists with {$count} rows.\n";
        } else {
            echo " - WARNING: Table '{$table}' does NOT exist.\n";
        }
    }
} catch (Exception $e) {
    echo "FAILURE: Connection failed: " . $e->getMessage() . "\n";
}
?>
