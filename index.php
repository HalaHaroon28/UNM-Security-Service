<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UNM Security Services</title>
  <link rel="icon" type="image/jpeg" href="images/logo.jpeg?v=3" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />

  <style>
    /* Design tokens (--navy, --brass, --font-*, --space-*, etc.) come from
       navbar.php, which is included once in body and applies site-wide. */

    /* ──────────────────────────────
       HERO
    ────────────────────────────── */
    .hero {
      position: relative;
      min-height: 100vh;
      background: var(--navy);
      display: flex;
      align-items: center;
      overflow: hidden;
      padding: var(--space-8) 0 var(--space-7);
    }

    .hero-video {
      position: absolute;
      top: 50%;
      left: 50%;
      min-width: 100%;
      min-height: 100%;
      width: auto;
      height: auto;
      transform: translate(-50%, -50%);
      object-fit: cover;
      z-index: 0;
    }

    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(120deg, rgba(10,14,26,0.94) 50%, rgba(10,14,26,0.68) 100%);
      z-index: 1;
    }

    .hero::after {
      content: '';
      position: absolute;
      top: 0; right: 0;
      width: 40%;
      height: 100%;
      background: linear-gradient(135deg, transparent 40%, rgba(184,144,46,0.06) 100%);
      pointer-events: none;
      z-index: 1;
    }

    .hero-inner { position: relative; z-index: 2; }

    /* HUD status strip — the signature element */
    .hero-hud {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 8px 16px;
      border: 1px solid rgba(184,144,46,0.35);
      background: rgba(255,255,255,0.03);
      border-radius: 2px;
      font-family: var(--font-mono);
      font-size: 0.7rem;
      letter-spacing: 1px;
      color: var(--mist);
      margin-bottom: var(--space-5);
    }

    .hud-dot {
      width: 7px; height: 7px;
      border-radius: 50%;
      background: var(--status);
      flex-shrink: 0;
      animation: hud-pulse 2s infinite;
    }

    @keyframes hud-pulse {
      0%   { box-shadow: 0 0 0 0 rgba(74,222,128,0.55); }
      70%  { box-shadow: 0 0 0 6px rgba(74,222,128,0); }
      100% { box-shadow: 0 0 0 0 rgba(74,222,128,0); }
    }

    .hud-sep { color: rgba(141,150,168,0.4); }

    .hero-eyebrow {
      font-size: 0.72rem;
      letter-spacing: 4px;
      text-transform: uppercase;
      color: var(--brass);
      font-weight: 600;
      margin-bottom: var(--space-3);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .hero-eyebrow::before {
      content: '';
      display: inline-block;
      width: 40px;
      height: 1px;
      background: var(--brass);
    }

    .hero h1 {
      font-family: var(--font-display);
      font-size: clamp(2.8rem, 7vw, 5.5rem);
      color: var(--ink);
      line-height: 1.05;
      letter-spacing: 2px;
      margin-bottom: var(--space-4);
    }

    .hero h1 em { color: var(--brass); font-style: normal; }

    .hero p.lede {
      font-size: 1.05rem;
      color: var(--mist);
      max-width: 500px;
      line-height: 1.8;
      margin-bottom: var(--space-6);
    }

    .btn-primary-brass {
      background: var(--brass);
      color: var(--navy);
      font-weight: 700;
      font-size: 0.82rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: none;
      padding: 14px 36px;
      border-radius: 2px;
      transition: background 0.25s, transform 0.2s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-primary-brass:hover,
    .btn-primary-brass:focus-visible {
      background: var(--brass-lt);
      color: var(--navy);
      transform: translateY(-2px);
    }

    .btn-outline-ghost {
      background: transparent;
      color: var(--ink);
      font-weight: 600;
      font-size: 0.82rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: 1px solid rgba(240,242,245,0.35);
      padding: 13px 32px;
      border-radius: 2px;
      transition: border-color 0.25s, color 0.25s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-outline-ghost:hover,
    .btn-outline-ghost:focus-visible { border-color: var(--brass); color: var(--brass); }

    /* Stat readout row */
    .hero-stats {
      margin-top: var(--space-7);
      display: flex;
      gap: var(--space-5);
      flex-wrap: wrap;
    }

    .stat-chip { text-align: left; }

    .stat-chip .num {
      font-family: var(--font-mono);
      font-weight: 500;
      font-size: 1.9rem;
      color: var(--brass);
      line-height: 1;
      display: block;
    }

    .stat-chip .lbl {
      font-family: var(--font-mono);
      font-size: 0.65rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--mist);
      margin-top: 5px;
      display: block;
    }

    .stat-divider {
      width: 1px;
      background: rgba(255,255,255,0.12);
      align-self: stretch;
    }

    /* ──────────────────────────────
       SECTION COMMONS
    ────────────────────────────── */
    .section-label {
      font-size: 0.7rem;
      letter-spacing: 4px;
      text-transform: uppercase;
      color: var(--brass);
      font-weight: 600;
      margin-bottom: var(--space-2);
    }

    .section-label.on-dark { color: var(--brass-lt); }

    .section-title {
      font-family: var(--font-display);
      font-size: clamp(2rem, 4vw, 3rem);
      letter-spacing: 1.5px;
      color: var(--navy);
      line-height: 1.1;
      margin-bottom: var(--space-3);
    }

    .section-title.light { color: var(--ink); }

    .section-sub {
      font-size: 0.95rem;
      color: var(--slate);
      max-width: 560px;
      line-height: 1.8;
    }

    .section-sub.on-dark { color: var(--mist); }

    /* ──────────────────────────────
       FEATURES
    ────────────────────────────── */
    .features-section {
      padding: var(--section-pad) 0;
      background: var(--paper);
    }

    .feature-card {
      position: relative;
      background: #fff;
      border-top: 3px solid var(--brass);
      padding: var(--space-6) var(--space-5);
      border-radius: 2px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
    }

    .feature-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 32px rgba(0,0,0,0.1);
    }

    .feature-code {
      position: absolute;
      top: var(--space-4);
      right: var(--space-4);
      font-family: var(--font-mono);
      font-size: 0.68rem;
      letter-spacing: 1px;
      color: var(--brass);
      opacity: 0.7;
    }

    .feature-icon {
      width: 52px;
      height: 52px;
      background: var(--navy);
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 2px;
      margin-bottom: var(--space-5);
    }

    .feature-icon i { font-size: 1.4rem; color: var(--brass); }

    .feature-card h5 {
      font-weight: 700;
      font-size: 1rem;
      color: var(--navy);
      margin-bottom: var(--space-2);
      letter-spacing: 0.3px;
    }

    .feature-card p {
      font-size: 0.9rem;
      color: var(--slate);
      line-height: 1.75;
      margin: 0;
    }

    /* ──────────────────────────────
       SERVICES
    ────────────────────────────── */
    .services-section {
      padding: var(--section-pad) 0;
      background: var(--navy);
      position: relative;
    }

    .services-section::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--brass), transparent);
    }

    .service-card {
      position: relative;
      background: var(--steel);
      border: 1px solid rgba(184,144,46,0.15);
      border-radius: 2px;
      padding: var(--space-6) var(--space-5);
      height: 100%;
      transition: border-color 0.3s, transform 0.3s, background 0.3s;
      overflow: hidden;
    }

    .service-card::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0;
      width: 100%;
      height: 3px;
      background: var(--brass);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.3s ease;
    }

    .service-card:hover {
      border-color: rgba(184,144,46,0.45);
      transform: translateY(-5px);
      background: var(--steel-2);
    }

    .service-card:hover::after { transform: scaleX(1); }

    .service-code {
      position: absolute;
      top: var(--space-4);
      right: var(--space-4);
      font-family: var(--font-mono);
      font-size: 0.68rem;
      letter-spacing: 1px;
      color: var(--brass);
      opacity: 0.75;
    }

    .service-icon {
      font-size: 2rem;
      color: var(--brass);
      margin-bottom: var(--space-4);
      display: block;
    }

    .service-card h5 {
      font-family: var(--font-display);
      font-size: 1.3rem;
      letter-spacing: 1px;
      color: var(--ink);
      margin-bottom: var(--space-3);
    }

    .service-card p {
      font-size: 0.88rem;
      color: var(--mist);
      line-height: 1.8;
      margin: 0;
    }

    /* ──────────────────────────────
       TESTIMONIALS
    ────────────────────────────── */
    .testimonials-section {
      padding: var(--section-pad) 0;
      background: #fff;
    }

    .testimonial-card {
      border-left: 3px solid var(--brass);
      background: var(--paper);
      padding: var(--space-5) var(--space-4);
      border-radius: 2px;
      height: 100%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .testimonial-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 28px rgba(0,0,0,0.08);
    }

    .testimonial-card p {
      font-size: 0.92rem;
      color: #444;
      line-height: 1.8;
      margin-bottom: var(--space-4);
      font-style: italic;
    }

    .testimonial-card .author {
      font-family: var(--font-mono);
      font-weight: 500;
      font-size: 0.74rem;
      color: var(--navy);
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    .testimonial-card .author .role { color: var(--slate); font-weight: 400; }

    .quote-mark {
      font-family: Georgia, serif;
      font-size: 3.5rem;
      color: var(--brass);
      line-height: 1;
      margin-bottom: 6px;
      display: block;
      opacity: 0.7;
    }

    /* ──────────────────────────────
       CTA BAND
    ────────────────────────────── */
    .cta-section {
      padding: var(--space-8) 0;
      background: var(--steel);
      border-top: 3px solid var(--brass);
      border-bottom: 3px solid var(--brass);
    }

    .cta-section h2 {
      font-family: var(--font-display);
      font-size: clamp(2.2rem, 4vw, 3.4rem);
      color: var(--ink);
      letter-spacing: 2px;
      margin-bottom: var(--space-2);
    }

    .cta-section p {
      color: var(--mist);
      font-size: 0.95rem;
      line-height: 1.75;
      max-width: 500px;
      margin: 0 auto var(--space-5);
    }

    /* ──────────────────────────────
       WHATSAPP
    ────────────────────────────── */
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
      box-shadow: 0 4px 16px rgba(0,0,0,0.25);
      text-decoration: none;
      z-index: 1000;
      transition: transform 0.3s, background 0.3s;
    }

    .whatsapp-float:hover,
    .whatsapp-float:focus-visible {
      transform: scale(1.1);
      background: #1ebea5;
      color: #fff;
    }

    /* ──────────────────────────────
       RESPONSIVE
    ────────────────────────────── */
    @media (max-width: 767px) {
      .hero { min-height: auto; padding: var(--space-7) 0 var(--space-6); }
      .hero-stats { gap: var(--space-4); }
      .stat-divider { display: none; }
    }
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- ── HERO ── -->
<section class="hero">
  <video class="hero-video" autoplay muted loop playsinline poster="images/banner.jpg">
    <source src="images/video.mp4" type="video/mp4">
  </video>
  <div class="hero-overlay"></div>

  <div class="container hero-inner">
    <div class="row">
      <div class="col-lg-7" data-aos="fade-right">

        <div class="hero-hud">
          <span class="hud-dot" aria-hidden="true"></span>
          <span>ARMED</span>
          <span class="hud-sep">/</span>
          <span id="hudClock">00:00:00</span>
          <span class="hud-sep d-none d-sm-inline">/</span>
          <span class="d-none d-sm-inline">ALL SECTORS CLEAR</span>
        </div>

        <p class="hero-eyebrow">Trusted Security Partner</p>
        <h1>Guard What<br><em>Matters Most</em></h1>
        <p class="lede">UNM Security Services delivers certified, round-the-clock protection for businesses, residences, and events across Pakistan.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="contact.php" class="btn-primary-brass">Get a Free Quote</a>
          <a href="services.php" class="btn-outline-ghost">Our Services</a>
        </div>

        <div class="hero-stats" data-aos="fade-up" data-aos-delay="200">
          <div class="stat-chip">
            <span class="num">12+</span>
            <span class="lbl">Years Active</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-chip">
            <span class="num">500+</span>
            <span class="lbl">Clients Served</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-chip">
            <span class="num">24/7</span>
            <span class="lbl">Coverage</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-chip">
            <span class="num">&lt;8min</span>
            <span class="lbl">Response Time</span>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ── FEATURES ── -->
<section class="features-section" id="features">
  <div class="container">
    <div class="row mb-5" data-aos="fade-up">
      <div class="col-lg-6">
        <p class="section-label">Why Choose UNM</p>
        <h2 class="section-title">Built for Reliability,<br>Designed for Trust</h2>
      </div>
      <div class="col-lg-6 d-flex align-items-end">
        <p class="section-sub">Our clients return because we treat every assignment — small or large — with the same operational discipline and accountability.</p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
        <div class="feature-card">
          <span class="feature-code">SVL</span>
          <div class="feature-icon"><i class="bi bi-shield-lock-fill"></i></div>
          <h5>Advanced Surveillance</h5>
          <p>High-definition monitoring systems with real-time alerts and 24/7 remote oversight keep your assets protected at all hours.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-card">
          <span class="feature-code">CRT</span>
          <div class="feature-icon"><i class="bi bi-award-fill"></i></div>
          <h5>Certified Professionals</h5>
          <p>Every guard undergoes rigorous background verification, physical training, and scenario-based drills before deployment.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-card">
          <span class="feature-code">TLR</span>
          <div class="feature-icon"><i class="bi bi-sliders"></i></div>
          <h5>Tailored Security Plans</h5>
          <p>No two clients have the same risks. We design bespoke security packages that scale with your needs and budget.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ── SERVICES ── -->
<section class="services-section" id="services">
  <div class="container">
    <div class="row mb-5" data-aos="fade-up">
      <div class="col-lg-6">
        <p class="section-label on-dark">What We Do</p>
        <h2 class="section-title light">Our Security Services</h2>
      </div>
      <div class="col-lg-6 d-flex align-items-end">
        <p class="section-sub on-dark">From executive protection to site security, our service portfolio is built around eliminating risk before it becomes a problem.</p>
      </div>
    </div>
    <div class="row g-4">
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="0">
        <div class="service-card">
          <span class="service-code">EVT-01</span>
          <i class="bi bi-calendar-event-fill service-icon"></i>
          <h5>Event Security</h5>
          <p>Crowd management, access control, and VIP escort services for corporate events, weddings, and large gatherings.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="service-card">
          <span class="service-code">CON-02</span>
          <i class="bi bi-building-fill service-icon"></i>
          <h5>Construction Site Security</h5>
          <p>Round-the-clock perimeter patrols that prevent unauthorized access, equipment theft, and vandalism.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="service-card">
          <span class="service-code">PPD-03</span>
          <i class="bi bi-person-badge-fill service-icon"></i>
          <h5>Personal Protection</h5>
          <p>Dedicated bodyguards for executives, public figures, and individuals who require discreet, close-protection detail.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="service-card">
          <span class="service-code">RES-04</span>
          <i class="bi bi-house-lock-fill service-icon"></i>
          <h5>Residential Security</h5>
          <p>Gate management and patrol programs for housing societies, apartments, and private residences.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
        <div class="service-card">
          <span class="service-code">CCT-05</span>
          <i class="bi bi-camera-video-fill service-icon"></i>
          <h5>CCTV & Monitoring</h5>
          <p>Professional CCTV installation with live remote monitoring and incident recording.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="zoom-in" data-aos-delay="500">
        <div class="service-card">
          <span class="service-code">NPT-06</span>
          <i class="bi bi-moon-stars-fill service-icon"></i>
          <h5>Night Patrol</h5>
          <p>Scheduled night patrols that deter crime and provide rapid response if incidents arise after hours.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ── TESTIMONIALS ── -->
<section class="testimonials-section" id="testimonials">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="section-label">Client Feedback</p>
      <h2 class="section-title" style="margin:0 auto">What Our Clients Say</h2>
    </div>
    <div class="row g-4">
      <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
        <div class="testimonial-card">
          <span class="quote-mark">"</span>
          <p>UNM guards at our corporate office were outstanding — professional, alert, and respectful at all times.</p>
          <div class="author">Ahmed R. <span class="role">// Corporate Client</span></div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="testimonial-card">
          <span class="quote-mark">"</span>
          <p>Our wedding felt completely safe. The UNM team was polite, well-coordinated and completely invisible when they needed to be.</p>
          <div class="author">Sana T. <span class="role">// Private Event</span></div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="testimonial-card">
          <span class="quote-mark">"</span>
          <p>Theft incidents at our warehouse dropped to zero after UNM's night patrol package was deployed. Remarkable results.</p>
          <div class="author">Bilal K. <span class="role">// Warehouse Owner</span></div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="testimonial-card">
          <span class="quote-mark">"</span>
          <p>Quick response team, clear incident reporting, and total professionalism. Highly recommended for residential communities.</p>
          <div class="author">Maria A. <span class="role">// Housing Society</span></div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ── CTA ── -->
<section class="cta-section" id="contact">
  <div class="container text-center" data-aos="zoom-in">
    <p class="section-label" style="margin-bottom:12px;">Ready to Get Protected?</p>
    <h2>Your Security Is Our Mission</h2>
    <p>Speak with our team today and receive a no-obligation security assessment tailored to your property or event.</p>
    <a href="contact.php" class="btn-primary-brass">Contact Us Now &nbsp;<i class="bi bi-arrow-right"></i></a>
  </div>
</section>


<!-- WhatsApp -->
<a href="https://wa.me/923163770937" target="_blank" class="whatsapp-float" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>


<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, once: true, easing: 'ease-out-cubic' });

  // HUD clock in the hero
  (function () {
    const el = document.getElementById('hudClock');
    if (!el) return;
    const pad = n => String(n).padStart(2, '0');
    function tick() {
      const now = new Date();
      el.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
    }
    tick();
    setInterval(tick, 1000);
  })();
</script>
</body>
</html>