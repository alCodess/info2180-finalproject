<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/contact-details.css">
</head>
<body>
<?php require_once 'includes/header.php'; ?>
<div class="app-layout">
    <?php require_once 'includes/sidebar.php'; ?>
    <main id="main-content" class="main-content"></main>
</div>
<script src="js/auth.js"></script>
<script src="js/dashboard.js"></script>
<script src="js/contact-details.js"></script>
<script src="js/notes.js"></script>
<script src="js/users.js"></script>
<script src="js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof loadDashboard === 'function') {
        loadDashboard();
    }
});
</script>
</body>
</html>