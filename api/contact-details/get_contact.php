<?php
// api/contact-details/get_contact.php
require_once '../../includes/db_connect.php';
session_start();

// --- SECURITY CHECK ---
// Uncomment the lines below for local testing if M1's login isn't ready yet
/*
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; 
}
*/

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$contact_id = $_GET['id'] ?? null;

if (!$contact_id) {
    echo json_encode(["status" => "error", "message" => "No ID provided"]);
    exit;
}

// Join tables to get the names of the creator and assignee
$stmt = $conn->prepare("
    SELECT c.*, 
           CONCAT(u1.firstname, ' ', u1.lastname) AS creator_name,
           CONCAT(u2.firstname, ' ', u2.lastname) AS assignee_name
    FROM contacts c
    LEFT JOIN users u1 ON c.created_by = u1.id
    LEFT JOIN users u2 ON c.assigned_to = u2.id
    WHERE c.id = :id
");
$stmt->execute(['id' => $contact_id]);
$contact = $stmt->fetch();

if ($contact) {
    echo json_encode(["status" => "success", "data" => $contact]);
} else {
    echo json_encode(["status" => "error", "message" => "Contact not found"]);
}
?>