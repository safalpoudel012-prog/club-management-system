<?php include 'includes/header.php'; ?>

<h2>AI Help Assistant 🤖</h2>

<div class="container">

<form method="POST">

    <input type="text" name="question" placeholder="Ask your question..." required>
    <button type="submit" name="ask">Ask AI</button>

</form>

<br>

<?php

if(isset($_POST['ask'])){

    $q = strtolower($_POST['question']);

    echo "<div class='card'><h3>Answer:</h3>";

    if(strpos($q, "register") !== false){
        echo "To register, go to Register page and fill your details.";
    }
    elseif(strpos($q, "login") !== false){
        echo "Use your email and password to login.";
    }
    elseif(strpos($q, "book") !== false){
        echo "Go to Events page and click Book Now.";
    }
    elseif(strpos($q, "event") !== false){
        echo "Admin can create events from Create Event page.";
    }
    else{
        echo "Sorry, I can only answer basic system questions.";
    }

    echo "</div>";
}

?>

</div>

<?php include 'includes/footer.php'; ?>