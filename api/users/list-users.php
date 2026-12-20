<?php
/*
 * Author: Alwyn Brown
 * Created: December 19, 2026
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/auth.php';

// Make sure the person is an administrator.
require_admin();

require_once __DIR__ . '/../../includes/db.php';

if (!isset($pdo)) {

    echo json_encode([
        'success' => false,
        'message' => 'Database connection is unavailable.'
    ]);

    exit;
}


// Get the users from the database, newest first.
try {

    $stmt = $pdo->prepare(
        'SELECT id, firstname, lastname, email, role, created_at
         FROM users
         ORDER BY created_at DESC'
    );

    // Execute the query.
    $stmt->execute();

    // Get all the users as an associative array.
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Send the users to JavaScript.
    echo json_encode([
        'success' => true,
        'message' => 'Users loaded successfully.',
        'data' => $users
    ]);

    exit;

} catch (PDOException $error) {

    // Return an error without exposing database details.
    echo json_encode([
        'success' => false,
        'message' => 'Unable to load users.'
    ]);

    exit;
}