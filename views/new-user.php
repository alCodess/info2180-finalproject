<?php
/*
 * Author: Alwyn Brown
 * Created: December 19, 2026
 */
?>

<!-- Display the heading for the New User screen. -->
<h1>New User</h1>


<!-- Create the form used to add a new user. -->
<form id="new-user-form" action="api/users/add-user.php" method="POST" novalidate>

    <!-- Display success or error messages here. -->
    <div
        id="new-user-message"
        class="form-message"
        role="alert"
        aria-live="polite">
    </div>


    <!-- Group the first and last name fields together. -->
    <div class="form-row">

        <!-- Allow the administrator to enter the first name. -->
        <div class="form-group">
            <label for="firstname">First Name</label>

            <input
                type="text"
                id="firstname"
                name="firstname"
                placeholder="Jane"
                autocomplete="given-name">
        </div>


        <!-- Allow the administrator to enter the last name. -->
        <div class="form-group">
            <label for="lastname">Last Name</label>

            <input
                type="text"
                id="lastname"
                name="lastname"
                placeholder="Doe"
                autocomplete="family-name">
        </div>

    </div>


    <!-- Group the email and password fields together. -->
    <div class="form-row">

        <!-- Allow the administrator to enter the email address. -->
        <div class="form-group">
            <label for="new-user-email">Email</label>

            <input
                type="email"
                id="new-user-email"
                name="email"
                placeholder="something@example.com"
                autocomplete="email">
        </div>


        <!-- Allow the administrator to enter a password. -->
        <div class="form-group">
            <label for="new-user-password">Password</label>

            <input
                type="password"
                id="new-user-password"
                name="password"
                autocomplete="new-password">
        </div>

    </div>


    <!-- Allow the administrator to select the new user's role. -->
    <div class="form-row">

        <div class="form-group">
            <label for="role">Role</label>

            <select id="role" name="role">

                <!-- Member is the default role. -->
                <option value="Member">Member</option>

                <!-- Administrators can create other administrators. -->
                <option value="Admin">Admin</option>

            </select>
        </div>

    </div>


    <!-- Position the Save button at the bottom right. -->
    <div class="form-actions">

        <button type="submit" class="btn btn-primary">
            Save
        </button>

    </div>

</form>