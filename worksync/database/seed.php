<?php
// C:\Users\ABHINAV\.gemini\antigravity\scratch\worksync\database\seed.php

require_once __DIR__ . '/../config/db.php';

try {
    // Read and execute schema
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($schema);
    echo "Database schema created/verified successfully.<br>";

    // Clear existing data to allow fresh seeding
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE comments;");
    $pdo->exec("TRUNCATE TABLE notifications;");
    $pdo->exec("TRUNCATE TABLE tasks;");
    $pdo->exec("TRUNCATE TABLE project_members;");
    $pdo->exec("TRUNCATE TABLE projects;");
    $pdo->exec("TRUNCATE TABLE users;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "Existing tables truncated.<br>";

    // Define users to seed with secure passwords, Indian names, mobile numbers and emails
    $usersToSeed = [
        [
            'name' => 'Rahul Sharma',
            'email' => 'rahul.sharma@example.com',
            'password' => password_hash('Rahul@Sharma#Sync2026!', PASSWORD_BCRYPT),
            'role' => 'Admin',
            'phone' => '+91 9876543210'
        ],
        [
            'name' => 'Priya Verma',
            'email' => 'priya.verma@example.com',
            'password' => password_hash('Priya@Verma#Sync2026!', PASSWORD_BCRYPT),
            'role' => 'Manager',
            'phone' => '+91 8765432109'
        ],
        [
            'name' => 'Amit Kumar',
            'email' => 'amit.kumar@example.com',
            'password' => password_hash('Amit@Kumar#Sync2026!', PASSWORD_BCRYPT),
            'role' => 'Team Lead',
            'phone' => '+91 7654321098'
        ],
        [
            'name' => 'Neha Singh',
            'email' => 'neha.singh@example.com',
            'password' => password_hash('Neha@Singh#Sync2026!', PASSWORD_BCRYPT),
            'role' => 'Employee',
            'phone' => '+91 6543210987'
        ]
    ];

    // Insert users
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (:name, :email, :password, :role, :phone)");
    foreach ($usersToSeed as $user) {
        $stmt->execute([
            ':name' => $user['name'],
            ':email' => $user['email'],
            ':password' => $user['password'],
            ':role' => $user['role'],
            ':phone' => $user['phone']
        ]);
        echo "Seeded user: {$user['name']} ({$user['role']})<br>";
    }

    echo "Seeding completed successfully!";
} catch (PDOException $e) {
    echo "Seeding failed: " . $e->getMessage();
}
?>
