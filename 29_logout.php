<!-- //5 -->

<?php
session_start();
session_destroy();
header("Location: 29_login.php");
exit;
