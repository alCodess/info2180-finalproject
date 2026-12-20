<?php
require_once '../../includes/db.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in.']);
    exit;
}

$contact_id = isset($_POST['contact_id']) ? (int) $_POST['contact_id'] : 0;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
$user_id = (int) $_SESSION['user_id'];

if ($contact_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid contact ID.']);
    exit;
}

if ($comment === '') {
    echo json_encode(['success' => false, 'message' => 'Comment is required.']);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO notes (contact_id, comment, created_by, created_at)
        VALUES (?, ?, ?, NOW())
    ");
    $stmt->execute([$contact_id, $comment, $user_id]);

    $stmt2 = $pdo->prepare("UPDATE contacts SET updated_at = NOW() WHERE id = ?");
    $stmt2->execute([$contact_id]);

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Note added successfully.']);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Unable to add note.']);
}