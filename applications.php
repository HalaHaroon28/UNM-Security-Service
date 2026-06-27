<?php
include 'connection.php';

// Fetch job titles and details
$jobs = [];
$sql = "SELECT id, title, posted_on FROM jobs ORDER BY posted_on DESC";
$result = mysqli_query($con, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $jobs[] = $row;
    }
}

// Get selected job from URL
$selectedJob = isset($_GET['title']) ? $_GET['title'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Apply for Job - UNM Security Services</title>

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
      min-height: 40vh;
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
      font-size: clamp(2.5rem, 4vw, 3.8rem);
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
      font-size: clamp(1.8rem, 2.5vw, 2.5rem);
      letter-spacing: 1.5px;
      color: var(--navy);
      line-height: 1.1;
      margin-bottom: 14px;
    }

    /* ──────────────────────────────
       APPLICATION FORM
    ────────────────────────────── */
    .application-section {
      padding: 60px 0 80px;
      background: var(--bg);
    }

    .form-card {
      background: #fff;
      border-top: 3px solid var(--gold);
      padding: 40px 35px 45px;
      border-radius: 2px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
      height: 100%;
    }

    .form-control, .form-select {
      background: var(--bg);
      border: 1px solid #ddd;
      border-radius: 2px;
      padding: 12px 16px;
      font-size: 0.9rem;
      transition: border-color 0.25s, box-shadow 0.25s;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(201,168,76,0.15);
    }

    .form-label {
      font-size: 0.78rem;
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
      width: 100%;
    }

    .btn-submit:hover {
      background: var(--gold-lt);
      color: var(--navy);
      transform: translateY(-2px);
    }

    /* ──────────────────────────────
       JOB SIDEBAR
    ────────────────────────────── */
    .job-sidebar {
      background: #fff;
      border-top: 3px solid var(--gold);
      padding: 30px 26px 35px;
      border-radius: 2px;
      box-shadow: 0 2px 16px rgba(0,0,0,0.05);
      height: 100%;
    }

    .job-sidebar h4 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.5rem;
      color: var(--navy);
      letter-spacing: 1px;
      margin-bottom: 20px;
    }

    .job-item {
      border-left: 3px solid var(--gold);
      padding: 14px 16px;
      margin-bottom: 12px;
      background: var(--bg);
      border-radius: 2px;
      transition: background 0.25s;
    }

    .job-item:hover {
      background: #e8e9ea;
    }

    .job-item .job-title {
      font-weight: 600;
      color: var(--navy);
      font-size: 0.95rem;
      display: block;
    }

    .job-item .job-date {
      font-size: 0.75rem;
      color: var(--smoke);
    }

    .btn-job-apply {
      background: var(--gold);
      color: var(--navy);
      font-weight: 600;
      font-size: 0.7rem;
      letter-spacing: 1px;
      text-transform: uppercase;
      border: none;
      padding: 5px 16px;
      border-radius: 2px;
      transition: background 0.25s;
      text-decoration: none;
      display: inline-block;
      margin-top: 6px;
    }

    .btn-job-apply:hover {
      background: var(--gold-lt);
      color: var(--navy);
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
        min-height: 35vh;
      }
      .form-card {
        margin-bottom: 24px;
      }
    }

    @media (max-width: 767px) {
      .form-card {
        padding: 25px 18px 30px;
      }
      .job-sidebar {
        padding: 25px 18px 30px;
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
        <p class="hero-eyebrow">Start Your Career</p>
        <h1>Apply <em>Now</em></h1>
        <p>Submit your application and take the first step toward a rewarding career with UNM Security</p>
      </div>
    </div>
  </div>
</section>

<!-- ── APPLICATION FORM ── -->
<section class="application-section" id="applyForm">
  <div class="container">
    <div class="row g-4">
      <!-- Form -->
      <div class="col-lg-7" data-aos="fade-right">
        <div class="form-card">
          <p class="section-label">Join Our Team</p>
          <h2 class="section-title">Job Application Form</h2>
          
          <form action="submitapplication.php" method="POST" enctype="multipart/form-data">
            <div class="row g-3">
              <div class="col-12">
                <label for="fullname" class="form-label">Full Name <span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Your Full Name" required>
              </div>

              <div class="col-md-6">
                <label for="email" class="form-label">Email Address <span style="color:red;">*</span></label>
                <input type="email" class="form-control" id="email" name="email" placeholder="your@email.com" required>
              </div>

              <div class="col-md-6">
                <label for="contact" class="form-label">Contact Number</label>
                <input type="text" class="form-control" id="contact" name="contact" placeholder="03XX-XXXXXXX">
              </div>

              <div class="col-md-6">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-select" id="gender" name="gender">
                  <option value="">-- Select Gender --</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <div class="col-md-6">
                <label for="cnic" class="form-label">CNIC</label>
                <input type="text" class="form-control" id="cnic" name="cnic" placeholder="XXXXX-XXXXXXX-X">
              </div>

              <div class="col-12">
                <label for="position_applied" class="form-label">Position Applied For <span style="color:red;">*</span></label>
                <select class="form-select" id="position_applied" name="position_applied" required>
                  <option value="">-- Select Position --</option>
                  <?php foreach ($jobs as $job): ?>
                    <option value="<?= htmlspecialchars($job['title']) ?>" <?= ($selectedJob == $job['title']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($job['title']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12">
                <label for="resume" class="form-label">Upload Resume <span style="color:red;">*</span></label>
                <input type="file" class="form-control" id="resume" name="resume" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                <small class="text-muted">Accepted: PDF, DOC, DOCX, JPG, PNG (Max 5MB)</small>
              </div>

              <div class="col-12">
                <button type="submit" class="btn-submit">
                  <i class="bi bi-send-fill me-2"></i> Submit Application
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Job Openings Sidebar -->
      <div class="col-lg-5" data-aos="fade-left">
        <div class="job-sidebar">
          <h4><i class="bi bi-briefcase-fill me-2" style="color:var(--gold);"></i> Current Openings</h4>
          <?php if (count($jobs) > 0): ?>
            <?php foreach ($jobs as $job): ?>
              <div class="job-item">
                <span class="job-title"><?= htmlspecialchars($job['title']) ?></span>
                <span class="job-date"><i class="bi bi-calendar3 me-1"></i> Posted: <?= date('M d, Y', strtotime($job['posted_on'])) ?></span>
                <a href="applications.php?title=<?= urlencode($job['title']) ?>" class="btn-job-apply">
                  Apply Now <i class="bi bi-arrow-right ms-1"></i>
                </a>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted">No positions available at this time.</p>
          <?php endif; ?>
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