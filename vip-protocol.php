<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>VIP Protocol & Close Protection – UNM Security Services</title>
  <link rel="icon" type="image/jpeg" href="images/logo.jpeg?v=3" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --navy: #0a0e1a;
      --steel: #1c2333;
      --steel2: #252d40;
      --gold: #c9a84c;
      --gold-lt: #e8c96b;
      --smoke: #a8b0c0;
      --white: #f0f2f5;
      --bg: #f2f3f5;
      --navbar-height: 72px;
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg);
      color: #222;
      margin: 0;
      padding-top: var(--navbar-height);
    }

    /* ──────────────────────────────
      CLEAN TEXT HERO (NO VIDEO HERO)
    ────────────────────────────── */
    .hero-premium {
      background: linear-gradient(135deg, var(--navy) 60%, var(--steel) 100%);
      padding: 100px 0 80px 0;
      position: relative;
      border-bottom: 3px solid var(--gold);
    }

    .hero-eyebrow {
      font-size: 0.75rem;
      letter-spacing: 5px;
      text-transform: uppercase;
      color: var(--gold);
      font-weight: 700;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .hero-eyebrow::before {
      content: '';
      display: inline-block;
      width: 30px;
      height: 2px;
      background: var(--gold);
    }

    .hero-premium h1 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(3rem, 5vw, 4.5rem);
      color: var(--white);
      line-height: 1.0;
      letter-spacing: 2px;
      margin-bottom: 15px;
    }

    .hero-premium h1 em {
      color: var(--gold);
      font-style: normal;
    }

    .hero-premium p {
      font-size: 1.1rem;
      color: var(--smoke);
      max-width: 650px;
      line-height: 1.8;
      margin-bottom: 0;
    }

    /* ──────────────────────────────
      SECTION GENERALS
    ────────────────────────────── */
    .section-label {
      font-size: 0.72rem;
      letter-spacing: 4px;
      text-transform: uppercase;
      color: var(--gold);
      font-weight: 700;
      margin-bottom: 12px;
    }

    .section-title {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(2.2rem, 3.5vw, 3.2rem);
      letter-spacing: 1.5px;
      color: var(--navy);
      line-height: 1.1;
      margin-bottom: 20px;
    }

    .section-title.light {
      color: var(--white);
    }

    /* ──────────────────────────────
      VIDEO IN CONTENT SECTION
    ────────────────────────────── */
    .video-content-section {
      padding: 90px 0;
      background: #fff;
    }

    .video-frame-wrapper {
      position: relative;
      border: 3px solid var(--steel);
      border-radius: 6px;
      overflow: hidden;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
      background: var(--navy);
    }

    .content-video {
      width: 100%;
      display: block;
      object-fit: cover;
      height: 380px;
    }

    .vip-feature-box {
      background: var(--bg);
      padding: 20px;
      border-radius: 4px;
      margin-bottom: 16px;
      border-left: 4px solid var(--gold);
    }

    .vip-feature-box h5 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.25rem;
      color: var(--navy);
      margin-bottom: 6px;
    }

    /* ──────────────────────────────
      IMAGE GALLERY / CONTENT GRID
    ────────────────────────────── */
    .vip-gallery-section {
      padding: 90px 0;
      background: var(--bg);
    }

    .gallery-card {
      background: #fff;
      border-radius: 4px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
      transition: transform 0.3s ease;
      height: 100%;
    }

    .gallery-card:hover {
      transform: translateY(-5px);
    }

    .gallery-img-wrapper {
      position: relative;
      height: 240px;
      overflow: hidden;
    }

    .gallery-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .gallery-card:hover .gallery-img {
      transform: scale(1.06);
    }

    .gallery-body {
      padding: 24px;
    }

    .gallery-body h5 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.4rem;
      color: var(--navy);
      letter-spacing: 0.5px;
      margin-bottom: 8px;
    }

    /* ──────────────────────────────
      NEW: DIPLOMATIC PRESENCE SECTION STYLE
    ────────────────────────────── */
    .diplomatic-showcase-section {
      padding: 90px 0;
      background: #fff;
    }

    .diplomatic-img-wrapper {
      border: 4px solid var(--navy);
      border-radius: 4px;
      overflow: hidden;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .diplomatic-img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ──────────────────────────────
      PREMIUM CAPABILITIES GRID
    ────────────────────────────── */
    .premium-grid-section {
      padding: 90px 0;
      background: var(--navy);
    }

    .premium-card {
      background: var(--steel);
      border: 1px solid rgba(201, 168, 76, 0.12);
      border-radius: 4px;
      padding: 40px 30px;
      height: 100%;
      transition: all 0.35s ease;
    }

    .premium-card:hover {
      border-color: var(--gold);
      transform: translateY(-5px);
      background: var(--steel2);
    }

    .premium-icon-circle {
      width: 60px;
      height: 60px;
      background: rgba(201, 168, 76, 0.1);
      border: 1px solid rgba(201, 168, 76, 0.3);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      color: var(--gold);
      font-size: 1.6rem;
    }

    .premium-card h5 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.4rem;
      color: var(--white);
      margin-bottom: 12px;
    }

    .premium-card p {
      font-size: 0.9rem;
      color: var(--smoke);
      line-height: 1.7;
      margin: 0;
    }

    /* ──────────────────────────────
      CTA BAND
    ────────────────────────────── */
    .cta-section {
      padding: 80px 0;
      background: var(--steel);
      border-top: 3px solid var(--gold);
    }

    .btn-primary-gold {
      background: var(--gold);
      color: var(--navy);
      font-weight: 700;
      font-size: 0.85rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      border: none;
      padding: 16px 42px;
      border-radius: 2px;
      transition: all 0.25s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-primary-gold:hover {
      background: var(--gold-lt);
      transform: translateY(-2px);
    }

    .whatsapp-float {
      position: fixed;
      bottom: 28px;
      right: 28px;
      width: 52px;
      height: 52px;
      background: #25d366;
      color: #fff;
      font-size: 1.5rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 166px rgba(0, 0, 0, 0.25);
      z-index: 1000;
      text-decoration: none;
    }

    @media (max-width: 991px) {
      body {
        padding-top: 0 !important;
      }

      .content-video {
        height: 300px;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar Dynamic Include -->
  <?php include 'navbar.php'; ?>

  <!-- ── CLEAN TEXT HERO ── -->
  <section class="hero-premium">
    <div class="container">
      <div class="row">
        <div class="col-lg-9" data-aos="fade-right">
          <p class="hero-eyebrow">Elite Protection Services</p>
          <h1>VIP Protocol &amp; <em>Close Protection</em></h1>
          <p>Uncompromising security structures designed dynamically for high-profile assets, executives, corporate leaders, and dignitaries across Pakistan.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── VIDEO IN CONTENT SHOWCASE ── -->
  <section class="video-content-section">
    <div class="container">
      <div class="row align-items-center g-5">

        <!-- Left Side: Video Content File -->
        <div class="col-lg-6" data-aos="fade-right">
          <div class="video-frame-wrapper">
            <!-- Video content yahan chalega loop me discrete mode ke sath -->
            <video autoplay loop muted playsinline class="content-video">
              <source src="images/vipvideo.mp4" type="video/mp4" />
              Your browser does not support the video tag.
            </video>
          </div>
        </div>

        <!-- Right Side: Content Details -->
        <div class="col-lg-6" data-aos="fade-left">
          <p class="section-label">Operational Briefing</p>
          <h2 class="section-title">Tactical Ground Execution &amp; Vigilance</h2>
          <p class="text-muted mb-4" style="line-height: 1.8;">
            UNM Security deployment strategy focuses on advanced risk analysis. Our officers are trained to act ahead of timelines, preventing threats before they materialize.
          </p>

          <div class="vip-feature-box">
            <h5><i class="bi bi-shield-lock-fill me-2 text-warning"></i> Continuous Threat Evaluation</h5>
            <p class="text-muted small mb-0">Dynamic perimeter control and route surveillance systems synchronized continuously.</p>
          </div>

          <div class="vip-feature-box">
            <h5><i class="bi bi-telephone-inbound-fill me-2 text-warning"></i> 24/7 Command Center Link</h5>
            <p class="text-muted small mb-0">Direct encrypted access loops straight into our main responsive control rooms.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ── IMAGE GALLERY / CONTENT CARDS ── -->
  <section class="vip-gallery-section">
    <div class="container">

      <div class="text-center mb-5" data-aos="fade-up">
        <p class="section-label">Deployment Assets</p>
        <h2 class="section-title" style="margin:0 auto;">Strategic Protocol Units</h2>
      </div>

      <div class="row g-4">
        <!-- Card 1: Uses banner.jpg or any fallback from image folder -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
          <div class="gallery-card">
            <div class="gallery-img-wrapper">
              <img src="images/vip2.jpg" alt="Executive Escort" class="gallery-img" onerror="this.src='images/vip2.jpg';">
            </div>
            <div class="gallery-body">
              <h5>Executive Escorts</h5>
              <p class="text-muted small mb-0">Armed security officers specialized in secure corporate travel protocol and workspace insulation.</p>
            </div>
          </div>
        </div>

        <!-- Card 2: Uses alternate image asset safely -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
          <div class="gallery-card">
            <div class="gallery-img-wrapper">
              <img src="images/vip3.jpg" alt="Tactical Logistics" class="gallery-img">
            </div>
            <div class="gallery-body">
              <h5>Tactical Convoys</h5>
              <p class="text-muted small mb-0">Armored backup transport elements optimized to navigate crowded urban settings seamlessly.</p>
            </div>
          </div>
        </div>

        <!-- Card 3: Combined asset framework -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <div class="gallery-card">
            <div class="gallery-img-wrapper">
              <img src="images/vip4.jpg" alt="Event Security Circle" class="gallery-img" style="object-position: top;">
            </div>
            <div class="gallery-body">
              <h5>Dignitary Formations</h5>
              <p class="text-muted small mb-0">Pre-vetted structural rings deployed directly to cover diplomatic entries and event sectors.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ── NEW SECTION: DIPLOMATIC PROTOCOL SHOWCASE ── -->
  <section class="diplomatic-showcase-section">
    <div class="container">
      <div class="row align-items-center g-5">

        <!-- Left Side: Content Details -->
        <div class="col-lg-5" data-aos="fade-right">
          <p class="section-label">Diplomatic Protection</p>
          <h2 class="section-title">High-Profile Presence &amp; CPO Deployment</h2>
          <p class="text-muted mb-4" style="line-height: 1.8;">
            Our elite Close Protection Officers (CPOs) teams provide an uncompromised safety zone for state-level and corporate diplomats. This unit specializes in discrete surveillance and physical ring execution to ensure seamless security across events and corridors.
          </p>
          <ul class="list-unstyled text-muted style-list mb-0">
            <li class="mb-3"><i class="bi bi-check2-all text-warning me-2"></i> Sophisticated executive attire and posture matching global standards.</li>
            <li class="mb-3"><i class="bi bi-check2-all text-warning me-2"></i> Low-profile intelligence integration within close proximity.</li>
            <li><i class="bi bi-check2-all text-warning me-2"></i> Pre-cleared secure indoor coordinates setup and execution.</li>
          </ul>
        </div>


        <!-- Right Side: AI Generated Image Link -->
        <div class="col-lg-7" data-aos="fade-left">
          <div class="diplomatic-img-wrapper">
            <!-- Nayi generated image ko yahan 'diplomatic-presence.jpg' ke naam se save kar ke call karein -->
            <img src="images/vip.jpeg" alt="UNM Diplomatic Protocol Service" class="diplomatic-img" onerror="this.src='watermarked_img_6536019314078519255.png';">
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ── PREMIUM CAPABILITIES GRID ── -->
  <section class="premium-grid-section">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <p class="section-label" style="color:var(--gold);">Security Matrix</p>
        <h2 class="section-title light">Core Protocol Framework</h2>
      </div>

      <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="0">
          <div class="premium-card">
            <div class="premium-icon-circle">
              <i class="bi bi-person-check-fill"></i>
            </div>
            <h5>Personal CPOs</h5>
            <p>Discrete, highly alert physical close protection bodyguards tasked exclusively with immediate protection rings.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
          <div class="premium-card">
            <div class="premium-icon-circle">
              <i class="bi bi-geo-alt-fill"></i>
            </div>
            <h5>Route Reconnaissance</h5>
            <p>Advanced line screening, escape mapping, and traffic bypass checkpoints configured hours prior to transit.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <div class="premium-card">
            <div class="premium-icon-circle">
              <i class="bi bi-building-lock"></i>
            </div>
            <h5>Venue Sweep Optimization</h5>
            <p>Strict parameter sweeps, entry authorization protocols, and counter-surveillance checks at target properties.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── CTA BAND ── -->
  <section class="cta-section text-center">
    <div class="container" data-aos="zoom-in">
      <p class="section-label">Confidential Deployments</p>
      <h2>Request Premium VIP Management</h2>
      <p class="mx-auto text-light opacity-75 mb-4" style="max-width:600px; font-size:0.95rem;">
        Get in touch with our operations center securely to structure specialized personal or corporate security solutions anywhere in Pakistan.
      </p>
      <a href="contact.php" class="btn-primary-gold">Connect Privately &nbsp;<i class="bi bi-lock-fill"></i></a>
    </div>
  </section>

  <!-- ── WHATSAPP FLOAT ── -->
  <a href="https://wa.me/923163770937" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <!-- Footer Dynamic Include -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 900,
      once: true,
      easing: 'ease-out-cubic'
    });
  </script>
</body>

</html>