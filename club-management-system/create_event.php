<?php
session_start();
include 'includes/db.php';

if($_SESSION['role'] != 'admin'){
    die("Access Denied!");
}

if(isset($_POST['create'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['event_date'];
    $location = $_POST['location'];

    $stmt = $pdo->prepare("INSERT INTO events(title, description, event_date, location, created_by) VALUES(?,?,?,?,?)");
    
    $stmt->execute([$title, $description, $date, $location, $_SESSION['user_id']]);

    echo "Event Created Successfully!";
}
?>

<h2>Create Event</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Event Title" required><br><br>
    <textarea name="description" placeholder="Description" required></textarea><br><br>
    <input type="date" name="event_date" required><br><br>
    <input type="text" name="location" placeholder="Location" required><br><br>
    <button type="submit" name="create">Create Event</button>
</form>