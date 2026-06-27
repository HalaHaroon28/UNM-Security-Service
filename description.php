<?php include 'connection.php'; ?>

<?php
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM services WHERE Id = $id";
    $result = mysqli_query($con, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        $title = htmlspecialchars($row['Title']);
        $desc = nl2br(htmlspecialchars($row['Description']));
        $image = htmlspecialchars($row['Image']);
        $imgPath = "admin/uploads/" . $image;
    } else {
        die("Service not found.");
    }

    $relatedSql = "SELECT * FROM services WHERE Id != $id ORDER BY RAND() LIMIT 3";
    $relatedResult = mysqli_query($con, $relatedSql);
} else {
    die("Invalid request.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= $title ?> - UNM Security Services</title>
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

    /* diagonal gold stripe */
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
       SERVICE DETAIL
    ────────────────────────────── */
    .service-detail-section {
      padding: 60px 0 40px;
      background: var(--bg);
    }

    .service-card-detail {
      background: #fff;
      border-top: 3px solid var(--gold);
      padding: 40px 40px 50px;
      border-radius: 2px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    }

    .service-image-detail {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      border-radius: 2px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .service-icon-big {
      font-size: 2.5rem;
      color: var(--gold);
      display: block;
      margin-bottom: 12px;
    }

    .service-description {
      font-size: 1rem;
      line-height: 1.9;
      color: #444;
    }

    .service-description p {
      margin-bottom: 16px;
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

    .btn-outline-gold {
      background: transparent;
      color: var(--navy);
      font-weight: 600;
      font-size: 0.82rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: 1px solid var(--gold);
      padding: 13px 32px;
      border-radius: 2px;
      transition: border-color 0.25s, background 0.25s, color 0.25s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-outline-gold:hover {
      background: var(--gold);
      color: var(--navy);
      border-color: var(--gold);
    }

    /* ──────────────────────────────
       RELATED SERVICES
    ────────────────────────────── */
    .related-section {
      padding: 60px 0 80px;
      background: var(--bg);
    }

    .related-card-link {
      text-decoration: none;
      color: inherit;
      display: block;
      height: 100%;
    }

    .related-card {
      background: #fff;
      border-top: 3px solid var(--gold);
      padding: 0;
      border-radius: 2px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .related-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 32px rgba(0,0,0,0.1);
    }

    .related-card img {
      height: 200px;
      object-fit: cover;
      width: 100%;
      border-radius: 0;
    }

    .related-card .card-body {
      padding: 24px 26px 28px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .related-card .card-body h5 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.2rem;
      letter-spacing: 1px;
      color: var(--navy);
      margin-bottom: 8px;
    }

    .related-card .card-body p {
      font-size: 0.88rem;
      color: #666;
      line-height: 1.7;
      flex: 1;
      margin-bottom: 0;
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
      .service-card-detail {
        padding: 25px 20px 35px;
      }
      .service-image-detail {
        max-height: 250px;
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
        <p class="hero-eyebrow">Service Detail</p>
        <h1><?= $title ?></h1>
        <p>Comprehensive overview of our professional security service</p>
      </div>
    </div>
  </div>
</section>

<!-- ── SERVICE DETAIL ── -->
<section class="service-detail-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10" data-aos="fade-up">
        <div class="service-card-detail">
          <div class="row g-4 align-items-start">
            <div class="col-md-6">
              <?php if (!empty($image) && file_exists($imgPath)): ?>
                <img src="<?= $imgPath ?>" alt="<?= $title ?>" class="service-image-detail" />
              <?php else: ?>
                <div style="height:300px;background:var(--steel);display:flex;align-items:center;justify-content:center;border-radius:2px;">
                  <i class="bi bi-shield-lock-fill" style="font-size:5rem;color:var(--gold);opacity:0.3;"></i>
                </div>
              <?php endif; ?>
            </div>
            <div class="col-md-6">
              <i class="bi bi-shield-check service-icon-big"></i>
              <h3 style="font-family:'Bebas Neue',sans-serif;font-size:2rem;color:var(--navy);letter-spacing:1px;"><?= $title ?></h3>
              <div class="service-description mt-3">
                <?= $desc ?>
              </div>
              <div class="mt-4 d-flex flex-wrap gap-3">
                <a href="contact.php" class="btn-primary-gold">
                  <i class="bi bi-telephone-fill me-2"></i> Contact Us
                </a>
                <a href="services.php" class="btn-outline-gold">
                  <i class="bi bi-arrow-left me-2"></i> All Services
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── RELATED SERVICES ── -->
<section class="related-section" id="related">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="section-label">You May Also Like</p>
      <h2 class="section-title" style="margin:0 auto;">Related Services</h2>
    </div>
    <div class="row g-4">
      <?php 
      $relatedCount = 0;
      while ($related = mysqli_fetch_assoc($relatedResult)) {
        $relatedTitle = htmlspecialchars($related['Title']);
        $relatedDesc = htmlspecialchars($related['Description']);
        $relatedImage = htmlspecialchars($related['Image']);
        $relatedId = $related['Id'];
        $relatedImgPath = "admin/uploads/" . $relatedImage;
        $relatedCount++;
      ?>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= ($relatedCount - 1) * 100 ?>">
          <a href="description.php?id=<?= $relatedId ?>" class="related-card-link">
            <div class="related-card">
              <?php if (!empty($relatedImage) && file_exists($relatedImgPath)): ?>
                <img src="<?= $relatedImgPath ?>" alt="<?= $relatedTitle ?>" />
              <?php else: ?>
                <div style="height:200px;background:var(--steel);display:flex;align-items:center;justify-content:center;">
                  <i class="bi bi-shield-lock-fill" style="font-size:3.5rem;color:var(--gold);opacity:0.3;"></i>
                </div>
              <?php endif; ?>
              <div class="card-body">
                <h5><?= $relatedTitle ?></h5>
                <p><?= substr($relatedDesc, 0, 120) ?>...</p>
              </div>
            </div>
          </a>
        </div>
      <?php 
      }
      if ($relatedCount == 0) {
        echo '<p class="text-center text-muted">No related services found.</p>';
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
  AOS.init({ duration: 900, once: true, easing: 'ease-out-cubic' });
</script>
</body>
</html>