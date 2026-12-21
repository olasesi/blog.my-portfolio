<?php
require_once __DIR__ . '/../config.load.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

session_start_safe();

// Already logged in -> go to dashboard
if (is_logged_in()) redirect(ADMIN_URL . '/index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        $pdo = db_safe();
        if ($pdo) {
            $st = $pdo->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
            $st->execute([$email]);
            $admin = $st->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                login_admin($admin);
                redirect(ADMIN_URL . '/index.php');
            }
            $error = 'Invalid email or password.';
        } else {
            $error = 'Database connection failed. Check your configuration.';
        }
    } else {
        $error = 'Email and password are required.';
    }
    // Throttle brute-force slightly
    sleep(1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin Login - Ahmed Olusesi Blog</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: 'Segoe UI', sans-serif;
    background: #07111F;
    color: #AAC0D6;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}
.card {
    background: #0C1A2E;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 2.5rem;
    width: 100%;
    max-width: 400px;
}
.logo { font-size: 1.4rem; font-weight: 800; color: #fff; margin-bottom: 0.2rem; }
.logo span { color: #00C9AE; }
.sub { font-size: 0.8rem; color: #7A91AA; margin-bottom: 1.5rem; }
label { display:block; font-size:0.8rem; margin-bottom:0.35rem; color:#AAC0D6; }
input {
    width:100%; padding:0.75rem 0.9rem; border-radius:8px;
    border:1px solid rgba(255,255,255,0.12); background:#07111F; color:#fff;
    margin-bottom:1rem; outline:none;
}
input:focus { border-color:#00C9AE; }
button {
    width:100%; padding:0.8rem 1rem; border:0; border-radius:8px;
    background:#00C9AE; color:#07111F; font-weight:700; cursor:pointer;
}
.error { background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); color:#FCA5A5; padding:0.75rem 0.9rem; border-radius:8px; margin-bottom:1rem; font-size:0.85rem; }
</style>
</head>
<body>
  <div class="card">
    <div class="logo">Ahmed <span>Olusesi</span></div>
    <p class="sub">Blog admin login</p>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" action="">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" />
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required />
      <button type="submit">Sign in</button>
    </form>
  </div>
</body>
</html>

