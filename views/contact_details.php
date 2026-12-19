<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Details - Dolphin CRM</title>
    <link rel="stylesheet" href="../css/contact-details.css">
</head>
<body>

<div class="contact-page-wrapper">

    <div class="contact-header">
        <div class="contact-title-area">
            <div class="avatar-circle">👤</div>
            <div>
                <h1 class="contact-name">
                    <span id="contact-title"></span> <span id="contact-fullname"></span>
                </h1>
                <p class="meta-text">Created on <span id="created-date"></span> by <span id="creator-name"></span></p>
                <p class="meta-text">Updated on <span id="updated-date"></span></p>
            </div>
        </div>

        <div class="action-buttons">
            <button id="assignBtn" class="btn btn-green">✔ Assign to me</button>
            <button id="switchTypeBtn" class="btn btn-orange">🔄 Switch Type</button>
        </div>
    </div>

    <div class="details-card">
        <div class="details-grid">
            <div class="detail-item">
                <span class="detail-label">Email</span>
                <span class="detail-value" id="contact-email"></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Telephone</span>
                <span class="detail-value" id="contact-telephone"></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Company</span>
                <span class="detail-value" id="contact-company"></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Assigned To</span>
                <span class="detail-value" id="assignee-name"></span>
            </div>
        </div>
    </div>

    <!-- M4 notes here -->

</div>

<script src="../js/contact-details.js"></script>
</body>
</html>