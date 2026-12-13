<!-- views/contact_details.php -->
<?php
session_start();

// --- SECURITY CHECK ---
// Uncomment the lines below for local testing if M1's login isn't ready yet
/*
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
*/

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// M4 will eventually replace this with <?php require_once '../includes/header.php'; ?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Details - Dolphin CRM</title>
    <!-- Link to your specific CSS -->
    <link rel="stylesheet" href="../css/contact-details.css">
</head>
<body>

<!-- Mock Layout (Replace with M4's includes when merging) -->
<div style="display: flex; min-height: 100vh; background-color: #f4f5f7;">
    
    <!-- Sidebar Mock -->
    <aside style="width: 250px; background: white; border-right: 1px solid #e0e0e0;">
        <div style="background-color: #1a2b3c; color: white; padding: 20px; font-weight: bold;">🐬 Dolphin CRM</div>
        <nav style="display: flex; flex-direction: column; padding: 20px 0;">
            <a href="#" style="padding: 12px 20px; text-decoration: none; color: #333;">🏠 Home</a>
            <a href="#" style="padding: 12px 20px; text-decoration: none; color: #333;">➕ New Contact</a>
            <a href="#" style="padding: 12px 20px; text-decoration: none; color: #333;">👥 Users</a>
            <a href="#" style="padding: 12px 20px; text-decoration: none; color: #333;">🚪 Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main style="flex: 1; display: flex; flex-direction: column;">
        
        <!-- Topbar Mock -->
        <header style="background-color: #1a2b3c; color: white; padding: 15px 30px;">
            Dolphin CRM
        </header>

        <div class="contact-page-wrapper" style="padding: 40px; max-width: 1000px; margin: 0 auto; width: 100%;">
            
            <!-- Contact Header Section -->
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

            <!-- Contact Details Card -->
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

            <!-- Notes Section (For M4 to populate) -->
            <div class="notes-card">
                <h3 style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">📝 Notes</h3>
                <p style="color: #666; font-style: italic;">Notes section will be implemented by Member 4.</p>
            </div>

        </div>
    </main>
</div>

<!-- Link to your JavaScript -->
<script src="../js/contact-details.js"></script>
</body>
</html>