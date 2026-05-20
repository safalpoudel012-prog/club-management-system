<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">

<h2>Welcome, <?php echo $_SESSION['name']; ?> 👋</h2>

<div class="dashboard">

    <div class="dash-card">
        <h3>📅 Events</h3>
        <p>View all events</p>
        <a href="events.php">Open</a>
    </div>

    <div class="dash-card">
        <h3>🎟 Bookings</h3>
        <p>Your event bookings</p>
        <a href="view_bookings.php">Open</a>
    </div>

    <div class="dash-card">
        <h3>🤖 AI Help</h3>
        <p>Ask system questions</p>
        <a href="ai_help.php">Open</a>
    </div>

    <?php if($_SESSION['role'] == 'admin'): ?>
    <div class="dash-card">
        <h3>➕ Create Event</h3>
        <p>Admin only</p>
        <a href="create_event.php">Open</a>
    </div>
    <?php endif; ?>

</div>

</div>

<?php include 'includes/footer.php'; ?>