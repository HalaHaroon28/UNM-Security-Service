<?php
include 'navbar.php';
include '../connection.php';

$success_message = "";
$error_message = "";

if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $success_message = "Service added successfully!";
    } elseif ($_GET['status'] == 'error' && isset($_GET['message'])) {
        $error_message = "Error adding service: " . htmlspecialchars($_GET['message']);
    }
}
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

  .btn-gold {
    background: var(--gold);
    color: var(--navy);
    font-weight: 700;
    font-size: 0.82rem;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border: none;
    padding: 12px 30px;
    border-radius: 2px;
    transition: background 0.25s, transform 0.2s;
    width: 100%;
  }

  .btn-gold:hover {
    background: var(--gold-lt);
    color: var(--navy);
    transform: translateY(-2px);
  }

  .btn-gold-outline {
    background: transparent;
    color: var(--navy);
    font-weight: 600;
    font-size: 0.72rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: 1px solid var(--gold);
    padding: 8px 20px;
    border-radius: 2px;
    transition: all 0.25s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .btn-gold-outline:hover {
    background: var(--gold);
    color: var(--navy);
  }

  .form-card {
    background: #fff;
    border-top: 3px solid var(--gold);
    border-radius: 2px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    padding: 35px 30px 40px;
  }

  .form-label {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--navy);
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }

  .form-control {
    background: var(--bg);
    border: 1px solid #ddd;
    border-radius: 2px;
    padding: 10px 14px;
    font-size: 0.9rem;
    transition: border-color 0.25s, box-shadow 0.25s;
  }

  .form-control:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.15);
  }

  .section-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 1.6rem;
    color: var(--navy);
    letter-spacing: 1px;
    margin-bottom: 18px;
  }

  @media (max-width: 768px) {
    .dashboard-title { font-size: 1.5rem; }
    .form-card { padding: 20px 15px 25px; }
  }
</style>

<div class="container-fluid px-0">

  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h2 class="dashboard-title mb-2 mb-md-0"><i class="bi bi-plus-circle me-2" style="color:var(--gold);"></i>Add New Service</h2>
    <a href="fetch.php" class="btn-gold-outline"><i class="bi bi-list-ul me-1"></i>View All Services</a>
  </div>

  <?php if (!empty($success_message)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-left:3px solid var(--gold);">
      <i class="bi bi-check-circle-fill me-2"></i><?php echo $success_message; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if (!empty($error_message)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-left:3px solid #dc3545;">
      <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error_message; ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
      <div class="form-card">
        <form method="POST" action="save.php" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="title" class="form-label"><i class="bi bi-tag me-1" style="color:var(--gold);"></i>Service Title</label>
            <input type="text" class="form-control" name="title" id="title" placeholder="e.g. Night Watch Security" required>
          </div>

          <div class="mb-3">
            <label for="description" class="form-label"><i class="bi bi-text-paragraph me-1" style="color:var(--gold);"></i>Service Description</label>
            <textarea class="form-control" name="description" id="description" rows="5" placeholder="Enter a short description..." required></textarea>
          </div>

          <div class="mb-4">
            <label for="image" class="form-label"><i class="bi bi-image me-1" style="color:var(--gold);"></i>Upload Image</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/*" required>
            <small class="text-muted">Accepted: JPG, PNG, JPEG, GIF (Max 5MB)</small>
          </div>

          <button type="submit" class="btn-gold"><i class="bi bi-plus-circle me-2"></i>Insert Service</button>
        </form>
      </div>
    </div>
  </div>

</div>

<?php
include 'footer.php';
mysqli_close($con);
?>