<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    die("Please Login First!");
}

$event_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("INSERT INTO bookings(user_id, event_id) VALUES(?, ?)");

if($stmt->execute([$user_id, $event_id])){

    echo "Event Booked Successfully!";

} else {

    echo "Booking Failed!";
}
?>