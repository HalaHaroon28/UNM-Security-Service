<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UNM Admin Panel</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --navy:   #0a0e1a;
      --steel:  #1c2333;
      --steel2: #252d40;
      --gold:   #c9a84c;
      --gold-lt:#e8c96b;
      --smoke:  #a8b0c0;
      --white:  #f0f2f5;
      --bg:     #f2f3f5;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Inter', sans-serif;
      background-color: var(--bg);
    }

    /* ── Sidebar ── */
    .sidebar {
      width: 250px;
      height: 100vh;
      background-color: var(--navy);
      position: fixed;
      top: 0;
      left: 0;
      color: var(--white);
      padding-top: 20px;
      z-index: 1000;
      border-right: 2px solid var(--gold);
      overflow-y: auto;
    }

    .sidebar .brand {
      text-align: center;
      padding: 10px 0 25px;
      border-bottom: 1px solid rgba(201,168,76,0.15);
      margin-bottom: 20px;
    }

    .sidebar .brand h3 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.8rem;
      color: var(--gold);
      letter-spacing: 2px;
      margin: 0;
    }

    .sidebar .brand span {
      font-size: 0.6rem;
      letter-spacing: 3px;
      color: var(--smoke);
      text-transform: uppercase;
      display: block;
      margin-top: -4px;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 13px 24px;
      color: var(--smoke);
      text-decoration: none;
      transition: all 0.3s ease;
      border-left: 3px solid transparent;
      font-size: 0.85rem;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    .sidebar a:hover {
      background-color: rgba(201,168,76,0.08);
      color: var(--white);
      border-left: 3px solid var(--gold);
    }

    .sidebar a.active {
      background-color: rgba(201,168,76,0.12);
      color: var(--gold);
      border-left: 3px solid var(--gold);
    }

    .sidebar a i {
      font-size: 1.2rem;
      width: 24px;
      text-align: center;
      color: var(--gold);
    }

    .sidebar .logout-link {
      margin-top: 30px;
      border-top: 1px solid rgba(201,168,76,0.15);
      padding-top: 20px;
    }

    .sidebar .logout-link a {
      color: #ff6b6b;
    }

    .sidebar .logout-link a i {
      color: #ff6b6b;
    }

    /* ── Main Content ── */
    .main-content {
      margin-left: 250px;
      padding: 20px 30px;
      background-color: var(--bg);
      min-height: 100vh;
    }

    /* ── Top Navbar ── */
    .top-navbar {
      background-color: var(--steel);
      padding: 14px 28px;
      color: var(--white);
      border-bottom: 2px solid var(--gold);
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: -20px -30px 20px -30px;
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .top-navbar h4 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.6rem;
      color: var(--gold);
      letter-spacing: 2px;
      margin: 0;
    }

    .top-navbar .admin-info {
      font-size: 0.85rem;
      color: var(--smoke);
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .top-navbar .admin-info .badge-gold {
      background: var(--gold);
      color: var(--navy);
      padding: 4px 14px;
      border-radius: 2px;
      font-weight: 600;
      font-size: 0.7rem;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    /* ── Responsive ── */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        border-right: none;
        border-bottom: 2px solid var(--gold);
      }
      .main-content {
        margin-left: 0;
        padding: 15px;
      }
      .top-navbar {
        margin: -15px -15px 20px -15px;
        padding: 12px 18px;
        flex-direction: column;
        gap: 8px;
        text-align: center;
      }
      .top-navbar h4 {
        font-size: 1.3rem;
      }
      .sidebar .brand h3 {
        font-size: 1.4rem;
      }
    }

    @media (max-width: 576px) {
      .main-content {
        padding: 10px;
      }
      .top-navbar {
        margin: -10px -10px 15px -10px;
        padding: 10px 14px;
      }
      .top-navbar h4 {
        font-size: 1.1rem;
      }
    }
  </style>
</head>
<body>

<!-- ── Sidebar ── -->
<div class="sidebar">
  <div class="brand">
    <h3><i class="bi bi-shield-lock-fill me-2"></i>UNM</h3>
    <span>Security Admin</span>
  </div>

  <a href="../dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
    <i class="bi bi-speedometer2"></i> Dashboard
  </a>
  <a href="../services/fetch.php" class="<?= strpos($_SERVER['PHP_SELF'], 'services') !== false ? 'active' : '' ?>">
    <i class="bi bi-tools"></i> Manage Services
  </a>
  <a href="../jobs/viewjobs.php" class="<?= strpos($_SERVER['PHP_SELF'], 'jobs') !== false && strpos($_SERVER['PHP_SELF'], 'applications') === false ? 'active' : '' ?>">
    <i class="bi bi-briefcase"></i> Job Openings
  </a>
  <a href="fetch.php" class="<?= strpos($_SERVER['PHP_SELF'], 'feedbacks') !== false ? 'active' : '' ?>">
    <i class="bi bi-chat-left-text"></i> Messages
  </a>
  <a href="../jobs/applications.php" class="<?= strpos($_SERVER['PHP_SELF'], 'applications') !== false ? 'active' : '' ?>">
    <i class="bi bi-file-earmark-person"></i> Job Applications
  </a>
  <a href="../about/fetch.php" class="<?= strpos($_SERVER['PHP_SELF'], 'about') !== false ? 'active' : '' ?>">
    <i class="bi bi-info-circle"></i> About
  </a>

  <div class="logout-link">
    <a href="../../User/index.php">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>
  </div>
  </div>

<!-- ── Main Content ── -->
<div class="main-content">

  <!-- Top Navbar -->
  <div class="top-navbar">
    <h4><i class="bi bi-shield-fill-check me-2"></i>UNM Security Admin Panel</h4>
    <div class="admin-info">
      <span><i class="bi bi-person-circle me-1"></i> Admin</span>
      <span class="badge-gold"><i class="bi bi-clock me-1"></i> <?= date('h:i A') ?></span>
    </div>
  </div>