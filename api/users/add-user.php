<?php
/*
 * Author: Alwyn Brown
 * Created: November 9, 2026
 */

// Load the authentication functions.
require_once __DIR__ . '/../../includes/auth.php';

// Check whether the person is an administrator.
require_admin();


$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = trim($_POST['role'] ?? '');


// Check whether all fields have been filled in.
if (
    $firstname === '' ||
    $lastname === '' ||
    $email === '' ||
    $password === '' ||
    $role === ''
) {

    // Tell the browser that the response contains JSON.
    header('Content-Type: application/json');

    // Send an error message.
    echo json_encode([
        'success' => false,
        'message' => 'Please complete all fields.'
    ]);

    // Stop the script.
    exit;
}


// Check whether the email address is valid.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    // Tell the browser that the response contains JSON.
    header('Content-Type: application/json');

    // Send an error message.
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid email address.'
    ]);

    // Stop the script.
    exit;
}


// Check whether the selected role is allowed.
if ($role !== 'Admin' && $role !== 'Member') {

    // Tell the browser that the response contains JSON.
    header('Content-Type: application/json');

    // Send an error message.
    echo json_encode([
        'success' => false,
        'message' => 'Please select a valid role.'
    ]);

    // Stop the script.
    exit;
}


// Check whether the password meets the requirements.
$passwordPattern = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/';

if (!preg_match($passwordPattern, $password)) {

    header('Content-Type: application/json');

    // Send an error message.
    echo json_encode([
        'success' => false,
        'message' => 'Password must be at least 8 characters and contain a capital letter, a lowercase letter and a number.'
    ]);

    // Stop the script.
    exit;
}


require_once __DIR__ . '/../../includes/db.php';


$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');

$stmt->execute([$email]);

$existingUser = $stmt->fetch();


// Stop if another user already has this email.
if ($existingUser) {

    // Tell the browser that the response contains JSON.
    header('Content-Type: application/json');

    // Send an error message.
    echo json_encode([
        'success' => false,
        'message' => 'A user with this email already exists.'
    ]);

    // Stop the script.
    exit;
}


// Hash the password before storing it in the database.
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


// Prepare the SQL statement to insert the new user.
$stmt = $pdo->prepare(
    'INSERT INTO users (firstname, lastname, email, password, role)
     VALUES (?, ?, ?, ?, ?)'
);


// Execute the query using the submitted information.
$stmt->execute([
    $firstname,
    $lastname,
    $email,
    $hashedPassword,
    $role
]);


// Tell the browser that the response contains JSON.
header('Content-Type: application/json');

// Send a successful response.
echo json_encode([
    'success' => true,
    'message' => 'User added successfully.'
]);

// Stop the script.
exit;