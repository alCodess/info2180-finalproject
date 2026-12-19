<?php
session_start();

header('Content-Type: application/json');


//if alwyn use this session variable 
if(!isset($_Session['user_id'])){
    echo json_encode([
        "success" => false,
        "message" => "You must be logged in to add a note"
    ]);
    exit;
}
//incase the person responsible for databases name it that
require_once 'includes/database.php'

if( isset($_Post['contact_id'])) {
    $contact_id = $_POST['contact_id'];
}else{ 
    $contact_id = '';

}

if(isset($_Post['comment'])){
    $comment - trim($_POST['comment']);

}else{
    $comment = '';
}

$user_id = $_SESSION['user_id'];

if(!filter_var($contact_id,FILTER_) || $contact_id <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid contact ID."
    ]);
    exit;
}
if(!filter_var($comment,))


$conn->begin_transaction();

try {

    $sql = "INSERT INTO Notes (contact_id, user_id, comment)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $contact_id, $user_id, $comment);
    $stmt->execute();

    // Update the contact's updated_at
    $update = "UPDATE Contacts
               SET updated_at = NOW()
               WHERE id = ?";

    $stmt2 = $conn->prepare($update);
    $stmt2->bind_param("i", $contact_id);
    $stmt2->execute();

    // Save changes
    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Note added successfully."
    ]);

} catch (Exception $e) {

    $conn->rollback();

    echo json_encode([
        "success" => false,
        "message" => "Unable to add note."
    ]);
}
