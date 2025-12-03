<!-- <?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$cookie_name = "categories_$user_id";

$categories = isset($_COOKIE[$cookie_name]) ? json_decode($_COOKIE[$cookie_name], true) : [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Category Dashboard</title>
<link rel="stylesheet" href="style.css">
<style>
    nav {
        background-color: #222;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        padding: 12px 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    nav a {
        color: #fff;
        text-decoration: none;
        margin-left: 20px;
        font-size: 16px;
        font-weight: 500;
        transition: color 0.3s ease, background 0.3s ease;
        padding: 8px 14px;
        border-radius: 6px;
    }

    nav a:hover {
        background: #444;
        color: #ffd700; /* gold hover color */
    }

    nav a:first-child {
        background-color: #e74c3c;
    }

    nav a:first-child:hover {
        background-color: #c0392b;
        color: #fff;
    }




    /* ===== BASE LAYOUT ===== */
body {
  font-family: "Poppins", Arial, sans-serif;
  margin: 0;
  background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
  background-size: 400% 400%;
  animation: gradientShift 10s ease infinite;
  color: #f0f0ff;
}

@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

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

/* ===== NAVIGATION ===== */
nav {
  display: flex;
  align-items: center;
  gap: 15px;
}

nav a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  padding: 10px 16px;
  border-radius: 8px;
  background: rgba(255,255,255,0.1);
  transition: all 0.3s ease;
}

nav a:hover {
  background: #7c5cff;
  color: #fff;
  box-shadow: 0 0 12px #7c5cff;
  transform: translateY(-2px);
}

nav a:first-child {
  background: #e74c3c;
}
nav a:first-child:hover {
  background: #ff4e4e;
  box-shadow: 0 0 12px #ff4e4e;
}

/* ===== MAIN CONTAINER ===== */
.container {
  max-width: 900px;
  margin: 50px auto;
  padding: 20px;
  background: rgba(255,255,255,0.05);
  border-radius: 16px;
  box-shadow: 0 0 25px rgba(124,92,255,0.25);
  animation: fadeIn 0.8s ease both;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

h1 {
  font-size: 26px;
  letter-spacing: 1px;
}

h2 {
  text-align: center;
  color: #bbaaff;
  font-size: 24px;
  margin-bottom: 20px;
}

/* ===== CATEGORY LIST ===== */
ul {
  list-style: none;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
}

ul li a {
  display: block;
  background: rgba(255,255,255,0.08);
  color: #fff;
  text-decoration: none;
  text-align: center;
  padding: 15px;
  border-radius: 12px;
  transition: all 0.4s ease;
  font-weight: 500;
  letter-spacing: 0.5px;
}

ul li a:hover {
  background: #7c5cff;
  color: #fff;
  box-shadow: 0 0 20px #7c5cff;
  transform: translateY(-5px);
}

p {
  text-align: center;
  font-size: 18px;
  color: #ccc;
}

</style>

</head>
<body>
<header>
  <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
  <nav>
     <a href="logout.php">Logout</a>
    <a href="main.php">Back to Main</a> 
  </nav>
</header>

<div class="container">
  <main>
    <h2>Your Recently Viewed Categories</h2>
    <?php if (!empty($categories)): ?>
      <ul>
        <?php foreach ($categories as $cat): ?>
          <li>
            <a href="main.php?cat=<?php echo $cat['id']; ?>">
              <?php echo htmlspecialchars($cat['name']); ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p>You haven’t visited any categories yet.</p>
    <?php endif; ?>
  </main>
</div>
</body>
</html> -->



<?php
// session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'Guest';

/* ============= FETCH RECENTLY VIEWED PRODUCTS ============= */
$cookie_name = "views_$user_id";
$recent_products = [];
if (isset($_COOKIE[$cookie_name])) {
    $ids = json_decode($_COOKIE[$cookie_name], true);
    if (is_array($ids) && count($ids) > 0) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));
        $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->bind_param($types, ...$ids);
        $stmt->execute();
        $recent_products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

/* ============= FETCH RECENTLY VIEWED CATEGORIES ============= */
$cat_cookie = "categories_$user_id";
$recent_cats = isset($_COOKIE[$cat_cookie]) ? json_decode($_COOKIE[$cat_cookie], true) : [];

/* ============= COUNTS (STATS) ============= */
$total_products = $conn->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc()['c'];
$total_categories = $conn->query("SELECT COUNT(*) AS c FROM categories")->fetch_assoc()['c'];
$total_views = $conn->query("SELECT COUNT(*) AS c FROM user_views WHERE user_id = $user_id")->fetch_assoc()['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Welcome <?php echo htmlspecialchars($username); ?></title>
<link rel="stylesheet" href="style.css">
<style>
/* ======= GALAXY DASHBOARD THEME ======= */
body {
  display: flex;
  flex-direction: column;
  margin: 0;
  font-family: 'Poppins', sans-serif;
  color: #f0f0ff;
  background: linear-gradient(135deg, #0b032d, #12044d, #1e115c);
  background-size: 400% 400%;
  animation: bgFlow 10s ease infinite;
}
@keyframes bgFlow {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

header {
  background: rgba(20, 20, 40, 0.9);
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 40px;
  color: white;
  box-shadow: 0 4px 20px rgba(0,0,0,0.4);
}

header h1 {
  font-size: 24px;
  margin: 0;
  text-shadow: 0 0 8px rgba(255,255,255,0.2);
}

nav a {
  color: #fff;
  text-decoration: none;
  margin-left: 15px;
  padding: 8px 14px;
  border-radius: 6px;
  background: rgba(255,255,255,0.1);
  transition: 0.3s;
}
nav a:hover {
  background: #7c5cff;
  box-shadow: 0 0 12px #7c5cff;
}

.container {
  max-width: 1100px;
  margin: 40px auto;
  padding: 20px;
  background: rgba(255,255,255,0.05);
  border-radius: 15px;
  box-shadow: 0 0 20px rgba(124,92,255,0.3);
  gap: 20px;
}

/* ===== Stats Section ===== */
.stats {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 20px;
  margin-bottom: 30px;
}
.stat-box {
  flex: 1;
  min-width: 220px;
  background: rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  transition: 0.3s;
}
.stat-box:hover {
  transform: translateY(-5px);
  background: rgba(255,255,255,0.15);
  box-shadow: 0 0 15px rgba(124,92,255,0.4);
}
.stat-box h3 {
  color: #9f8cff;
  font-size: 18px;
  margin-bottom: 5px;
}
.stat-box p {
  font-size: 24px;
  font-weight: 600;
}

/* ===== Grid Sections ===== */
.section {
  margin-bottom: 30px;
}
.section h2 {
  color: #bbaaff;
  text-align: left;
  margin-bottom: 15px;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
}
.card {
  background: rgba(255,255,255,0.08);
  padding: 15px;
  border-radius: 12px;
  text-align: center;
  transition: 0.3s;
}
.card:hover {
  background: rgba(255,255,255,0.15);
  box-shadow: 0 0 12px rgba(124,92,255,0.4);
  transform: translateY(-5px);
}
.card a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
}
.card img {
  width: 100%;
  max-height: 150px;
  border-radius: 10px;
  object-fit: cover;
  margin-bottom: 10px;
  box-shadow: 0 0 10px rgba(124,92,255,0.3);
}
/* Dark compact footer */
.site-footer{
  background:#0b0b0b;
  color:#ddd;
  padding:18px 12px;
  text-align:center;
  font-size:14px;
  border-top:1px solid rgba(255,255,255,0.03);
}
.site-footer .container{max-width:1100px;margin:0 auto;}

</style>
</head>
<body>
<header>
  <h1>Welcome, <?php echo htmlspecialchars($username); ?></h1>
  <nav>
    <a href="main.php">🛒 Shop</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<div class="container">
  <!-- ===== Stats Section ===== -->
  <div class="stats">
    <div class="stat-box">
      <h3>Total Products</h3>
      <p><?php echo $total_products; ?></p>
    </div>
    <div class="stat-box">
      <h3>Total Categories</h3>
      <p><?php echo $total_categories; ?></p>
    </div>
    <div class="stat-box">
      <h3>Your Total Views</h3>
      <p><?php echo $total_views; ?></p>
    </div>
  </div>

  <!-- ===== Recent Products ===== -->
  <div class="section">
    <h2>🪐 Recently Viewed Products</h2>
    <?php if (!empty($recent_products)): ?>
      <div class="grid">
        <?php foreach ($recent_products as $p): ?>
          <div class="card">
            <!-- <img src="<?php echo htmlspecialchars($p['image_url']); ?>" alt=""> -->
            <a href="product.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></a>
            <p>$<?php echo htmlspecialchars($p['price']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p>You haven’t viewed any products yet.</p>
    <?php endif; ?>
  </div>

  <!-- ===== Recent Categories ===== -->
  <div class="section">
    <h2>📂 Recently Viewed Categories</h2>
    <?php if (!empty($recent_cats)): ?>
      <div class="grid">
        <?php foreach ($recent_cats as $c): ?>
          <div class="card">
            <a href="main.php?cat=<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p>No categories viewed yet.</p>
    <?php endif; ?>
  </div>
</div>

<!-- <footer>
  &copy; <?php echo date("Y"); ?> 2025 all right reserve.
</footer> -->
<footer class="site-footer">
  <div class="container"> 
    <p>&copy; <?php echo date("Y"); ?> All rights reserved.</p>
  </div>
</footer>
</body>
</html>

