<?php
// api/contact-details/update_contact.php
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

// Get the JSON data sent from the frontend
$data = json_decode(file_get_contents("php://input"), true);
$contact_id = $data['id'] ?? null;
$action = $data['action'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$contact_id || !$action) {
    echo json_encode(["status" => "error", "message" => "Missing data"]);
    exit;
}

if ($action == 'assign') {
    // Assign to me & Update timestamp
    $stmt = $conn->prepare("UPDATE contacts SET assigned_to = :user_id, updated_at = NOW() WHERE id = :id");
    $stmt->execute(['user_id' => $user_id, 'id' => $contact_id]);
    echo json_encode(["status" => "success", "message" => "Contact assigned to you"]);

} elseif ($action == 'switch_type') {
    // Switch type & Update timestamp
    $stmt = $conn->prepare("SELECT type FROM contacts WHERE id = :id");
    $stmt->execute(['id' => $contact_id]);
    $current = $stmt->fetch();
    
    // Toggle type
    $new_type = ($current['type'] == 'Sales Lead') ? 'Support' : 'Sales Lead';
    
    $stmt = $conn->prepare("UPDATE contacts SET type = :type, updated_at = NOW() WHERE id = :id");
    $stmt->execute(['type' => $new_type, 'id' => $contact_id]);
    echo json_encode(["status" => "success", "message" => "Type switched to " . $new_type]);
}
?>