<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ================= FETCH ALL CATEGORIES ================= //
$cats = $conn->query("SELECT * FROM categories");

// ================= FILTER PRODUCTS BY CATEGORY ================= //
$cat_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
if ($cat_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ?");
    $stmt->bind_param("i", $cat_id);
} else {
    $stmt = $conn->prepare("SELECT * FROM products");
}
$stmt->execute();
$products = $stmt->get_result();

// ================= FETCH RECOMMENDATIONS (FROM COOKIE) ================= //
$recommendations = [];
$cookie_name = "views_$user_id";

if (isset($_COOKIE[$cookie_name])) {
    $viewed_ids = json_decode($_COOKIE[$cookie_name], true);
    if (is_array($viewed_ids) && count($viewed_ids) > 0) {
        $placeholders = implode(',', array_fill(0, count($viewed_ids), '?'));
        $types = str_repeat('i', count($viewed_ids));
        $rec_stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $rec_stmt->bind_param($types, ...$viewed_ids);
        $rec_stmt->execute();
        $recommendations = $rec_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

// ================= FETCH RECENTLY VIEWED CATEGORIES (FROM COOKIE) ================= //
$recent_cats = [];
$cat_cookie_name = "categories_$user_id"; // e.g. categories_5

if (isset($_COOKIE[$cat_cookie_name])) {
    $recent_cats = json_decode($_COOKIE[$cat_cookie_name], true);
    if (!is_array($recent_cats)) $recent_cats = [];
}

// ================= LOAD CATEGORY IDS FOR HIGHLIGHTING ================= //
$highlight_ids = [];
if (!empty($recent_cats)) {
    $highlight_ids = array_column($recent_cats, 'id');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Main</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="style.css">


    <style>
        /* ======== DARK ELEGANCE THEME ======== */
        body {
            background: linear-gradient(135deg, #0f0f1a, #1a1a2e, #2b2b45);
            background-size: 400% 400%;
            animation: bgFlow 12s ease infinite;
            color: #e8e8f1;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
        }

        /* animated background flow */
        @keyframes bgFlow {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        header {
            background: rgba(20, 20, 40, 0.9);
            color: #fff;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        header:hover {
            box-shadow: 0 6px 30px rgba(124, 92, 255, 0.5);
        }

        header h1 {
            text-align: center;
            margin-top: 20px;
            color: #ffffff;
            letter-spacing: 1px;
            text-shadow: 0 2px 6px rgba(255, 255, 255, 0.2);
        }

        /* make sidebar soft dark */
        aside {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(6px);
            border-radius: 10px;
            padding: 15px;
            color: #fff;
        }

        /* product cards with dark glow */
        .product-card {
            background: #1f1f33;
            border: 1px solid rgba(255, 255, 255, 0.05);
            color: #ddd;
        }

        .product-card h3 {
            color: #fff;
        }

        .product-card a {
            color: #5c8cff;
        }

        .product-card a:hover::after {
            background: linear-gradient(90deg, #5c8cff, #9aaaff);
        }

        /* categories / recommendations */
        .recent-categories,
        .all-categories {
            color: #fff;

        }

        .recent-cat-item {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        .recent-cat-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* cookie popup glassy effect */
        #cookie-popup {
            background: rgba(30, 30, 50, 0.9);
            color: #eee;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
        }

        nav {
            /* background-color: #222;  */
            padding: 12px 20px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        nav a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            background: #3b3b5c;
            padding: 8px 16px;
            border-radius: 6px;
            transition: 0.3s ease;
        }

        nav a:hover {
            background-color: #5c5cff;
            color: #fff;
            transform: scale(1.05);
        }

        nav a:first-child {
            background-color: #ff4b4b;
            /* red logout button */
        }

        nav a:first-child:hover {
            background-color: #ff2d2d;
        }

        /* ===== Recently Viewed Categories Styling ===== */
        .recent-categories {
            background: #f9f9f9;
            padding: 15px;
            margin-top: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .recent-categories h3 {
            margin-bottom: 10px;
            color: #1f1f33;
        }

        .recent-cat-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .recent-cat-item {
            background: white;
            padding: 10px 15px;
            border-radius: 6px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .recent-cat-item:hover {
            transform: scale(1.05);
            background: #eef2f5;
        }

        .recent-cat-item a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        /* ===== All Categories Styling + Highlight ===== */
        .all-categories {
            padding: 0;
        }

        .all-categories li {
            background-color: #eef2f5;
            padding: 8px;
            margin-bottom: 5px;
            border-radius: 5px;
            list-style: none;
            transition: 0.3s;
        }

        .all-categories li.selected-cat {
            background-color: #dceffd;
            /* Highlight color */
            font-weight: bold;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .all-categories li.selected-cat a {
            color: #0056b3;
        }

        .all-categories a {
            text-decoration: none;
            color: #333;
        }

        /* ===== Product Grid ===== */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            transition: 0.3s;
        }

        .product-card:hover {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .product-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
        }

        .product-card a {
            display: inline-block;
            margin-top: 8px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        /* ===== Fake Cookie Popup ===== */
        #cookie-popup {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            padding: 20px;
            max-width: 320px;
            display: none;
            z-index: 1000;
        }

        #cookie-popup h3 {
            margin-top: 0;
            color: #333;
        }

        #cookie-popup p {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }

        .cookie-buttons {
            text-align: right;
        }

        .cookie-buttons button {
            margin-left: 10px;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .accept-btn {
            background: #4CAF50;
            color: white;
        }

        .reject-btn {
            background: #ccc;
            color: black;
        }

        
    </style>
</head>

<body>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
        <nav>
            <a href="logout.php" onclick="return confirm('Logout?')">Logout</a>
            <!-- <a href="dashboard.php">Dashboard</a> -->
        </nav>
    </header>

    <div class="container" style="display:flex; gap:20px;">
        <aside style="width:250px;">
            <!-- ====== SHOW RECENTLY VIEWED CATEGORIES IF COOKIE EXISTS ====== -->
            <?php if (!empty($recent_cats)): ?>
                <div class="recent-categories">
                    <h3>Recently Viewed Categories</h3>
                    <div class="recent-cat-grid">
                        <?php foreach ($recent_cats as $cat): ?>
                            <div class="recent-cat-item">
                                <a href="main.php?cat=<?php echo htmlspecialchars($cat['id']); ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- ====== SHOW ALL CATEGORIES (HIGHLIGHT SAVED ONES) ====== -->
            <h3>All Categories</h3>
            <ul class="all-categories">
                <?php while ($c = $cats->fetch_assoc()):
                    $is_selected = in_array($c['id'], $highlight_ids);
                ?>
                    <li class="<?php echo $is_selected ? 'selected-cat' : ''; ?>">
                        <a href="set_category_cookie.php?cat=<?php echo $c['id']; ?>&name=<?php echo urlencode($c['name']); ?>">
                            <?php echo htmlspecialchars($c['name']); ?>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>

            <!-- ====== RECOMMENDED PRODUCTS (FROM COOKIE) ====== -->
            <?php if (!empty($recommendations)): ?>
                <div class="recent-categories">
                    <h3>Recommended for You</h3>
                    <div class="recent-cat-grid">
                        <?php foreach ($recommendations as $r): ?>
                            <div class="recent-cat-item">
                                <a href="product.php?id=<?php echo $r['id']; ?>">
                                    <?php echo htmlspecialchars($r['name']); ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </aside>

        <!-- ====== MAIN PRODUCT SECTION ====== -->
        <main style="flex:1;">
            <h2>Products</h2>
            <div class="product-grid">
                <?php while ($p = $products->fetch_assoc()): ?>
                    <div class="product-card">
                        <!-- <img src="<?php echo htmlspecialchars($p['image_url']); ?>" alt=""> -->
                        <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                        <p><?php echo htmlspecialchars($p['description']); ?></p>
                        <strong>$<?php echo htmlspecialchars($p['price']); ?></strong><br>
                        <a href="product.php?id=<?php echo $p['id']; ?>">View</a>
                    </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>

    <!-- ==== Fake Cookie Popup ==== -->
    <div id="cookie-popup">
        <h3>🍪 Cookie Preferences</h3>
        <p>We use cookies to personalize your experience. Accept cookies to improve your shopping journey!</p>
        <div class="cookie-buttons">
            <button class="reject-btn" id="rejectCookies">Reject</button>
            <button class="accept-btn" id="acceptCookies">Accept</button>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const userId = "<?php echo $user_id; ?>";
            const cookieName = "categories_" + userId;
            const popup = document.getElementById("cookie-popup");

            // Show popup only if the user does NOT have a categories_<user_id> cookie
            if (!document.cookie.split('; ').find(row => row.startsWith(cookieName + '='))) {
                popup.style.display = "block";
            }

            // Accept cookies
            document.getElementById("acceptCookies").addEventListener("click", function() {
                document.cookie = cookieName + "=[]; path=/; max-age=" + (60 * 60 * 24 * 365);
                popup.style.display = "none";
            });

            // Reject cookies
            document.getElementById("rejectCookies").addEventListener("click", function() {
                popup.style.display = "none";
            });
        });








        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.product-card');
            cards.forEach((card, i) => {
                // minor stagger by index
                card.style.animationDelay = `${i * 80}ms`;
                // ensure final visible state (in case of dynamic injection)
                card.addEventListener('animationend', () => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                });
            });

            // optional: gentle entrance for recent items with little delay
            const recent = document.querySelectorAll('.recent-cat-item');
            recent.forEach((el, i) => {
                el.style.animationDelay = `${200 + i*60}ms`;
            });

            // cookie popup: if already visible, give it a gentle wobble after entrance
            const popup = document.getElementById('cookie-popup');
            if (popup && popup.style.display !== 'none') {
                setTimeout(() => popup.animate([{
                    transform: 'translateY(0)'
                }, {
                    transform: 'translateY(-6px)'
                }, {
                    transform: 'translateY(0)'
                }], {
                    duration: 600,
                    easing: 'ease-out'
                }), 700);
            }
        });



    </script>

<link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
<script type="module">
	import { createChat } from 'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js';

createChat({
	webhookUrl: 'http://localhost:5678/webhook/c2e46a13-f9fb-433b-b8d5-9092b0855f20/chat',
	webhookConfig: {
		method: 'POST',
		headers: {}
	},
	target: '#n8n-chat',
	mode: 'window',
	chatInputKey: 'chatInput',
	chatSessionKey: 'sessionId',
	loadPreviousSession: true,
	metadata: {},
	showWelcomeScreen: false,
	defaultLanguage: 'en',
	initialMessages: [
		'Hi there! 👋',
		'My name is Isha. How can I assist you today?'
	],
	i18n: {
		en: {
			title: 'Hi there! 👋',
			subtitle: "Start a chat. We're here to help you 24/7.",
			footer: '',
			getStarted: 'New Conversation',
			inputPlaceholder: 'Type your question..',
		},
	},
	enableStreaming: false,
});
</script>


    <script src="scripts.js"></script>
</body>

</html>