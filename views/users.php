<?php
/*
 * Author: Alwyn Brown
 * Created: December 19, 2026
 */
?>

<!-- Heading and Add User button. -->
<div class="page-header">

    <h1>Users</h1>

    <button
        type="button"
        id="add-user-button"
        class="btn btn-primary"
        data-view="new-user">

        + Add User

    </button>

</div>


<!-- Display errors returned by the server. -->
<div
    id="users-message"
    class="form-message"
    role="alert"
    aria-live="polite"
    style="display: none;">
</div>


<!-- Display a message when there are no users. -->
<div
    id="no-users-message"
    class="empty-message"
    role="status"
    aria-live="polite"
    style="display: none;">
</div>


<!-- Display the users in a table. -->
<div class="table-container">

    <table id="users-table" class="users-table" style="display: none;">

        <!-- Define the table headings. -->
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
            </tr>
        </thead>

        <!-- JavaScript will insert the users into this section. -->
        <tbody id="users-table-body">
        </tbody>

    </table>

</div>