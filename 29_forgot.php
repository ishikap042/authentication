<?php
session_start();
include "29_connect.php";
$message = "";

if (isset($_POST["check"])) {
    $username = $_POST["username"];
    $school = $_POST["school"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' AND school = '$school'");

    if (mysqli_num_rows($result) > 0) {
        $_SESSION["reset_user"] = $username;
    } else {
        $message = "Username or school name is wrong.";
    }
}

if (isset($_POST["reset"])) {
    $new = $_POST["new_password"];
    $confirm = $_POST["confirm_password"];

    if ($new !== $confirm) {
        $message = "New password and confirm password do not match.";
    } else {
        $username = $_SESSION["reset_user"];
        mysqli_query($conn, "UPDATE users SET password = '$new' WHERE username = '$username'");
        unset($_SESSION["reset_user"]);
        $message = "Password changed. You can login now.";
    }
}
?>

<h2>Forgot Password</h2>
<p><?php echo $message; ?></p>

<?php if (isset($_SESSION["reset_user"])) { ?>
    <form method="post">
        <input type="password" name="new_password" placeholder="New password"><br>
        <input type="password" name="confirm_password" placeholder="Confirm new password"><br>
        <button type="submit" name="reset">Change Password</button>
    </form>
<?php } else { ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username"><br>
        <input type="text" name="school" placeholder="Your school name"><br>
        <button type="submit" name="check">Next</button>
    </form>
<?php } ?>
<a href="29_login.php">Back to Login</a>
<?php mysqli_close($conn); ?>