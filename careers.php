<?php
include 'connection.php';

$sql = "SELECT * FROM jobs ORDER BY posted_on DESC";
$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Careers - UNM Security Services</title>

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
       JOB CARDS
    ────────────────────────────── */
    .careers-section {
      padding: 80px 0 60px;
      background: var(--bg);
    }

    .job-card {
      background: #fff;
      border-top: 3px solid var(--gold);
      padding: 28px 26px 32px;
      border-radius: 2px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .job-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 32px rgba(0,0,0,0.1);
    }

    .job-card .job-icon {
      font-size: 2rem;
      color: var(--gold);
      margin-bottom: 12px;
      display: block;
    }

    .job-card h5 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.3rem;
      letter-spacing: 1px;
      color: var(--navy);
      margin-bottom: 6px;
    }

    .job-card .date {
      font-size: 0.78rem;
      color: var(--smoke);
      margin-bottom: 10px;
      display: block;
    }

    .job-card .department {
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--gold);
      margin-bottom: 10px;
    }

    .job-card p {
      font-size: 0.88rem;
      color: #666;
      line-height: 1.7;
      flex: 1;
      margin-bottom: 18px;
    }

    .btn-apply {
      background: var(--gold);
      color: var(--navy);
      font-weight: 700;
      font-size: 0.7rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: none;
      padding: 10px 24px;
      border-radius: 2px;
      transition: background 0.25s, transform 0.2s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      align-self: flex-start;
    }

    .btn-apply:hover {
      background: var(--gold-lt);
      color: var(--navy);
      transform: translateY(-2px);
    }

    .btn-apply i {
      font-size: 0.7rem;
      transition: transform 0.25s;
    }

    .btn-apply:hover i {
      transform: translateX(4px);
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
    }

    @media (max-width: 767px) {
      .job-card {
        padding: 22px 18px 26px;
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
        <p class="hero-eyebrow">Join Our Team</p>
        <h1>Careers at <em>UNM Security</em></h1>
        <p>Explore job opportunities and build your career with Pakistan's trusted security provider</p>
      </div>
    </div>
  </div>
</section>

<!-- ── JOB LISTINGS ── -->
<section class="careers-section">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="section-label">Current Openings</p>
      <h2 class="section-title" style="margin:0 auto;">Join Our Team</h2>
    </div>

    <div class="row g-4">
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php 
        $delay = 0;
        while ($row = mysqli_fetch_assoc($result)): 
        ?>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
            <div class="job-card">
              <i class="bi bi-briefcase-fill job-icon"></i>
              <h5><?= htmlspecialchars($row['Title']) ?></h5>
              <span class="date"><i class="bi bi-calendar3 me-1"></i> Posted: <?= htmlspecialchars($row['Posted_on']) ?></span>
              <?php if (!empty($row['Department'])): ?>
                <span class="department"><i class="bi bi-building me-1"></i> <?= htmlspecialchars($row['Department']) ?></span>
              <?php endif; ?>
              <p><?= substr(nl2br(htmlspecialchars($row['Description'])), 0, 120) ?>...</p>
              <a href="applications.php?title=<?= urlencode($row['Title']) ?>" class="btn-apply">
                Apply Now <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        <?php 
          $delay += 100;
        endwhile; 
        ?>
      <?php else: ?>
        <div class="col-12 text-center">
          <div class="alert alert-info" style="border-left: 3px solid var(--gold);">
            <i class="bi bi-info-circle-fill me-2" style="color:var(--gold);"></i>
            No job openings available at the moment. Please check back later.
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ── CTA ── -->
<section class="cta-section">
  <div class="container text-center" data-aos="zoom-in">
    <p class="section-label" style="color:var(--gold);margin-bottom:12px;">Don't See Your Dream Job?</p>
    <h2>Stay Connected</h2>
    <p>Follow us on social media to stay updated about future job openings and career opportunities.</p>
    <a href="contact.php" class="btn-primary-gold">Contact Us &nbsp;<i class="bi bi-arrow-right"></i></a>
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