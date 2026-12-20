<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<header class="site-header">
    <div class="brand">
        <span class="brand-icon">Dolphin</span>
        Dolphin CRM
    </div>
</header>
<main class="login-container">
    <h1>Login</h1>
    <div id="login-message" class="login-message"></div>
    <form id="login-form">
        <div class="form-group">
            <label class="visually-hidden" for="email">Email address</label>
            <input type="email" id="email" name="email" placeholder="Email address">
        </div>
        <div class="form-group">
            <label class="visually-hidden" for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password">
        </div>
        <button type="submit" id="login-button">Login</button>
    </form>
</main>
<footer class="site-footer">Copyright 2022 Dolphin CRM</footer>
<script src="js/auth.js"></script>
</body>
</html>