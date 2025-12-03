<?php
session_start();
if (isset($_SESSION['user_id'])) {
    setcookie("views_{$_SESSION['user_id']}", "", time() - 3600, '/');
}
header("Location: main.php");
exit;
?>
