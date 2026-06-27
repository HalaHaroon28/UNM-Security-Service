<?php
session_start();

$ADMIN_EMAIL    = "admin@unmsecurity.com";
$ADMIN_PASSWORD = "UNM@Secure2026";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($email === $ADMIN_EMAIL && $password === $ADMIN_PASSWORD) {
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_email"]     = $email;
        header("Location: admin/dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Login — UNM Security</title>
  <link rel="icon" type="image/jpeg" href="images/logo.jpeg" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />

  <style>
    :root {
      --navy:     #0a0e1a;
      --steel:    #1c2333;
      --steel-2:  #232b3d;
      --brass:    #b8902e;
      --brass-lt: #d9b35c;
      --ink:      #f3f4f7;
      --mist:     #8d96a8;
      --danger:   #e0625a;

      --font-display: 'Bebas Neue', sans-serif;
      --font-body:    'Inter', sans-serif;
      --font-mono:    'JetBrains Mono', monospace;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: var(--font-body);
      background: var(--navy);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      position: relative;
      overflow: hidden;
    }

    /* faint diagonal gold wash, same language as the homepage hero */
    body::after {
      content: '';
      position: absolute;
      top: 0; right: 0;
      width: 50%;
      height: 100%;
      background: linear-gradient(135deg, transparent 40%, rgba(184,144,46,0.05) 100%);
      pointer-events: none;
    }

    .login-card {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 400px;
      background: var(--steel);
      border: 1px solid rgba(184,144,46,0.18);
      border-top: 3px solid var(--brass);
      border-radius: 2px;
      padding: 44px 36px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.45);
    }

    .login-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 28px;
    }

    .login-logo img {
      width: 40px;
      height: 40px;
      object-fit: cover;
      border-radius: 4px;
      border: 1px solid var(--brass);
      background: #fff;
    }

    .login-logo .brand-name {
      font-family: var(--font-display);
      font-size: 1.4rem;
      letter-spacing: 2px;
      color: var(--ink);
      line-height: 1;
    }

    .login-tag {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--font-mono);
      font-size: 0.68rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--brass-lt);
      border: 1px solid rgba(184,144,46,0.3);
      padding: 5px 12px;
      border-radius: 2px;
      margin-bottom: 18px;
    }

    .login-tag .dot {
      width: 6px; height: 6px;
      border-radius: 50%;
      background: var(--brass);
    }

    .login-card h1 {
      font-family: var(--font-display);
      font-size: 1.9rem;
      letter-spacing: 1px;
      color: var(--ink);
      margin: 0 0 6px;
    }

    .login-card .sub {
      font-size: 0.85rem;
      color: var(--mist);
      margin-bottom: 28px;
      line-height: 1.6;
    }

    .form-label {
      font-size: 0.7rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--mist);
      font-weight: 600;
      margin-bottom: 8px;
      display: block;
    }

    .input-group-custom {
      position: relative;
      margin-bottom: 20px;
    }

    .input-group-custom i {
      position: absolute;
      top: 50%;
      left: 14px;
      transform: translateY(-50%);
      color: var(--brass);
      font-size: 0.95rem;
    }

    .input-group-custom input {
      width: 100%;
      background: var(--navy);
      border: 1px solid rgba(255,255,255,0.1);
      color: var(--ink);
      font-family: var(--font-body);
      font-size: 0.92rem;
      padding: 13px 14px 13px 42px;
      border-radius: 2px;
      transition: border-color 0.2s;
    }

    .input-group-custom input::placeholder { color: #5b6472; }

    .input-group-custom input:focus {
      outline: none;
      border-color: var(--brass);
      box-shadow: 0 0 0 3px rgba(184,144,46,0.15);
    }

    .btn-login {
      width: 100%;
      background: var(--brass);
      color: var(--navy);
      font-weight: 700;
      font-size: 0.82rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: none;
      padding: 14px;
      border-radius: 2px;
      margin-top: 8px;
      transition: background 0.25s, transform 0.2s;
      cursor: pointer;
    }

    .btn-login:hover,
    .btn-login:focus-visible {
      background: var(--brass-lt);
      transform: translateY(-2px);
    }

    .login-error {
      background: rgba(224,98,90,0.1);
      border-left: 3px solid var(--danger);
      color: #f3a39d;
      font-size: 0.82rem;
      padding: 11px 14px;
      border-radius: 2px;
      margin-bottom: 20px;
    }

    .login-footer {
      margin-top: 24px;
      text-align: center;
      font-family: var(--font-mono);
      font-size: 0.68rem;
      letter-spacing: 1px;
      color: #5b6472;
    }

    .login-footer a {
      color: var(--mist);
      text-decoration: none;
    }

    .login-footer a:hover { color: var(--brass-lt); }

    :focus-visible { outline: 2px solid var(--brass); outline-offset: 2px; }
  </style>
</head>
<body>

  <div class="login-card">
    <div class="login-logo">
      <img src="images/logo.jpeg" alt="UNM Security Logo" />
      <span class="brand-name">UNM Security</span>
    </div>

    <span class="login-tag"><span class="dot"></span> Restricted Access</span>

    <h1>Admin Login</h1>
    <p class="sub">Sign in with your administrator credentials to manage the site.</p>

    <?php if ($error): ?>
      <div class="login-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="input-group-custom">
        <label class="form-label" for="email">Email</label>
        <i class="bi bi-envelope-fill"></i>
        <input type="email" id="email" name="email" placeholder="admin@unmsecurity.com" required autofocus />
      </div>

      <div class="input-group-custom">
        <label class="form-label" for="password">Password</label>
        <i class="bi bi-lock-fill"></i>
        <input type="password" id="password" name="password" placeholder="••••••••" required />
      </div>

      <button type="submit" class="btn-login">Sign In</button>
    </form>

    <div class="login-footer">
      <a href="index.php">&larr; Back to website</a>
    </div>
  </div>

</body>
</html>