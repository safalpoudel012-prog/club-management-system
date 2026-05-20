<?php
include 'includes/db.php';

$sql = "SELECT bookings.id, users.fullname, events.title, events.event_date
FROM bookings
JOIN users ON bookings.user_id = users.id
JOIN events ON bookings.event_id = events.id
ORDER BY bookings.id DESC";

$stmt = $pdo->query($sql);
$bookings = $stmt->fetchAll();
?>

<h2>All Bookings</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>User</th>
    <th>Event</th>
    <th>Date</th>
</tr>

<?php foreach($bookings as $booking): ?>

<tr>
    <td><?php echo $booking['id']; ?></td>
    <td><?php echo $booking['fullname']; ?></td>
    <td><?php echo $booking['title']; ?></td>
    <td><?php echo $booking['event_date']; ?></td>
</tr>

<?php endforeach; ?>

</table>