<?php
/*
 * Author: Alwyn Brown
 * Created: December 19, 2026
 */

// Start the session so we can check whether someone is already logged in.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If the user is already logged in, send them to the dashboard.
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <!-- Make the page display properly on different screen sizes. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Dolphin CRM</title>

    <!-- Load the CSS used to style the login page. -->
    <link rel="stylesheet" href="css/login.css">

    <!-- Load the JavaScript that handles the login form. -->
    <script src="js/auth.js" defer></script>
</head>

<body>

    <!-- Display the dark navigation bar at the top of the page. -->
    <header class="site-header">
        <div class="brand">
            <span class="brand-icon" aria-hidden="true">🐬</span>
            <span>Dolphin CRM</span>
        </div>
    </header>


    <!-- Display the login form in the middle of the page. -->
    <main class="login-container">

        <h1>Login</h1>

        <!-- The JavaScript will handle this form without refreshing the page. -->
        <form id="login-form" action="api/auth/check-login.php" method="POST">

            <!-- Display login errors or other messages here. -->
            <div
                id="login-message"
                class="login-message"
                role="alert"
                aria-live="polite">
            </div>

            <!-- Allow the user to enter their email address. -->
            <div class="form-group">
                <label for="email" class="visually-hidden">
                    Email address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Email address"
                    autocomplete="username"
                >
            </div>

            <!-- Allow the user to enter their password. -->
            <div class="form-group">
                <label for="password" class="visually-hidden">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Password"
                    autocomplete="current-password"
                >
            </div>

            <!-- Submit the login details. -->
            <button type="submit" id="login-button">
                Login
            </button>

        </form>

    </main>


    <!-- Display the copyright information at the bottom. -->
    <footer class="site-footer">
        <p>Copyright &copy; 2022 Dolphin CRM</p>
    </footer>

</body>
</html>