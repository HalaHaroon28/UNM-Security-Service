<?php
include 'connection.php';

$result = mysqli_query($con, "SELECT * FROM contact ORDER BY Id DESC");
?>

<style>
  :root {
    --navy:   #0a0e1a;
    --steel:  #1c2333;
    --gold:   #c9a84c;
    --gold-lt:#e8c96b;
    --smoke:  #a8b0c0;
    --white:  #f0f2f5;
    --bg:     #f2f3f5;
  }

  .dashboard-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 2rem;
    color: var(--navy);
    letter-spacing: 1.5px;
  }

  .btn-gold-danger {
    background: #dc3545;
    color: #fff;
    font-weight: 600;
    font-size: 0.65rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: none;
    padding: 6px 14px;
    border-radius: 2px;
    transition: background 0.25s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .btn-gold-danger:hover {
    background: #c82333;
    color: #fff;
  }

  .feedback-card {
    background: #fff;
    border-top: 3px solid var(--gold);
    border-radius: 2px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    padding: 22px 24px 24px;
    height: 100%;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
  }

  .feedback-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  }

  .feedback-card .feedback-name {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.4rem;
    color: var(--navy);
    letter-spacing: 0.5px;
    margin-bottom: 6px;
  }

  .feedback-card .feedback-meta {
    font-size: 0.82rem;
    color: #666;
    margin-bottom: 10px;
  }

  .feedback-card .feedback-meta i {
    color: var(--gold);
    width: 18px;
  }

  .feedback-card .feedback-message {
    font-size: 0.9rem;
    color: #444;
    line-height: 1.7;
    background: var(--bg);
    padding: 12px 16px;
    border-radius: 2px;
    margin-top: 8px;
  }

  .feedback-card .delete-btn {
    position: absolute;
    top: 12px;
    right: 16px;
  }

  .empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-top: 3px solid var(--gold);
    border-radius: 2px;
  }

  .empty-state i {
    font-size: 3rem;
    color: var(--gold);
    opacity: 0.4;
    display: block;
    margin-bottom: 16px;
  }

  .empty-state h5 {
    color: var(--navy);
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.5rem;
  }

  .empty-state p {
    color: #999;
  }

  @media (max-width: 768px) {
    .dashboard-title { font-size: 1.5rem; }
    .feedback-card { padding: 18px 16px 20px; }
    .feedback-card .feedback-name { font-size: 1.2rem; }
  }
</style>
<?php 
include 'navbar.php';
?>
<div class="container-fluid px-0">

  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h2 class="dashboard-title mb-2 mb-md-0"><i class="bi bi-chat-left-text me-2" style="color:var(--gold);"></i>Messages Received</h2>
    <span class="badge" style="background:var(--gold);color:var(--navy);padding:6px 18px;font-weight:600;font-size:0.75rem;">
      <i class="bi bi-envelope me-1"></i> <?= mysqli_num_rows($result) ?> Messages
    </span>
  </div>

  <div class="row g-4">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-6 col-lg-4">
          <div class="feedback-card">
            <a href="delete.php?id=<?= $row['Id'] ?>" class="btn-gold-danger delete-btn" onclick="return confirm('Are you sure you want to delete this message?');">
              <i class="bi bi-trash"></i>
            </a>

            <div class="feedback-name"><?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?></div>
            
            <div class="feedback-meta">
              <div><i class="bi bi-envelope"></i> <?= htmlspecialchars($row['Email']) ?></div>
              <div><i class="bi bi-telephone"></i> <?= htmlspecialchars($row['PhoneNo']) ?></div>
            </div>

            <div class="feedback-message">
              <?= nl2br(htmlspecialchars($row['Message'])) ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="empty-state">
          <i class="bi bi-inbox"></i>
          <h5>No Messages Yet</h5>
          <p>When clients send messages, they will appear here.</p>
        </div>
      </div>
    <?php endif; ?>
  </div>

</div>

<?php
include 'footer.php';
mysqli_close($con);
?>