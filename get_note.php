<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "You must be logged in."]);
    exit;
}

require_once __DIR__ . '/includes/db.php';

if (isset($_GET['contact_id'])) {
    $contact_id = $_GET['contact_id'];
} else {
    $contact_id = '';
}

if (!filter_var($contact_id, FILTER_VALIDATE_INT) || $contact_id <= 0) {
    echo json_encode(["success" => false, "message" => "Invalid contact ID."]);
    exit;
}

try {
    $sql = "SELECT notes.comment, notes.created_at,
                   CONCAT(users.firstname, ' ', users.lastname) AS author_name
            FROM notes
            INNER JOIN users ON notes.created_by = users.id
            WHERE notes.contact_id = ?
            ORDER BY notes.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$contact_id]);

    echo json_encode([
        "success" => true,
        "notes" => $stmt->fetchAll()
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve notes."
    ]);
}
?>