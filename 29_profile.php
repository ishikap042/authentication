<?php
session_start();

include "29_connect.php";

if (!isset($_SESSION["username"])) {
    header("Location: 29_login.php");
    exit;
}

$username = $_SESSION["username"];
?>

<h2>My Profile</h2>

<p>Username: <?php echo $username; ?></p>

<a href="29_home.php">Back to Home</a>

<?php mysqli_close($conn); ?>