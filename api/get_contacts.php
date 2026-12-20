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

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$sql = "SELECT id, title, firstname, lastname, email, company, type FROM contacts";
$params = [];

if ($filter === 'sales') {
    $sql .= " WHERE type = 'Sales Lead'";
} elseif ($filter === 'support') {
    $sql .= " WHERE type = 'Support'";
} elseif ($filter === 'assigned') {
    $sql .= " WHERE assigned_to = :uid";
    $params[':uid'] = $_SESSION['user_id'];
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['success' => true, 'contacts' => $contacts]);