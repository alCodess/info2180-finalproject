<?php
// Author: Yolanne Allen (620180715)
session_start();
header('Content-Type: application/json');
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

// Sanitize
$title      = isset($_POST['title']) ? trim(strip_tags($_POST['title'])) : '';
$firstname  = isset($_POST['firstname']) ? trim(strip_tags($_POST['firstname'])) : '';
$lastname   = isset($_POST['lastname']) ? trim(strip_tags($_POST['lastname'])) : '';
$email      = isset($_POST['email']) ? trim($_POST['email']) : '';
$telephone  = isset($_POST['telephone']) ? trim(strip_tags($_POST['telephone'])) : '';
$company    = isset($_POST['company']) ? trim(strip_tags($_POST['company'])) : '';
$type       = isset($_POST['type']) ? trim($_POST['type']) : '';
$assignedTo = isset($_POST['assigned_to']) ? (int) $_POST['assigned_to'] : 0;

// Validate
$errors = [];

$validTitles = ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'];
if (!in_array($title, $validTitles)) {
    $errors[] = 'Please choose a valid title.';
}
if ($firstname === '' || !preg_match("/^[A-Za-z' -]+$/", $firstname)) {
    $errors[] = 'First name is required and can only contain letters.';
}
if ($lastname === '' || !preg_match("/^[A-Za-z' -]+$/", $lastname)) {
    $errors[] = 'Last name is required and can only contain letters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (!preg_match('/^[0-9+() -]{7,20}$/', $telephone)) {
    $errors[] = 'Please enter a valid telephone number.';
}
if ($company === '') {
    $errors[] = 'Company is required.';
}
if ($type !== 'Sales Lead' && $type !== 'Support') {
    $errors[] = 'Type must be Sales Lead or Support.';
}

// Check the assigned user exists
$check = $pdo->prepare("SELECT id FROM Users WHERE id = :id");
$check->execute([':id' => $assignedTo]);
if (!$check->fetch()) {
    $errors[] = 'Please choose a valid user to assign this contact to.';
}

if (count($errors) > 0) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Save
$sql = "INSERT INTO Contacts
        (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
        VALUES
        (:title, :firstname, :lastname, :email, :telephone, :company, :type, :assigned_to, :created_by, NOW(), NOW())";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':title'       => $title,
    ':firstname'   => $firstname,
    ':lastname'    => $lastname,
    ':email'       => $email,
    ':telephone'   => $telephone,
    ':company'     => $company,
    ':type'        => $type,
    ':assigned_to' => $assignedTo,
    ':created_by'  => $_SESSION['user_id']
]);

echo json_encode(['success' => true, 'message' => 'Contact added successfully.']);