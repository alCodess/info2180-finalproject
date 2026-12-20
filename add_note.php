<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "You must be logged in."]);
    exit;
}

require_once __DIR__ . '/includes/db.php';

if (isset($_POST['contact_id'])) {
    $contact_id = $_POST['contact_id'];
} else {
    $contact_id = '';
}

if (isset($_POST['comment'])) {
    $comment = trim($_POST['comment']);
} else {
    $comment = '';
}

$user_id = $_SESSION['user_id'];

if (!filter_var($contact_id, FILTER_VALIDATE_INT) || $contact_id <= 0) {
    echo json_encode(["success" => false, "message" => "Invalid contact ID."]);
    exit;
}

if ($comment === '') {
    echo json_encode(["success" => false, "message" => "Please enter a note."]);
    exit;
}

try {
    $pdo->beginTransaction();

    $sql = "INSERT INTO notes (contact_id, created_by, comment)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$contact_id, $user_id, $comment]);

    $update = "UPDATE contacts SET updated_at = NOW() WHERE id = ?";
    $stmt2 = $pdo->prepare($update);
    $stmt2->execute([$contact_id]);

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "message" => "Note added successfully."
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo json_encode([
        "success" => false,
        "message" => "Unable to add note."
    ]);
}
?>