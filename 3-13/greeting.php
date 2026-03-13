<!DOCTYPE html>
<html>
<body>
    <?php
        // 3. Display the name from the GET request
        $displayName = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : "Guest";
    ?>
    <h1>Hello, <?php echo $displayName; ?>!</h1>
    <a href="index.html">Go Back</a>
</body>
</html>