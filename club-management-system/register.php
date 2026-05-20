<?php
include 'includes/db.php';

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users(fullname, email, password) VALUES(?,?,?)");
    $stmt->execute([$fullname, $email, $password]);

    echo "Registered Successfully!";
}
?>

<?php include 'includes/header.php'; ?>

<h2>Register</h2>

<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required><br><br>
    <input type="email" name="email" required><br><br>
    <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>

<?php include 'includes/footer.php'; ?>