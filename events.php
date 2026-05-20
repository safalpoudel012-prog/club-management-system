<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>

<h2>All Events 🎉</h2>

<!-- SEARCH BAR -->
<form method="GET">

    <input type="text" 
    name="search" 
    placeholder="Search Events..."
    value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

    <button type="submit">Search</button>

</form>

<br>

<?php

// PAGINATION SETTINGS
$limit = 3;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$start = ($page - 1) * $limit;

$search = "";

// SEARCH + PAGINATION QUERY
if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = $_GET['search'];

    $stmt = $pdo->prepare("SELECT * FROM events 
    WHERE title LIKE ? 
    ORDER BY id DESC 
    LIMIT $start, $limit");

    $stmt->execute(["%$search%"]);

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE title LIKE ?");
    $countStmt->execute(["%$search%"]);

}
else{

    $stmt = $pdo->query("SELECT * FROM events ORDER BY id DESC LIMIT $start, $limit");

    $countStmt = $pdo->query("SELECT COUNT(*) FROM events");

}

$events = $stmt->fetchAll();
$total = $countStmt->fetchColumn();

$pages = ceil($total / $limit);

?>

<div class="container">

<?php foreach($events as $event): ?>

<div class="card">

    <!-- EVENT IMAGE -->
    <img src="uploads/<?php echo $event['image']; ?>" 
    style="width:100%; height:220px; object-fit:cover; border-radius:10px;">

    <h3><?php echo $event['title']; ?></h3>

    <p><?php echo $event['description']; ?></p>

    <p><b>Date:</b> <?php echo $event['event_date']; ?></p>

    <p><b>Location:</b> <?php echo $event['location']; ?></p>

    <a href="book_event.php?id=<?php echo $event['id']; ?>">
        Book Now 🎟
    </a>

</div>

<br>

<?php endforeach; ?>

</div>

<br>

<!-- PAGINATION BUTTONS -->
<div style="text-align:center;">

<?php for($i = 1; $i <= $pages; $i++): ?>

    <a href="?page=<?php echo $i; ?><?php echo isset($_GET['search']) ? '&search='.$_GET['search'] : ''; ?>"
    style="padding:8px 12px; border:1px solid black; margin:3px; text-decoration:none;">

        <?php echo $i; ?>

    </a>

<?php endfor; ?>

</div>

<?php include 'includes/footer.php'; ?>