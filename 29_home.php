<!-- //4 -->

<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: 29_login.php");
    exit;
}
?>
<h2>Home</h2>
<p>Welcome, <?php echo $_SESSION["username"]; ?>!</p>
<a href="29_profile.php">My Profile</a> | <a href="29_change_password.php">Change Password</a> | <a
    href="29_logout.php">Logout</a>


    <!-- connect register login home logout  -->