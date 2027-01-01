<!-- //2 -->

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
    $school = $_POST["school"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($check) > 0) {
        $message = "Username already registered. Please login.";
    } elseif ($password !== $confirm) {
        $message = "Password and confirm password do not match.";
    } else {
        try {

            mysqli_query($conn, "INSERT INTO users (username, school, password) VALUES ('$username', '$school', '$password')");

            $message = "Registration successful. You can login now.";
        } catch (Exception $e) {
            $message = "Registration failed. Nothing was saved.";
        }
    }
}
?>
<h2>Register</h2>
<p><?php echo $message; ?></p>
<form method="post">
    <input type="text" name="username" placeholder="Username"><br>
    <input type="text" name="school" placeholder="Your school name"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <input type="password" name="confirm" placeholder="Confirm password"><br>
    <button type="submit">Register</button>
</form>
<a href="29_login.php">Go to Login</a>
<?php mysqli_close($conn); ?>