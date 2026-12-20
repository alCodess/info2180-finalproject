<?php
/*
 * Author: Alwyn Brown
 * Created: December 18, 2026
 */

// This function checks whether a user is logged in.
function require_login() {

    // Start the session if one has not already been started.
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Check whether the user ID exists in the session.
    if (!isset($_SESSION['user_id'])) {

        // Tell the browser that the response contains JSON.
        header('Content-Type: application/json');

        // Send an error message to the browser.
        echo json_encode([
            'success' => false,
            'message' => 'not logged in'
        ]);

        exit;
    }
}


// This function checks whether a user is an administrator.
function require_admin() {

    // Start the session if one has not already been started.
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Check whether the user is logged in and has the Admin role.
    if (
        !isset($_SESSION['user_id']) ||
        !isset($_SESSION['user_role']) ||
        $_SESSION['user_role'] !== 'Admin'
    ) {

        // Tell the browser that the response contains JSON.
        header('Content-Type: application/json');

        // Send an error message to the browser.
        echo json_encode([
            'success' => false,
            'message' => 'not allowed'
        ]);

        // Stop the script.
        exit;
    }
}