 <?php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, uname, password_hash FROM users WHERE uname = ? OR email = ?");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['uname'];
            header("Location: main.php");
            exit;
        } else {
            $error = "Invalid credentials.";
        }
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!--<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Login</h2>
<form method="POST">
  <input name="login" placeholder="Username or Email" required>
  <input name="password" type="password" placeholder="Password" required>
  <button type="submit">Login</button>
</form>
<p style="color:red;"><?php echo $error ?? ''; ?></p>
<p>New user? <a href="register.php">Register</a></p>
</body>
</html> -->



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Amazon Lite</title>

<style>
/* ====== GLOBAL RESET ====== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* ====== BODY STYLE ====== */
body {
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top left, #1a1a2e, #0f0f1a);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
}

/* ====== BACKGROUND GLOW ====== */
body::before, body::after {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    border-radius: 50%;
    background: radial-gradient(circle, #ffd70033, transparent 70%);
    filter: blur(60px);
    animation: float 6s ease-in-out infinite alternate;
}
body::before {
    top: 10%;
    left: 15%;
}
body::after {
    bottom: 10%;
    right: 15%;
    animation-delay: 3s;
}

@keyframes float {
    from { transform: translateY(0) scale(1); }
    to { transform: translateY(25px) scale(1.1); }
}

/* ====== LOGIN BOX ====== */
form {
    background: rgba(255, 255, 255, 0.05);
    padding: 40px 50px;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(255, 215, 0, 0.1);
    backdrop-filter: blur(12px);
    text-align: center;
    z-index: 2;
    width: 320px;
    animation: fadeIn 1.2s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ====== HEADING ====== */
h2 {
    color: #ffd700;
    margin-bottom: 25px;
    font-size: 1.8rem;
    letter-spacing: 1px;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.4);
}

/* ====== INPUT FIELDS ====== */
input {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    outline: none;
    transition: background 0.3s ease, box-shadow 0.3s ease;
}

input::placeholder {
    color: #ccc;
}

input:focus {
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

/* ====== BUTTON ====== */
button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #ffd700, #ffcc33);
    border: none;
    border-radius: 8px;
    color: #111;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 15px;
    transition: all 0.3s ease;
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 25px rgba(255, 215, 0, 0.6);
}

/* ====== TEXT LINKS ====== */
p {
    color: #ccc;
    margin-top: 15px;
    font-size: 0.95rem;
}

a {
    color: #ffd700;
    text-decoration: none;
    transition: color 0.3s ease;
}

a:hover {
    color: #fff;
}

/* ====== ERROR MESSAGE ====== */
p[style*="color:red"] {
    color: #ff6b6b !important;
    font-size: 0.9rem;
    margin-top: 10px;
}
</style>
</head>

<body>
    <form method="POST">
        <h2>Login</h2>
        <input name="login" placeholder="Username or Email" required>
        <input name="password" type="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <p style="color:red;"><?php echo $error ?? ''; ?></p>
        <p>New user? <a href="register.php">Register</a></p>
    </form>
</body>
</html>

