<footer style="background-color:#0a0e1a; border-top: 3px solid #c9a84c; font-family:'Inter',sans-serif;">

  <div class="container py-5">
    <div class="row g-4"> <!-- Spacing ko thoda balance kiya hai taake ek line me fit aaye -->

      <!-- Column 1: Logo & About (Width: 4) -->
      <div class="col-lg-4 col-md-6">
        <div class="d-flex align-items-center gap-2 mb-3">
          <div style="width:34px;height:34px;background:#c9a84c;clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-shield-lock-fill" style="color:#0a0e1a;font-size:1rem;"></i>
          </div>
          <span style="font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:3px;color:#f0f2f5;">UNM Security</span>
        </div>
        <p style="font-size:0.88rem;color:#7a8499;line-height:1.85;max-width:300px;">
          Professional, certified security services for residences, businesses, events, and construction sites across Pakistan. Your safety is our mission.
        </p>
        <div class="d-flex gap-3 mt-3">
          <a href="https://www.facebook.com/profile.php?id=61587576969778" style="width:34px;height:34px;background:#1c2333;border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;color:#a8b0c0;text-decoration:none;transition:all 0.25s;"
            onmouseover="this.style.background='#c9a84c';this.style.color='#0a0e1a'"
            onmouseout="this.style.background='#1c2333';this.style.color='#a8b0c0'">
            <i class="bi bi-facebook" style="font-size:0.9rem;"></i>
          </a>
          <a href="#" style="width:34px;height:34px;background:#1c2333;border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;color:#a8b0c0;text-decoration:none;transition:all 0.25s;"
            onmouseover="this.style.background='#c9a84c';this.style.color='#0a0e1a'"
            onmouseout="this.style.background='#1c2333';this.style.color='#a8b0c0'">
            <i class="bi bi-instagram" style="font-size:0.9rem;"></i>
          </a>
          <a href="https://wa.me/923163770937" target="_blank" style="width:34px;height:34px;background:#1c2333;border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;color:#a8b0c0;text-decoration:none;transition:all 0.25s;"
            onmouseover="this.style.background='#c9a84c';this.style.color='#0a0e1a'"
            onmouseout="this.style.background='#1c2333';this.style.color='#a8b0c0'">
            <i class="bi bi-whatsapp" style="font-size:0.9rem;"></i>
          </a>
          <a href="https://www.tiktok.com/@unm.security.services?_r=1&_t=ZS-97Pvv67Zqiu" target="_blank" style="width:34px;height:34px;background:#1c2333;border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;color:#a8b0c0;text-decoration:none;transition:all 0.25s;"
            onmouseover="this.style.background='#c9a84c';this.style.color='#0a0e1a'"
            onmouseout="this.style.background='#1c2333';this.style.color='#a8b0c0'">
            <i class="bi bi-tiktok" style="font-size:0.9rem;"></i>
          </a>
        </div>
      </div>

      <!-- Column 2: Quick Links (Width: 2) -->
      <div class="col-lg-2 col-md-6 col-6">
        <h6 style="font-size:0.7rem;letter-spacing:3px;text-transform:uppercase;color:#c9a84c;font-weight:600;margin-bottom:18px;">Quick Links</h6>
        <ul class="list-unstyled mb-0" style="font-size:0.88rem;">
          <?php
          $links = [
            ['Home',       'index.php'],
            ['Services',   'services.php'],
            ['About Us',   'about.php'],
            ['Careers',    'careers.php'],
            ['Contact Us', 'contact.php'],
            ['Admin Login', 'login.php'],
          ];
          foreach ($links as [$label, $href]):
          ?>
            <li class="mb-2">
              <a href="<?= $href ?>" style="color:#7a8499;text-decoration:none;transition:color 0.2s;"
                onmouseover="this.style.color='#c9a84c'"
                onmouseout="this.style.color='#7a8499'">
                <i class="bi bi-chevron-right" style="font-size:0.65rem;margin-right:6px;"></i><?= $label ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

     <div class="col-lg-3 col-md-6 col-sm-6 col-12">
  <h6 style="font-size:0.7rem;letter-spacing:3px;text-transform:uppercase;color:#c9a84c;font-weight:600;margin-bottom:18px;">Services</h6>
  <ul class="list-unstyled mb-0" style="font-size:0.88rem;">
    <?php
    $footer_sql = "SELECT Id, Title FROM services ORDER BY Id ASC LIMIT 6";
    $footer_result = mysqli_query($con, $footer_sql);

    if ($footer_result && mysqli_num_rows($footer_result) > 0) {
      while ($f_row = mysqli_fetch_assoc($footer_result)) {
        $s_id    = (int)$f_row['Id'];
        $s_title = htmlspecialchars($f_row['Title']);

        $isVip = (stripos($s_title, 'VIP Protocol') !== false);
        $final_url = $isVip ? "description.php?id=vip-protocol" : "description.php?id=" . $s_id;
    ?>
        <li class="mb-2 text-lg-nowrap" style="line-height: 1.4;">
          <a href="<?= $final_url ?>" class="d-flex align-items-start" style="color:#7a8499;text-decoration:none;transition:color 0.2s;"
            onmouseover="this.style.color='#c9a84c'"
            onmouseout="this.style.color='#7a8499'">
            <i class="bi bi-shield-check" style="font-size:0.65rem;margin-right:8px;color:#c9a84c;margin-top:4px;"></i>
            <span><?= $s_title ?></span>
          </a>
        </li>
    <?php
      }
    } else {
      echo '<li style="color:#7a8499;font-size:0.8rem;">No services listed</li>';
    }
    ?>
  </ul>
</div>
      <!-- Column 4: Contact Us (Width: 3) -->
      <div class="col-lg-3 col-md-6">
        <h6 style="font-size:0.7rem;letter-spacing:3px;text-transform:uppercase;color:#c9a84c;font-weight:600;margin-bottom:18px;">Contact Us</h6>
        <ul class="list-unstyled mb-0" style="font-size:0.88rem;">
          <li class="d-flex gap-3 mb-3">
            <div style="min-width:34px;height:34px;background:#1c2333;border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;border-radius:2px;">
              <i class="bi bi-telephone-fill" style="color:#c9a84c;font-size:0.85rem;"></i>
            </div>
            <div>
              <div style="color:#5a6478;font-size:0.72rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:2px;">Phone</div>
              <a href="tel:+923163770937" style="color:#a8b0c0;text-decoration:none;white-space:nowrap;">+92 316 377 0937</a>
            </div>
          </li>
          <li class="d-flex gap-3 mb-3">
            <div style="min-width:34px;height:34px;background:#1c2333;border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;border-radius:2px;">
              <i class="bi bi-envelope-fill" style="color:#c9a84c;font-size:0.85rem;"></i>
            </div>
            <div>
              <div style="color:#5a6478;font-size:0.72rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:2px;">Email</div>
              <a href="mailto:info@unmsecurity.com" style="color:#a8b0c0;text-decoration:none;">info@unmsecurity.com</a>
            </div>
          </li>
          <li class="d-flex gap-3">
            <div style="min-width:34px;height:34px;background:#1c2333;border:1px solid rgba(201,168,76,0.2);display:flex;align-items:center;justify-content:center;border-radius:2px;">
              <i class="bi bi-geo-alt-fill" style="color:#c9a84c;font-size:0.85rem;"></i>
            </div>
            <div>
              <div style="color:#5a6478;font-size:0.72rem;letter-spacing:1px;text-transform:uppercase;margin-bottom:2px;">Address</div>
              <span style="color:#a8b0c0;font-size:0.85rem;line-height:1.4;">CC-27 2nd Floor, Commercial Area,<br>Near Iqra University, Karachi</span>
            </div>
          </li>
        </ul>
      </div>

    </div>
  </div>

  <!-- Copyright Bar -->
  <div style="border-top:1px solid rgba(255,255,255,0.06);padding:16px 0;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center" style="font-size:0.78rem;color:#4a5568;">
      <span>&copy; <?= date('Y') ?> UNM Security Services. All rights reserved.</span>
      <span style="color:#3a4255;">Karachi, Pakistan</span>
    </div>
  </div>

</footer>