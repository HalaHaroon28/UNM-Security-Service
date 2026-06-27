<?php
include 'navbar.php';
include '../connection.php';

if (!isset($_GET['id'])) {
    die("Job ID not specified.");
}

$id = $_GET['id'];
$job = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($con, $_POST['Title']);
    $department = mysqli_real_escape_string($con, $_POST['Department']);
    $description = mysqli_real_escape_string($con, $_POST['Description']);

    $sql = "UPDATE jobs SET Title = ?, Department = ?, Description = ? WHERE Id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssi", $title, $department, $description, $id);

    if ($stmt->execute()) {
        header("Location: viewjobs.php?status=success");
        exit();
    } else {
        $error = "Error updating job: " . $stmt->error;
    }
    $stmt->close();
} else {
    $sql = "SELECT * FROM jobs WHERE Id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();
    $stmt->close();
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

  @media (max-width: 768px) {
    .dashboard-title { font-size: 1.5rem; }
    .form-card { padding: 20px 15px 25px; }
  }
</style>

<div class="container-fluid px-0">

  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h2 class="dashboard-title mb-2 mb-md-0"><i class="bi bi-pencil-square me-2" style="color:var(--gold);"></i>Update Job Posting</h2>
    <a href="viewjobs.php" class="btn-gold-outline"><i class="bi bi-list-ul me-1"></i>View All Jobs</a>
  </div>

  <?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-left:3px solid #dc3545;">
      <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
      <div class="form-card">
        <?php if ($job): ?>
        <form method="POST">
          <div class="mb-3">
            <label for="title" class="form-label"><i class="bi bi-tag me-1" style="color:var(--gold);"></i>Job Title</label>
            <input type="text" name="Title" id="title" class="form-control" value="<?= htmlspecialchars($job['Title']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="department" class="form-label"><i class="bi bi-building me-1" style="color:var(--gold);"></i>Department</label>
            <input type="text" name="Department" id="department" class="form-control" value="<?= htmlspecialchars($job['Department']) ?>" required>
          </div>

          <div class="mb-4">
            <label for="description" class="form-label"><i class="bi bi-text-paragraph me-1" style="color:var(--gold);"></i>Job Description</label>
            <textarea name="Description" id="description" class="form-control" rows="5" required><?= htmlspecialchars($job['Description']) ?></textarea>
          </div>

          <div class="d-flex gap-3">
            <button type="submit" class="btn-gold"><i class="bi bi-arrow-clockwise me-2"></i>Update Job</button>
            <a href="viewjobs.php" class="btn-gold-outline" style="padding:12px 30px;">Cancel</a>
          </div>
        </form>
        <?php else: ?>
          <div class="alert alert-danger text-center">Job not found.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div>

<?php
include 'footer.php';
mysqli_close($con);
?>