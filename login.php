<?php
require_once __DIR__ . '/config.php';
tambola_start_session();

if (!empty($_SESSION['tambola_admin'])) {
    tambola_redirect();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string)($_POST['password'] ?? '');
    $expected = (string)ADMIN_PASSWORD;
    if ($password !== '' && strlen($password) === strlen($expected) && hash_equals($expected, $password)) {
        session_regenerate_id(true);
        $_SESSION['tambola_admin'] = true;
        tambola_redirect();
    }
    $error = 'Incorrect password. Try again.';
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login · Tambola</title>
<style>
:root{--ink:#172033;--muted:#64748b;--line:#dbe3ef;--blue:#3659d9;--purple:#7954d8}
*{box-sizing:border-box}
html,body{max-width:100%;overflow-x:hidden}
body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;color:var(--ink);font:15px/1.45 system-ui,Segoe UI,Arial;background:
  radial-gradient(circle at 12% 18%,#7c8cff55,transparent 32%),
  radial-gradient(circle at 88% 12%,#b07cff44,transparent 28%),
  linear-gradient(160deg,#1d2768,#3d4ec4 48%,#5b4ec4)}
.card{width:min(440px,100%);background:#fff;border-radius:22px;box-shadow:0 24px 70px #0f172a4d;overflow:hidden}
.hero{padding:28px 28px 20px;background:linear-gradient(120deg,#242d70,#5265d9);color:#fff}
.hero h1{margin:0;font-size:clamp(22px,6vw,26px)}
.hero p{margin:8px 0 0;color:#dbe4ff;font-size:13px}
form{padding:24px 28px 28px;display:grid;gap:14px}
@media(max-width:480px){body{padding:12px}.hero,form{padding:20px}}
label{display:block;font-size:12px;color:var(--muted);margin-bottom:6px;font-weight:650}
input{width:100%;padding:12px 13px;border:1px solid #cbd5e1;border-radius:11px;font:inherit}
input:focus{outline:3px solid #3659d933;border-color:#3659d9}
button{border:0;border-radius:11px;padding:12px 14px;font:inherit;font-weight:750;cursor:pointer;background:linear-gradient(120deg,var(--blue),var(--purple));color:#fff}
button:hover{filter:brightness(1.05)}
.error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:10px;padding:10px 12px;font-size:13px}
</style>
</head>
<body>
  <main class="card">
    <div class="hero">
      <h1>🎟️ Tambola Admin</h1>
      <p>Sign in to create games, generate tickets and call numbers.</p>
    </div>
    <form method="post" action="<?= htmlspecialchars(tambola_url('login'), ENT_QUOTES, 'UTF-8') ?>" autocomplete="on">
      <?php if ($error): ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
      <div>
        <label for="password">Admin password</label>
        <input id="password" name="password" type="password" required autofocus autocomplete="current-password" placeholder="Enter admin password">
      </div>
      <button type="submit">Login to Admin Board</button>
    </form>
  </main>
</body>
</html>
