<!-- //3 -->

<?php
session_start();
if (isset($_SESSION["username"])) {
    header("Location: 29_home.php");
    exit;
}

include "29_connect.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT password FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) == 0) {
        $message = "You are not registered. Please do registration first.";
    } else {
        $row = mysqli_fetch_assoc($result);

        if ($row["password"] === $password) {
            $_SESSION["username"] = $username;
            header("Location: 29_home.php");
            exit;
        } else {
            $message = "Wrong password.";
        }
    }
}
?>
<h2>Login</h2>
<p><?php echo $message; ?></p>
<form method="post">
    <input type="text" name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <button type="submit">Login</button>
</form>
<a href="29_register.php">Register</a> | <a href="29_forgot.php">Forgot password?</a>
<?php mysqli_close($conn); ?>