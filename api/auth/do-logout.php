<?php
/*
 * Author: Alwyn Brown
 * Created: December 19, 2026
 */

// Start the session if it has not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Remove all variables stored in the session.
session_unset();

// Check whether PHP uses cookies to store the session ID.
if (ini_get('session.use_cookies')) {

    // Get the current session cookie settings.
    $cookieParams = session_get_cookie_params();

    // Remove the session cookie from the browser.
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookieParams['path'],
        $cookieParams['domain'],
        $cookieParams['secure'],
        $cookieParams['httponly']
    );
}

// Destroy the session on the server.
session_destroy();

// Tell the browser that the response contains JSON.
header('Content-Type: application/json');

// Send a successful response.
echo json_encode([
    'success' => true,
    'message' => 'Logged out successfully.'
]);

// Stop the script.
exit;