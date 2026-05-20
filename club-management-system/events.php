<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<h2>All Events</h2>

<div class="container">

<a href="create_event.php">+ Create Event</a>

<?php
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
$events = $stmt->fetchAll();
?>

<?php foreach($events as $event): ?>

<div class="card">

    <h3><?php echo $event['title']; ?></h3>
    <p><?php echo $event['description']; ?></p>
    <p><b>Date:</b> <?php echo $event['event_date']; ?></p>
    <p><b>Location:</b> <?php echo $event['location']; ?></p>

    <a href="book_event.php?id=<?php echo $event['id']; ?>">
        Book Now
    </a>

</div>

<?php endforeach; ?>

</div>

<?php include 'includes/footer.php'; ?>