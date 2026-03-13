<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Take in the name using POST and store it in a variable
    $name = $_POST['username'];
    
    // 2. Redirect to the next page using a GET request (adding the name to the URL)
    header("Location: greeting.php?name=" . urlencode($name));
    exit();
}
?>