<?php include 'connection.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Our Services - UNM Security Services</title>

  <!-- Bootstrap, AOS, Icons, Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="images/logo.jpeg" />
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
      padding-top: 100px;
      /* navbar + topbar height */
    }

    /* ──────────────────────────────
       HERO
    ────────────────────────────── */
    .hero {
      position: relative;
      min-height: 60vh;
      background: linear-gradient(120deg, rgba(10, 14, 26, 0.95) 55%, rgba(10, 14, 26, 0.7) 100%),
        url('images/banner.jpg') center/cover no-repeat;
      display: flex;
      align-items: center;
      overflow: hidden;
    }

    /* diagonal gold stripe */
    .hero::after {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 40%;
      height: 100%;
      background: linear-gradient(135deg, transparent 40%, rgba(201, 168, 76, 0.06) 100%);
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
      font-size: clamp(3rem, 6vw, 5rem);
      color: var(--white);
      line-height: 1.05;
      letter-spacing: 2px;
      margin-bottom: 16px;
    }

    .hero h1 em {
      color: var(--gold);
      font-style: normal;
    }

    .hero p {
      font-size: 1.05rem;
      color: var(--smoke);
      max-width: 520px;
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
      font-size: clamp(2rem, 4vw, 3rem);
      letter-spacing: 1.5px;
      color: var(--navy);
      line-height: 1.1;
      margin-bottom: 14px;
    }

    .section-title.light {
      color: var(--white);
    }

    .section-sub {
      font-size: 0.95rem;
      color: #666;
      max-width: 560px;
      line-height: 1.8;
    }

    /* ──────────────────────────────
       SERVICES GRID
    ────────────────────────────── */
    .services-section {
      padding: 90px 0 80px;
      background: var(--bg);
    }

    .service-card {
      background: #fff;
      border-top: 3px solid var(--gold);
      padding: 0;
      border-radius: 2px;
      box-shadow: 0 2px 16px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .service-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
    }

    .service-card .card-img-top {
      height: 200px;
      object-fit: cover;
      width: 100%;
      border-radius: 0;
    }

    .service-card .card-body {
      padding: 28px 26px 30px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .service-card .service-icon {
      font-size: 1.8rem;
      color: var(--gold);
      margin-bottom: 12px;
      display: block;
    }

    .service-card h5 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.3rem;
      letter-spacing: 1px;
      color: var(--navy);
      margin-bottom: 10px;
    }

    .service-card p {
      font-size: 0.88rem;
      color: #666;
      line-height: 1.8;
      flex: 1;
      margin: 0 0 18px 0;
    }

    .service-card-link {
      text-decoration: none;
      color: inherit;
      display: block;
      height: 100%;
    }

    /* ──────────────────────────────
       CTA BAND
    ────────────────────────────── */
    .cta-section {
      padding: 80px 0;
      background: var(--steel);
      border-top: 3px solid var(--gold);
      border-bottom: 3px solid var(--gold);
    }

    .cta-section h2 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(2.2rem, 4vw, 3.4rem);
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
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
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
    @media (max-width: 767px) {
      .hero {
        min-height: 50vh;
      }

      .hero p {
        max-width: 100%;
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
          <p class="hero-eyebrow">What We Do</p>
          <h1>Our Security <em>Services</em></h1>
          <p>From executive protection to site security, our service portfolio is built around eliminating risk before it becomes a problem. Each solution is tailored to your unique needs.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── SERVICES GRID ── -->
  <section class="services-section" id="services">
    <div class="container">
      <div class="row mb-5" data-aos="fade-up">
        <div class="col-lg-6">
          <p class="section-label">Comprehensive Protection</p>
          <h2 class="section-title">Built for Reliability,<br>Designed for Trust</h2>
        </div>
        <div class="col-lg-6 d-flex align-items-end">
          <p class="section-sub">Our highly trained professionals ensure your safety around the clock, with custom security solutions tailored to your needs and budget.</p>
        </div>
      </div>

      <div class="row g-4">
        <?php
        $sql = "SELECT * FROM services ORDER BY Id ASC";
        $result = mysqli_query($con, $sql);
        $delay = 0;

        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $id   = (int)$row['Id'];
            $title = htmlspecialchars($row['Title']);
            $desc  = htmlspecialchars($row['Description']);
            $image = htmlspecialchars($row['Image']);
            $imgPath = "admin/uploads/" . $image;

            // Icon mapping based on title (fallback to shield)
            $iconMap = [
              'Event Security'        => 'bi-calendar-event-fill',
              'Construction Site'     => 'bi-building-fill',
              'Personal Protection'   => 'bi-person-badge-fill',
              'Residential Security'  => 'bi-house-lock-fill',
              'CCTV & Monitoring'     => 'bi-camera-video-fill',
              'Night Patrol'          => 'bi-moon-stars-fill',
              'Corporate Security'    => 'bi-briefcase-fill',
              'Armed Guards'          => 'bi-shield-fill',
            ];
            $icon = $iconMap[$title] ?? 'bi-shield-lock-fill';
        ?>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
              <a href="description.php?id=<?= $id ?>" class="service-card-link">
                <div class="service-card">
                  <?php if (!empty($image) && file_exists($imgPath)): ?>
                    <img src="<?= $imgPath ?>" class="card-img-top" alt="<?= $title ?>">
                  <?php else: ?>
                    <div style="height:200px;background:var(--steel);display:flex;align-items:center;justify-content:center;">
                      <i class="bi <?= $icon ?>" style="font-size:4rem;color:var(--gold);opacity:0.3;"></i>
                    </div>
                  <?php endif; ?>
                  <div class="card-body">
                    <i class="bi <?= $icon ?> service-icon"></i>
                    <h5><?= $title ?></h5>
                    <p><?= substr($desc, 0, 140) ?>...</p>
                  </div>
                </div>
              </a>
            </div>
        <?php
            $delay += 100;
          }
        } else {
          echo '<p class="text-center">No services available at the moment.</p>';
        }
        ?>
      </div>
    </div>
  </section>

  <!-- ── CTA ── -->
  <section class="cta-section" id="contact">
    <div class="container text-center" data-aos="zoom-in">
      <p class="section-label" style="color:var(--gold);margin-bottom:12px;">Ready to Get Protected?</p>
      <h2>Your Security Is Our Mission</h2>
      <p>Speak with our team today and receive a no-obligation security assessment tailored to your property or event.</p>
      <a href="contact.php" class="btn-primary-gold">Contact Us Now &nbsp;<i class="bi bi-arrow-right"></i></a>
    </div>
  </section>

  <!-- ── WHATSAPP ── -->
  <a href="https://wa.me/923163770937" target="_blank" class="whatsapp-float" title="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>

  <?php include 'footer.php'; ?>

  <!-- ── SCRIPTS ── -->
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