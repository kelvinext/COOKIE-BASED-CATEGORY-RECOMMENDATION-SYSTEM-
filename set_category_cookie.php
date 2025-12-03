<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cat_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
$cat_name = isset($_GET['name']) ? urldecode($_GET['name']) : '';

if ($cat_id && $cat_name) {
    $cookie_name = "categories_$user_id";
    $categories = isset($_COOKIE[$cookie_name]) ? json_decode($_COOKIE[$cookie_name], true) : [];

    // Keep only unique category entries
    $exists = false;
    foreach ($categories as $c) {
        if ($c['id'] == $cat_id) {
            $exists = true;
            break;
        }
    }
    if (!$exists) {
        array_unshift($categories, ['id' => $cat_id, 'name' => $cat_name]);
    }

    // Keep last 10 unique categories
    $categories = array_slice($categories, 0, 10);

    // Save cookie for 30 days
    setcookie($cookie_name, json_encode($categories), time() + 60 * 60 * 24 * 30, '/');
}

// Redirect back to main page
header("Location: main.php?cat=$cat_id");
exit;
?>
