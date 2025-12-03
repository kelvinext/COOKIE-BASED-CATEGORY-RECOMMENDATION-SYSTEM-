<?php
session_start();
$user_id = $_SESSION['user_id'] ?? 0;
$cookie_name = "categories_$user_id";

if (isset($_COOKIE[$cookie_name])) {
    echo "<pre>";
    print_r(json_decode($_COOKIE[$cookie_name], true));
    echo "</pre>";
} else {
    echo "No category cookie found for this user.";
}
?>
