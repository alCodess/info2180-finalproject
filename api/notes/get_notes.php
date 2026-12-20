<?php
require_once '../../includes/db.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in.']);
    exit;
}

$contact_id = isset($_GET['contact_id']) ? (int) $_GET['contact_id'] : 0;

if ($contact_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid contact ID.']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT n.comment,
               n.created_at,
               CONCAT(u.firstname, ' ', u.lastname) AS author_name
        FROM notes n
        INNER JOIN users u ON n.created_by = u.id
        WHERE n.contact_id = ?
        ORDER BY n.created_at DESC
    ");
    $stmt->execute([$contact_id]);
    $notes = $stmt->fetchAll();

    echo json_encode(['success' => true, 'notes' => $notes]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Unable to retrieve notes.']);
}