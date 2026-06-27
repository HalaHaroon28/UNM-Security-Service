<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - UNM Security Services</title>

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="images/logo.jpeg" />
  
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

    /* ──────────────────────────────
       CONTACT SECTION
    ────────────────────────────── */
    .contact-section {
      padding: 80px 0 60px;
      background: var(--bg);
    }

    .contact-card {
      background: #fff;
      border-top: 3px solid var(--gold);
      padding: 40px 35px 45px;
      border-radius: 2px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
      height: 100%;
    }

    .form-control {
      background: var(--bg);
      border: 1px solid #ddd;
      border-radius: 2px;
      padding: 12px 16px;
      font-size: 0.9rem;
      transition: border-color 0.25s, box-shadow 0.25s;
    }

    .form-control:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(201,168,76,0.15);
    }

    .form-label {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--navy);
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    .btn-submit {
      background: var(--gold);
      color: var(--navy);
      font-weight: 700;
      font-size: 0.82rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: none;
      padding: 14px 40px;
      border-radius: 2px;
      transition: background 0.25s, transform 0.2s;
    }

    .btn-submit:hover {
      background: var(--gold-lt);
      color: var(--navy);
      transform: translateY(-2px);
    }

    /* ──────────────────────────────
       INFO SIDEBAR
    ────────────────────────────── */
    .info-sidebar {
      background: var(--navy);
      border-top: 3px solid var(--gold);
      padding: 40px 30px 45px;
      border-radius: 2px;
      height: 100%;
      color: var(--white);
    }

    .info-sidebar .info-item {
      margin-bottom: 28px;
    }

    .info-sidebar .info-item:last-child {
      margin-bottom: 0;
    }

    .info-sidebar .info-icon {
      font-size: 1.5rem;
      color: var(--gold);
      display: block;
      margin-bottom: 8px;
    }

    .info-sidebar h5 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.2rem;
      letter-spacing: 1px;
      color: var(--white);
      margin-bottom: 4px;
    }

    .info-sidebar p {
      color: var(--smoke);
      font-size: 0.9rem;
      line-height: 1.6;
      margin: 0;
    }

    .info-sidebar .social-links {
      display: flex;
      gap: 16px;
      margin-top: 20px;
    }

    .info-sidebar .social-links a {
      color: var(--smoke);
      font-size: 1.3rem;
      transition: color 0.25s, transform 0.2s;
    }

    .info-sidebar .social-links a:hover {
      color: var(--gold);
      transform: translateY(-2px);
    }

    .map-container {
      margin-top: 24px;
      border-radius: 2px;
      overflow: hidden;
    }

    .map-container iframe {
      width: 100%;
      height: 200px;
      border: 0;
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

    /* ──────────────────────────────
       RESPONSIVE
    ────────────────────────────── */
    @media (max-width: 991px) {
      :root {
        --navbar-height: 0px;
      }
      body {
        padding-top: 0 !important;
      }
      .hero {
        min-height: 40vh;
      }
      .contact-card {
        margin-bottom: 24px;
      }
    }

    @media (max-width: 767px) {
      .contact-card {
        padding: 25px 20px 30px;
      }
      .info-sidebar {
        padding: 25px 20px 30px;
      }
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
        <p class="hero-eyebrow">Get In Touch</p>
        <h1>Contact <em>UNM Security</em></h1>
        <p>We're here to answer your questions and assist you with all your security needs</p>
      </div>
    </div>
  </div>
</section>

<!-- ── CONTACT SECTION ── -->
<section class="contact-section" id="contact">
  <div class="container">
    <div class="row g-4">
      <!-- Contact Form -->
      <div class="col-lg-7" data-aos="fade-right">
        <div class="contact-card">
          <p class="section-label">Send a Message</p>
          <h2 class="section-title">Get in Touch</h2>
          <form action="savecontact.php" method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="firstname" class="form-label">First Name</label>
                <input type="text" class="form-control" id="firstname" name="firstname" placeholder="First Name" required>
              </div>
              <div class="col-md-6">
                <label for="lastname" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Last Name" required>
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Your Email Address" required>
              </div>
              <div class="col-md-6">
                <label for="phone" class="form-label">Contact Number</label>
                <input type="text" class="form-control" id="phone" name="phone" placeholder="Your Contact No" required>
              </div>
              <div class="col-12">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="6" placeholder="Write your message here..." required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-submit">
                  <i class="bi bi-send-fill me-2"></i> Send Message
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Info Sidebar -->
      <div class="col-lg-5" data-aos="fade-left">
        <div class="info-sidebar">
          <div class="info-item">
            <i class="bi bi-geo-alt-fill info-icon"></i>
            <h5>Our Address</h5>
            <p>CC-27 2nd Floor Commercial Area, Near Iqra University Karachi, Pakistan</p>
          </div>

          <div class="info-item">
            <i class="bi bi-envelope-fill info-icon"></i>
            <h5>Email Us</h5>
            <p>info@unmsecurity.com</p>
          </div>

          <div class="info-item">
            <i class="bi bi-telephone-fill info-icon"></i>
            <h5>Call Us</h5>
            <p>+92 316 3770937</p>
          </div>

          <div class="info-item">
            <i class="bi bi-clock-fill info-icon"></i>
            <h5>Working Hours</h5>
            <p>24/7 - Always Available</p>
          </div>

          <div class="social-links">
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
            <a href="#"><i class="bi bi-youtube"></i></a>
          </div>

          <div class="map-container">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.406443759886!2d67.07483851500028!3d24.86073495004722!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33ecabe578b71%3A0x9e933b34d51cfd57!2sAptech%20Learning%20Shahrah-e-Faisal%20Center!5e0!3m2!1sen!2s!4v1655302991372!5m2!1sen!2s"
              allowfullscreen="" loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>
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
</script>
</body>
</html>