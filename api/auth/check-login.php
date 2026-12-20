<?php
// Author: Alwyn Brown
// Created on: November 9, 2026

require_once __DIR__ . '/../../includes/db.php';
session_start();

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Empty Check
if ($email === '' || $password ==='') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Please enter your email and password']);
    exit;
}

// Looks up the user
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Wrong email or password']);
    exit;
}

// Password Check
if (!password_verify($password, $user['password'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Wrong email or password']);
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_firstname'] = $user['firstname'];
$_SESSION['user_lastname'] = $user['lastname'];
$_SESSION['user_role'] = $user['role'];

header('Content-Type: application/json');
echo json_encode(['success' => true, 'message' => 'Logged in.']);
exit;

