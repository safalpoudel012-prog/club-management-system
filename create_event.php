<?php
session_start();
include 'includes/db.php';

// ADMIN CHECK
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    die("Access Denied!");
}

// CREATE EVENT
if(isset($_POST['create'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $location = $_POST['location'];

    // IMAGE UPLOAD
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    // MOVE IMAGE TO uploads FOLDER
    move_uploaded_file($tmp_name, "uploads/" . $image);

    // INSERT INTO DATABASE
    $stmt = $pdo->prepare("INSERT INTO events(title, description, event_date, location, image)
    VALUES(?,?,?,?,?)");

    $stmt->execute([$title, $description, $event_date, $location, $image]);

    echo "<h3 style='color:green;'>Event Created Successfully!</h3>";
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">

    <h2>Create Event 🎉</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="title" placeholder="Event Title" required>
        <br><br>

        <textarea name="description" placeholder="Event Description" required></textarea>
        <br><br>

        <input type="date" name="event_date" required>
        <br><br>

        <input type="text" name="location" placeholder="Location" required>
        <br><br>

        <label>Select Event Image:</label>
        <br><br>

        <input type="file" name="image" required>
        <br><br>

        <button type="submit" name="create">
            Create Event
        </button>

    </form>

</div>

<?php include 'includes/footer.php'; ?>