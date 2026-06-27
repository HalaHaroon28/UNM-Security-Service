  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About Us – UNM Security Services</title>
    <link rel="icon" type="image/jpeg" href="images/logo.jpeg?v=3" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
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
        --navbar-height: 72px;
      }

      *, *::before, *::after { box-sizing: border-box; }

      body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg);
        color: #222;
        margin: 0;
        padding-top: var(--navbar-height);
      }

      /* ──────────────────────────────
        HEADER/NAVBAR STATIC FALLBACK
      ────────────────────────────── */
      .static-navbar {
        background: var(--navy);
        height: var(--navbar-height);
        position: fixed;
        top: 0; left: 0; right: 0;
        z-index: 1050;
        border-bottom: 2px solid var(--gold);
        display: flex;
        align-items: center;
      }

      /* ──────────────────────────────
        HERO
      ────────────────────────────── */
      .hero {
        position: relative;
        min-height: 50vh;
        background: linear-gradient(120deg, rgba(10,14,26,0.93) 55%, rgba(10,14,26,0.6) 100%),
                    url('images/banner.jpg') center/cover no-repeat;
        display: flex;
        align-items: center;
        overflow: hidden;
        margin-top: 0;
      }

      .hero::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 40%;
        height: 100%;
        background: linear-gradient(135deg, transparent 40%, rgba(201,168,76,0.06) 100%);
        pointer-events: none;
      }

      .hero-eyebrow {
        font-size: 0.72rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 600;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .hero-eyebrow::before {
        content: '';
        display: inline-block;
        width: 40px;
        height: 1px;
        background: var(--gold);
      }

      .hero h1 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(3rem, 5vw, 4.5rem);
        color: var(--white);
        line-height: 1.05;
        letter-spacing: 2px;
        margin-bottom: 12px;
      }

      .hero h1 em {
        color: var(--gold);
        font-style: normal;
      }

      .hero p {
        font-size: 1.05rem;
        color: var(--smoke);
        max-width: 500px;
        line-height: 1.8;
        margin-bottom: 0;
      }

      /* ──────────────────────────────
        SECTION COMMONS
      ────────────────────────────── */
      .section-label {
        font-size: 0.7rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 600;
        margin-bottom: 10px;
      }

      .section-title {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(2rem, 3vw, 2.8rem);
        letter-spacing: 1.5px;
        color: var(--navy);
        line-height: 1.1;
        margin-bottom: 14px;
      }

      .section-title.light { color: var(--white); }

      /* ──────────────────────────────
        ABOUT STORY
      ────────────────────────────── */
      .about-section {
        padding: 80px 0;
        background: var(--bg);
      }

      .about-image {
        width: 100%;
        border-radius: 2px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      }

      .about-text {
        font-size: 0.95rem;
        line-height: 1.9;
        color: #444;
      }

      /* ──────────────────────────────
        MISSION & VISION
      ────────────────────────────── */
      .mission-section {
        padding: 80px 0;
        background: #fff;
      }

      .mission-card {
        background: var(--bg);
        border-left: 3px solid var(--gold);
        padding: 30px 28px;
        border-radius: 2px;
        height: 100%;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }

      .mission-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.08);
      }

      .mission-card h4 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.6rem;
        color: var(--gold);
        letter-spacing: 1px;
        margin-bottom: 12px;
      }

      .mission-card p {
        font-size: 0.92rem;
        color: #555;
        line-height: 1.8;
        margin: 0;
      }

      /* ──────────────────────────────
        WHY CHOOSE US
      ────────────────────────────── */
      .why-section {
        padding: 80px 0;
        background: var(--navy);
        position: relative;
      }

      .why-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--gold), transparent);
      }

      .why-card {
        background: var(--steel);
        border: 1px solid rgba(201,168,76,0.15);
        border-radius: 2px;
        padding: 36px 28px;
        height: 100%;
        text-align: center;
        transition: border-color 0.3s, transform 0.3s, background 0.3s;
      }

      .why-card:hover {
        border-color: rgba(201,168,76,0.45);
        transform: translateY(-5px);
        background: var(--steel2);
      }

      .why-icon {
        font-size: 2.8rem;
        color: var(--gold);
        margin-bottom: 18px;
        display: block;
      }

      .why-card h5 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: 1.3rem;
        letter-spacing: 1px;
        color: var(--white);
        margin-bottom: 12px;
      }

      .why-card p {
        font-size: 0.88rem;
        color: var(--smoke);
        line-height: 1.8;
        margin: 0;
      }

      /* ──────────────────────────────
        SKILLS / PROGRESS BARS
      ────────────────────────────── */
      .skills-section {
        padding: 80px 0;
        background: #fff;
      }

      .skill-item {
        margin-bottom: 24px;
      }

      .skill-item .skill-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 6px;
        display: flex;
        justify-content: space-between;
      }

      .progress {
        height: 8px;
        background: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
      }

      .progress-bar {
        height: 100%;
        background: var(--gold);
        border-radius: 4px;
        width: 0;
        transition: width 1.2s ease-in-out;
      }

      /* ──────────────────────────────
        CTA BAND
      ────────────────────────────── */
      .cta-section {
        padding: 70px 0;
        background: var(--steel);
        border-top: 3px solid var(--gold);
        border-bottom: 3px solid var(--gold);
      }

      .cta-section h2 {
        font-family: 'Bebas Neue', sans-serif;
        font-size: clamp(2rem, 3.5vw, 3rem);
        color: var(--white);
        letter-spacing: 2px;
        margin-bottom: 10px;
      }

      .cta-section p {
        color: var(--smoke);
        font-size: 0.95rem;
        line-height: 1.75;
        max-width: 500px;
        margin: 0 auto 32px;
      }

      .btn-primary-gold {
        background: var(--gold);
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

      .btn-primary-gold:hover {
        background: var(--gold-lt);
        color: var(--navy);
        transform: translateY(-2px);
      }

      /* ──────────────────────────────
        STATIC FOOTER
      ────────────────────────────── */
      .static-footer {
        background-color: var(--navy);
        border-top: 3px solid var(--gold);
        color: var(--smoke);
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

      .whatsapp-float:hover {
        transform: scale(1.1);
        background: #1ebea5;
        color: #fff;
      }

      @media (max-width: 991px) {
        body { padding-top: 0 !important; }
        .hero { min-height: 50vh !important; margin-top: 0 !important; }
      }

      @media (max-width: 767px) {
        .about-section .row { flex-direction: column-reverse; }
        .about-image { margin-bottom: 20px; }
        .hero { min-height: 40vh !important; }
        .hero h1 { font-size: clamp(2rem, 8vw, 2.8rem); }
      }
    </style>
  </head>
  <body>

  <?php include 'navbar.php'; ?>

  <!-- ── HERO ── -->
  <section class="hero">
    <div class="container" style="position:relative;z-index:2;">
      <div class="row">
        <div class="col-lg-8" data-aos="fade-right">
          <p class="hero-eyebrow">Who We Are</p>
          <h1>About <em>UNM Security</em></h1>
          <p>We've built our reputation on trust, vigilance, and professional integrity</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── OUR STORY ── -->
  <section class="about-section" id="about">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6" data-aos="fade-right">
          <p class="section-label">Our Story</p>
          <h2 class="section-title">Built on Trust,<br>Driven by Excellence</h2>
          
          <div class="about-text">
            Since 2015, UNM Security Services has been a trusted leader in Karachi, delivering elite protection with a core team of former military and law enforcement professionals. We provide full-spectrum security solutions—combining human expertise, 24/7 surveillance, and modern technology for residential, corporate, and event sectors. Guided by excellence, your safety remains our absolute promise.
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <!-- Static Image Asset Link -->
          <img src="admin/uploads/about2.jpg" alt="UNM Security Team" class="about-image">
        </div>
      </div>
    </div>
  </section>

  <!-- ── MISSION & VISION ── -->
  <section class="mission-section">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <p class="section-label">Our Purpose</p>
        <h2 class="section-title" style="margin:0 auto;">Mission &amp; Vision</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="0">
          <div class="mission-card">
            <h4>Our Mission</h4>
            <p>To deliver reliable, advanced, and ethical security solutions that protect lives and property across residential, commercial, and public sectors. We are committed to professionalism, vigilance, and responsiveness 24/7.</p>
          </div>
        </div>
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="mission-card">
            <h4>Our Vision</h4>
            <p>To become Pakistan's most trusted name in private security—known for cutting-edge technology, elite personnel, and an unwavering commitment to peace of mind. We aim to lead through innovation and community trust.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── WHY CHOOSE US ── -->
  <section class="why-section">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <p class="section-label" style="color:var(--gold);">Why Choose UNM</p>
        <h2 class="section-title light">Built for Reliability,<br>Designed for Trust</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="0">
          <div class="why-card">
            <i class="bi bi-shield-lock-fill why-icon"></i>
            <h5>Trusted Professionals</h5>
            <p>Trained and vetted personnel from military and law enforcement backgrounds, delivering unmatched reliability and discipline.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
          <div class="why-card">
            <i class="bi bi-alarm-fill why-icon"></i>
            <h5>Rapid Response</h5>
            <p>Our mobile patrol and 24/7 monitoring teams ensure immediate action during emergencies or security breaches.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <div class="why-card">
            <i class="bi bi-cpu-fill why-icon"></i>
            <h5>Technology-Driven</h5>
            <p>We integrate advanced surveillance, biometric access, and real-time reporting systems to offer top-tier modern security.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── SKILLS ── -->
  <section class="skills-section" id="skills">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <p class="section-label">Our Expertise</p>
        <h2 class="section-title" style="margin:0 auto;">Our Skills &amp; Capabilities</h2>
      </div>
      <div class="row">
        <div class="col-md-6" data-aos="fade-right">
          <div class="skill-item">
            <div class="skill-label">
              <span>Surveillance &amp; Monitoring</span>
              <span>100%</span>
            </div>
            <div class="progress">
              <div class="progress-bar" role="progressbar" data-width="100%"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-label">
              <span>Patrolling &amp; Quick Response</span>
              <span>100%</span>
            </div>
            <div class="progress">
              <div class="progress-bar" role="progressbar" data-width="100%"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-label">
              <span>Entry Control &amp; Access Management</span>
              <span>100%</span>
            </div>
            <div class="progress">
              <div class="progress-bar" role="progressbar" data-width="100%"></div>
            </div>
          </div>
        </div>
        <div class="col-md-6" data-aos="fade-left">
          <div class="skill-item">
            <div class="skill-label">
              <span>Client Satisfaction</span>
              <span>100%</span>
            </div>
            <div class="progress">
              <div class="progress-bar" role="progressbar" data-width="100%"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-label">
              <span>Technology Integration</span>
              <span>100%</span>
            </div>
            <div class="progress">
              <div class="progress-bar" role="progressbar" data-width="100%"></div>
            </div>
          </div>
          <div class="skill-item">
            <div class="skill-label">
              <span>Emergency Preparedness</span>
              <span>100%</span>
            </div>
            <div class="progress">
              <div class="progress-bar" role="progressbar" data-width="100%"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── CTA ── -->
  <section class="cta-section">
    <div class="container text-center" data-aos="zoom-in">
      <p class="section-label" style="color:var(--gold);margin-bottom:12px;">Ready to Get Protected?</p>
      <h2>Your Security Is Our Mission</h2>
      <p>Speak with our team today and receive a no-obligation security assessment tailored to your property or event.</p>
      <a href="contact.html" class="btn-primary-gold">Contact Us Now &nbsp;<i class="bi bi-arrow-right"></i></a>
    </div>
  </section>

  <!-- ── WHATSAPP ── -->
  <a href="https://wa.me/923163770937" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 900, once: true, easing: 'ease-out-cubic' });

    // Animate Skill Progress Bars
    document.addEventListener('DOMContentLoaded', () => {
      const bars = document.querySelectorAll('.progress-bar');
      bars.forEach(bar => {
        const width = bar.getAttribute('data-width');
        bar.style.width = '0';
        bar.setAttribute('data-target-width', width);
      });

      const barObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const bar = entry.target;
            bar.style.width = bar.getAttribute('data-target-width');
            barObserver.unobserve(bar);
          }
        });
      }, { threshold: 0.5 });

      bars.forEach(bar => barObserver.observe(bar));
    });
  </script>
  </body>
  </html>