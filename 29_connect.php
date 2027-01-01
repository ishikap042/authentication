
<!-- //1 -->


<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect("localhost", "root", "", "database_1");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        school VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        photo VARCHAR(255) NOT NULL DEFAULT ''
    )");
} catch (Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>
 <!-- connection register login home page logout  -->