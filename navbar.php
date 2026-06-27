<?php include_once 'connection.php'; ?>
<style>
  /* ════════════════════════════════════════════════════════
     SHARED DESIGN SYSTEM — lives here since navbar.php is
     included on every page. Don't redeclare these elsewhere.
  ════════════════════════════════════════════════════════ */
  :root {
    /* core palette */
    --navy:     #0a0e1a;
    --navy-2:   #111727;
    --steel:    #1c2333;
    --steel-2:  #232b3d;
    --brass:    #b8902e;
    --brass-lt: #d9b35c;
    --ink:      #f3f4f7;
    --mist:     #8d96a8;
    --slate:    #5b6472;
    --paper:    #f3f4f6;
    --status:   #4ade80; /* used once: the "armed" indicator dot */

    /* type roles */
    --font-display: 'Bebas Neue', sans-serif;
    --font-body:    'Inter', sans-serif;
    --font-mono:    'JetBrains Mono', monospace;

    /* spacing scale — use these instead of one-off px values */
    --space-1: 4px;
    --space-2: 8px;
    --space-3: 16px;
    --space-4: 24px;
    --space-5: 32px;
    --space-6: 48px;
    --space-7: 64px;
    --space-8: 96px;
    --section-pad: clamp(64px, 9vw, 120px);

    /* fixed header geometry, referenced by body padding-top */
    --topbar-height: 28px;
    --navbar-height: 72px;
  }

  *, *::before, *::after { box-sizing: border-box; }

  html { scroll-behavior: smooth; }

  body {
    margin: 0;
    font-family: var(--font-body);
    background-color: var(--paper);
    color: #222;
    padding-top: calc(var(--topbar-height) + var(--navbar-height));
  }

  a { -webkit-tap-highlight-color: transparent; }

  :focus-visible {
    outline: 2px solid var(--brass);
    outline-offset: 2px;
  }

  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
  }

  /* ════════════════════════════════════════════════════════
     HEADER — topbar + navbar
  ════════════════════════════════════════════════════════ */
  .site-header {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1029;
    display: flex;
    flex-direction: column;
  }

  .topbar {
    background-color: var(--navy);
    border-bottom: 1px solid rgba(184,144,46,0.25);
    font-size: 0.75rem;
    color: var(--mist);
    padding: 5px 0;
    height: var(--topbar-height);
    display: flex;
    align-items: center;
    overflow: hidden;
    transition: height 0.3s ease, opacity 0.3s ease, padding 0.3s ease;
  }

  .topbar a { color: var(--mist); text-decoration: none; }
  .topbar a:hover { color: var(--brass-lt); }

  .topbar .social-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
  }

  .navbar {
    background-color: var(--steel);
    border-bottom: 2px solid var(--brass);
    padding: 0;
    min-height: var(--navbar-height);
    transition: box-shadow 0.3s ease;
  }

  .navbar-brand {
    font-family: var(--font-display);
    font-size: 1.75rem;
    letter-spacing: 3px;
    color: var(--ink) !important;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 0 14px 20px;
    text-decoration: none;
    line-height: 1;
  }

  .brand-logo {
    width: 44px;
    height: 44px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid var(--brass);
    background-color: #fff;
  }

  .brand-text { display: flex; flex-direction: column; line-height: 1.1; }

  .brand-text span {
    display: block;
    font-size: 0.6rem;
    letter-spacing: 4px;
    color: var(--brass);
    font-family: var(--font-body);
    font-weight: 500;
    margin-top: -4px;
    text-transform: uppercase;
  }

  .navbar-nav .nav-link {
    font-family: var(--font-body);
    font-weight: 500;
    font-size: 0.82rem;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--mist) !important;
    padding: 26px 16px !important;
    position: relative;
    transition: color 0.25s;
  }

  .navbar-nav .nav-link::after {
    content: '';
    position: absolute;
    bottom: 0; left: 16px; right: 16px;
    height: 2px;
    background: var(--brass);
    transform: scaleX(0);
    transition: transform 0.25s ease;
  }

  .navbar-nav .nav-link:hover,
  .navbar-nav .nav-link.active { color: var(--ink) !important; }

  .navbar-nav .nav-link:hover::after,
  .navbar-nav .nav-link.active::after { transform: scaleX(1); }

  .btn-nav-cta {
    background: var(--brass);
    color: var(--navy) !important;
    font-weight: 700;
    font-size: 0.78rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: none;
    padding: 9px 22px !important;
    margin: 16px 0 16px 12px;
    transition: background 0.25s, transform 0.2s;
    border-radius: 2px;
  }

  .btn-nav-cta::after { display: none !important; }

  .btn-nav-cta:hover,
  .btn-nav-cta:focus-visible {
    background: var(--brass-lt) !important;
    color: var(--navy) !important;
    transform: translateY(-1px);
  }

  .nav-divider {
    width: 1px;
    background: rgba(255,255,255,0.1);
    margin: 20px 4px;
  }

  .navbar-toggler {
    border: 1px solid rgba(184,144,46,0.4);
    padding: 6px 10px;
    margin-right: 10px;
  }

  .navbar-toggler:focus { box-shadow: none; }

  /* ════════════════════════════════════════════════════════
     SERVICES DROPDOWN — hover (desktop) / tap (mobile)
  ════════════════════════════════════════════════════════ */
  .nav-item-services {
    position: relative;
  }

  .nav-item-services > .nav-link {
    display: flex;
    align-items: center;
    cursor: pointer;
  }

  .services-caret {
    font-size: 0.55rem;
    margin-left: 6px;
    transition: transform 0.25s ease;
  }

  .nav-item-services.open .services-caret { transform: rotate(180deg); }

  .services-dropdown {
    list-style: none;
    margin: 0;
    padding: 6px 0;
    background: var(--steel-2);
  }

  .services-dropdown .dropdown-item-link {
    display: block;
    padding: 10px 22px;
    font-size: 0.8rem;
    font-weight: 500;
    letter-spacing: 0.3px;
    color: var(--mist);
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.2s, color 0.2s, padding-left 0.2s;
  }

  .services-dropdown .dropdown-item-link:hover,
  .services-dropdown .dropdown-item-link:focus-visible {
    background: rgba(184,144,46,0.14);
    color: var(--brass-lt);
    padding-left: 28px;
  }

  .services-dropdown .dropdown-empty {
    display: block;
    padding: 10px 22px;
    font-size: 0.78rem;
    color: var(--slate);
    white-space: nowrap;
  }

  @media (min-width: 992px) {
    .services-dropdown {
      position: absolute;
      top: 100%;
      left: 0;
      min-width: 230px;
      border-top: 2px solid var(--brass);
      box-shadow: 0 16px 32px rgba(0,0,0,0.4);
      opacity: 0;
      visibility: hidden;
      transform: translateY(6px);
      transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
      z-index: 1030;
    }

    .nav-item-services:hover .services-dropdown,
    .nav-item-services.open .services-dropdown {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
  }

  /* ── MOBILE ── */
  @media (max-width: 991px) {
    .site-header { position: relative; }
    body { padding-top: 0 !important; }

    .navbar-collapse {
      border-top: 1px solid rgba(184,144,46,0.18);
    }

    .navbar-nav .nav-link { padding: 14px 20px !important; }
    .navbar-nav .nav-link::after { left: 20px; right: 20px; bottom: 0; }
    .btn-nav-cta { margin: 8px 20px 16px !important; display: inline-block; }
    .nav-divider { display: none; }

    .services-dropdown {
      display: none;
      width: 100%;
      background: var(--navy-2);
      border-left: 2px solid var(--brass);
    }

    .nav-item-services.open .services-dropdown { display: block; }

    .services-dropdown .dropdown-item-link {
      padding: 10px 20px 10px 32px;
    }
  }

  @media (max-width: 576px) {
    :root {
      --topbar-height: 24px;
      --navbar-height: 64px;
    }

    .topbar { font-size: 0.6rem; padding: 3px 0; }
    .brand-logo { width: 36px; height: 36px; }
    .navbar-brand { font-size: 1.3rem; padding-left: 12px; }
    .brand-text span { font-size: 0.45rem; letter-spacing: 2px; }
    .navbar { min-height: var(--navbar-height) !important; }
    .topbar .container-fluid { padding-left: 12px !important; padding-right: 12px !important; }
  }
</style>

<!-- ── SINGLE FIXED WRAPPER ── -->
<div class="site-header" id="siteHeader">

  <!-- Topbar -->
  <div class="topbar" id="topbar">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
      <span><i class="bi bi-telephone-fill me-1" style="color:var(--brass)"></i> +92 316 377 0937</span>
      <span class="d-flex align-items-center">
        <a href="mailto:info@unmsecurity.com"><i class="bi bi-envelope-fill me-1" style="color:var(--brass)"></i>info@unmsecurity.com</a>
        <span class="mx-2">|</span>
        <a href="#" class="social-link" aria-label="UNM Security on Facebook"><i class="bi bi-facebook"></i></a>
        <a href="#" class="social-link" aria-label="UNM Security on Instagram"><i class="bi bi-instagram"></i></a>
      </span>
    </div>
  </div>

  <!-- Main Navbar -->
  <nav class="navbar navbar-expand-lg" id="mainNav">
    <div class="container-fluid px-0">

      <a class="navbar-brand" href="index.php">
        <img src="images/logo.jpeg" alt="UNM Security Logo" class="brand-logo" />
        <div class="brand-text">
          UNM Security
          <span>Protection You Can Trust</span>
        </div>
      </a>

      <button class="navbar-toggler ms-auto" type="button"
        data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
        <i class="bi bi-list text-white fs-4"></i>
      </button>

      <div class="collapse navbar-collapse justify-content-end pe-3" id="navbarNav">
        <ul class="navbar-nav align-items-lg-center">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="d-none d-lg-block nav-divider"></li>

          <li class="nav-item nav-item-services" id="servicesNavItem">
            <a class="nav-link" href="#" id="servicesNavLink" aria-haspopup="true" aria-expanded="false">
              Services <i class="bi bi-chevron-down services-caret"></i>
            </a>
            <ul class="services-dropdown">
              <?php
              $navServicesSql = "SELECT Id, Title FROM services ORDER BY Title ASC";
              $navServicesResult = mysqli_query($con, $navServicesSql);

              if ($navServicesResult && mysqli_num_rows($navServicesResult) > 0) {
                while ($navService = mysqli_fetch_assoc($navServicesResult)) {
                  $navServiceId    = (int) $navService['Id'];
                  $navServiceTitle = htmlspecialchars($navService['Title']);
                  echo '<li><a class="dropdown-item-link" href="description.php?id=' . $navServiceId . '">' . $navServiceTitle . '</a></li>';
                }
              } else {
                echo '<li><span class="dropdown-empty">No services available</span></li>';
              }
              ?>
            </ul>
          </li>

          <li class="d-none d-lg-block nav-divider"></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="vip-protocol.php">VIP Protocol</a></li>
          <li class="d-none d-lg-block nav-divider"></li>
          <li class="nav-item"><a class="nav-link" href="careers.php">Careers</a></li>
          <li class="nav-item"><a class="btn-nav-cta" href="contact.php">Contact Us</a></li>
        </ul>
      </div>

    </div>
  </nav>

</div><!-- /.site-header -->

<script>
  // Scroll effect — desktop only: collapse the topbar as the page scrolls
  window.addEventListener('scroll', () => {
    const nav    = document.getElementById('mainNav');
    const topbar = document.getElementById('topbar');
    if (!nav || !topbar) return;

    if (window.innerWidth > 991) {
      if (window.scrollY > 60) {
        topbar.style.height  = '0';
        topbar.style.padding = '0';
        topbar.style.opacity = '0';
        nav.style.boxShadow  = '0 4px 20px rgba(0,0,0,0.5)';
      } else {
        topbar.style.height  = '';
        topbar.style.padding = '';
        topbar.style.opacity = '';
        nav.style.boxShadow  = 'none';
      }
    }
  });

  // Reset on resize so mobile/desktop states don't get stuck
  window.addEventListener('resize', () => {
    const topbar = document.getElementById('topbar');
    const nav    = document.getElementById('mainNav');
    if (!topbar || !nav) return;
    topbar.style.height  = '';
    topbar.style.padding = '';
    topbar.style.opacity = '';
    nav.style.boxShadow  = '';
  });

  // Services dropdown — works by click on all devices, plus hover on desktop via CSS
  (function () {
    const servicesItem = document.getElementById('servicesNavItem');
    const servicesLink = document.getElementById('servicesNavLink');
    if (!servicesItem || !servicesLink) return;

    function setOpen(isOpen) {
      servicesItem.classList.toggle('open', isOpen);
      servicesLink.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    servicesLink.addEventListener('click', function (e) {
      e.preventDefault();
      setOpen(!servicesItem.classList.contains('open'));
    });

    // Close when clicking anywhere outside
    document.addEventListener('click', function (e) {
      if (!servicesItem.contains(e.target)) {
        setOpen(false);
      }
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setOpen(false);
    });

    // Reset stuck "open" state when leaving hover on desktop
    servicesItem.addEventListener('mouseleave', function () {
      if (window.innerWidth > 991) setOpen(false);
    });

    // Close the dropdown (and collapsed mobile menu) after picking a service
    servicesItem.addEventListener('click', function (e) {
      if (e.target.closest('.dropdown-item-link')) {
        setOpen(false);
        const navbarNav = document.getElementById('navbarNav');
        if (navbarNav && navbarNav.classList.contains('show') && window.bootstrap) {
          const bsCollapse = window.bootstrap.Collapse.getInstance(navbarNav) || new window.bootstrap.Collapse(navbarNav, { toggle: false });
          bsCollapse.hide();
        }
      }
    });
  })();
</script>