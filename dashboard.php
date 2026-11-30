
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>User Dashboard</title>
</head>
<body>
    <div class="container">
    <!-- Existing heading, message and form -->


    <h1>Welcome to Dashboard!</h1>

    <h2>Hello, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>

    <p>You are successfully logged in.</p>

    <a href="logout.php">Logout</a>
</div>
</body>
</html>
