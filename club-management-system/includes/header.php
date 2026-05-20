<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Club Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">

    <a href="events.php">Events</a>

    <?php if(isset($_SESSION['user_id'])): ?>

        <a href="ai_help.php">AI Help</a>
        <a href="view_bookings.php">Bookings</a>
        <a href="dashboard.php">Dashboard</a>

        <?php if($_SESSION['role'] == 'admin'): ?>
            <a href="create_event.php">Create Event</a>
        <?php endif; ?>

        <a href="logout.php">Logout</a>

    <?php else: ?>

        <a href="login.php">Login</a>
        <a href="register.php">Register</a>

    <?php endif; ?>

</div>

<hr>