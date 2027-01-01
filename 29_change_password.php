<?php
session_start();
include "29_connect.php";

if (!isset($_SESSION["username"])) {
    header("Location: 29_login.php");
    exit;
}

$username = $_SESSION["username"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old = $_POST["old_password"];
    $new = $_POST["new_password"];
    $confirm = $_POST["confirm_password"];

    $result = mysqli_query($conn, "SELECT password FROM users WHERE username = '$username'");
    $row = mysqli_fetch_assoc($result);

    if ($row["password"] !== $old) {
        $message = "Old password is wrong.";
    } elseif ($new !== $confirm) {
        $message = "New password and confirm new password do not match.";
    } else {
        mysqli_query($conn, "UPDATE users SET password = '$new' WHERE username = '$username'");
        $message = "Password changed successfully.";
    }
}
?>
<h2>Change Password</h2>
<p><?php echo $message; ?></p>
<form method="post">
    <input type="password" name="old_password" placeholder="Old password"><br>
    <input type="password" name="new_password" placeholder="New password"><br>
    <input type="password" name="confirm_password" placeholder="Confirm new password"><br>
    <button type="submit">Change Password</button>
</form>
<a href="29_home.php">Back to Home</a>
<?php mysqli_close($conn); ?>
