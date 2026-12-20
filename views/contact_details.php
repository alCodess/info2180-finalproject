<?php
require_once __DIR__ . '/../includes/db.php';
?>
<div class="contact-page-wrapper">

    <div class="contact-header">
        <div class="contact-title-area">
            <div class="avatar-circle"></div>
            <div>
                <h1 class="contact-name">
                    <span id="contact-title"></span> <span id="contact-fullname"></span>
                </h1>
                <p class="meta-text">Created on <span id="created-date"></span> by <span id="creator-name"></span></p>
                <p class="meta-text">Updated on <span id="updated-date"></span></p>
            </div>
        </div>

        <div class="action-buttons">
            <button id="assignBtn" class="btn btn-green">Assign to me</button>
            <button id="switchTypeBtn" class="btn btn-orange">Switch Type</button>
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
<div class="notes-container" id="contact-details"
     data-contact-id="<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>">

    <h3>Notes</h3>

    <div id="notes-list"></div>

    <div class="add-comment">
        <h4>Add a note about this contact</h4>
        <textarea id="note-content" placeholder="Enter note here"></textarea>
        <button type="button" id="add-note">Add Note</button>
    </div>

</div>

</div>
<script src="../js/notes.js"></script>