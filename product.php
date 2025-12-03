<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: main.php");
    exit;
}
$product_id = intval($_GET['id']);

// Fetch product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) {
    echo "Product not found.";
    exit;
}

// Record view
$stmt2 = $conn->prepare("INSERT INTO user_views (user_id, product_id) VALUES (?, ?)");
$stmt2->bind_param("ii", $user_id, $product_id);
$stmt2->execute();

// Handle cookie (store last 10 unique)
$cookie_name = "views_$user_id";
$views = isset($_COOKIE[$cookie_name]) ? json_decode($_COOKIE[$cookie_name], true) : [];
$views = array_filter($views, fn($v) => $v != $product_id);
array_unshift($views, $product_id);
$views = array_slice(array_unique($views), 0, 10);
setcookie($cookie_name, json_encode($views), time() + 60 * 60 * 24 * 30, '/');
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($product['name']); ?></title>
<link rel="stylesheet" href="style.css">
<style>

    /* ===== COSMIC NIGHT THEME EXTENSION ===== */

/* Animated background for body (enhances your plain #f9f9f9) */
body {
  background: linear-gradient(120deg, #0c044a, #2e0568, #1c0f63, #000000);
  background-size: 600% 600%;
  animation: galaxy 15s ease infinite;
  color: #e0e0f8;
  font-family: Arial, sans-serif; /* keeps your base font */
  transition: background 0.6s ease;
}

@keyframes galaxy {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* Header enhancement — keeps your dark background but adds glow */
/* header {
  background: #222;
  color: #fff;
  box-shadow: 0 4px 20px rgba(124,92,255,0.3);
  border-bottom: 2px solid rgba(124,92,255,0.4);
  transition: box-shadow 0.3s ease;
} */

  header {
  background: rgba(20, 20, 40, 0.9);
  color: #fff;
  padding: 20px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 20px rgba(0,0,0,0.4);
  border-bottom: 1px solid rgba(255,255,255,0.2);
}
header:hover {
  box-shadow: 0 6px 30px rgba(124,92,255,0.5);
}

/* Back button styling */
.back-btn {
  display: inline-block;
  background: rgba(255,255,255,0.1);
  color: #fff;
  text-decoration: none;
  padding: 10px 18px;
  border-radius: 6px;
  font-size: 15px;
  font-weight: 500;
  transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}
.back-btn:hover {
  background-color: #7c5cff;
  color: #fff;
  box-shadow: 0 0 15px #7c5cff;
  transform: translateY(-3px);
}

/* Product detail card */
.product-detail {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.15);
  border-radius: 12px;
  padding: 30px;
  width: 90%;
  max-width: 700px;
  text-align: center;
  margin: 40px auto;
  box-shadow: 0 0 25px rgba(124,92,255,0.2);
  animation: fadeUp 0.8s ease both;
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Product image hover animation */
.product-detail img {
  width: 100%;
  max-width: 350px;
  border-radius: 10px;
  margin-bottom: 20px;
  box-shadow: 0 0 15px rgba(124,92,255,0.3);
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.product-detail img:hover {
  transform: scale(1.05);
  box-shadow: 0 0 25px rgba(124,92,255,0.6);
}

/* Product text */
.product-detail p {
  font-size: 16px;
  line-height: 1.6;
  color: #ddd;
}
.product-detail strong {
  color: #9f88ff;
  font-size: 18px;
}

/* Responsive adjustments */
@media (max-width: 600px) {
  .product-detail {
    padding: 20px;
  }
  .product-detail img {
    max-width: 100%;
  }
}

    .back-btn {
        display: inline-block;
        background-color: #333;
        color: #fff;
        text-decoration: none;
        padding: 16px 16px;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 500;
        transition: background-color 0.3s ease, transform 0.2s ease;
        margin: 15px 0;
    }

    .back-btn:hover {
        background-color: #555;
        color: #ffd700; /* gold hover text */
        transform: translateX(-2px);
    }
</style>
</head>
<body>
<header>
  <h1><?php echo htmlspecialchars($product['name']); ?></h1>
 <a href="main.php" class="back-btn">← Back to Products</a>
</header>
<div class="product-detail">
  <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="">
  <p><?php echo htmlspecialchars($product['description']); ?></p>
  <p><strong>Price:</strong> $<?php echo htmlspecialchars($product['price']); ?></p>
</div>
</body>
</html>
