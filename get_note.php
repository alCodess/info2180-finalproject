
<?php
session_start();

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "You must be logged in."
    ]);
    exit;
}

// Connect to database
require_once 'includes/database.php';

// Get contact ID
if (isset($_GET['contact_id'])) {
    $contact_id = $_GET['contact_id'];
} else {
    $contact_id = '';
}

// Validate contact ID
if (!filter_var($contact_id, FILTER_VALIDATE_INT) || $contact_id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid contact ID."
    ]);
    exit;
}

try {

    // Retrieve notes and their authors
    $sql = "SELECT Notes.comment,
                   Notes.created_at,
                   CONCAT(Users.first_name, ' ', Users.last_name) AS author_name
            FROM Notes
            INNER JOIN Users ON Notes.user_id = Users.id
            WHERE Notes.contact_id = ?
            ORDER BY Notes.created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $contact_id);
    $stmt->execute();

    $result = $stmt->get_result();

    $notes = [];

    while ($row = $result->fetch_assoc()) {
        $notes[] = $row;
    }

    echo json_encode([
        "success" => true,
        "notes" => $notes
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve notes."
    ]);
}
?>
