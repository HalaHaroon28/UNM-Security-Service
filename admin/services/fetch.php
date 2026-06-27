<?php
// Include the navbar which sets up the HTML structure and main-content div
include 'navbar.php';
// Include your database connection
include '../connection.php';

// Initialize variables for messages
$success_message = "";
$error_message = "";

// Display success/error messages if redirected from update/delete operations
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $success_message = "Service operation successful!";
    } elseif ($_GET['status'] == 'error' && isset($_GET['message'])) {
        $error_message = "Error: " . htmlspecialchars($_GET['message']);
    }
}

// Fetch services data
$sql = "SELECT * FROM services ORDER BY Id DESC";
$result = mysqli_query($con, $sql);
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
    font-size: 0.72rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: none;
    padding: 10px 22px;
    border-radius: 2px;
    transition: background 0.25s, transform 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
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
    font-size: 0.7rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: 1px solid var(--gold);
    padding: 8px 16px;
    border-radius: 2px;
    transition: all 0.25s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .btn-gold-outline:hover {
    background: var(--gold);
    color: var(--navy);
  }

  .btn-gold-danger {
    background: #dc3545;
    color: #fff;
    font-weight: 600;
    font-size: 0.7rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: none;
    padding: 8px 16px;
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

  .table-admin {
    font-size: 0.85rem;
  }

  .table-admin thead th {
    background: var(--navy);
    color: var(--white);
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.7rem;
    letter-spacing: 1px;
    padding: 12px 14px;
    border: none;
  }

  .table-admin tbody td {
    padding: 12px 14px;
    vertical-align: middle;
    border-color: #e9ecef;
  }

  .table-admin tbody tr:hover {
    background: rgba(201,168,76,0.05);
  }

  .service-img-thumb {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 2px;
    border: 1px solid #e9ecef;
  }

  .card-shadow {
    background: #fff;
    border-top: 3px solid var(--gold);
    border-radius: 2px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    padding: 20px;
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
    .table-admin { font-size: 0.75rem; }
    .table-admin thead th { font-size: 0.6rem; padding: 8px 10px; }
    .table-admin tbody td { padding: 8px 10px; }
    .service-img-thumb { width: 50px; height: 40px; }
    .btn-gold, .btn-gold-outline, .btn-gold-danger { font-size: 0.6rem; padding: 6px 12px; }
  }
</style>

<div class="container-fluid px-0">

  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h2 class="dashboard-title mb-2 mb-md-0"><i class="bi bi-tools me-2" style="color:var(--gold);"></i>All Services</h2>
    <a href="insert.php" class="btn-gold"><i class="bi bi-plus-circle me-1"></i>Add New Service</a>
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

  <div class="card-shadow">
    <div class="table-responsive">
      <table class="table table-hover table-admin">
        <thead>
          <tr>
            <th style="width:5%;">#</th>
            <th style="width:12%;">Image</th>
            <th style="width:20%;">Title</th>
            <th style="width:43%;">Description</th>
            <th style="width:20%;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (isset($con) && mysqli_num_rows($result) > 0) {
            $i = 1;
            while ($row = mysqli_fetch_assoc($result)) {
              ?>
              <tr>
                <td><?= $i++; ?></td>
                <td>
                  <?php if (!empty($row['Image'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($row['Image']) ?>" alt="Service" class="service-img-thumb">
                  <?php else: ?>
                    <span class="text-muted" style="font-size:0.7rem;">No Image</span>
                  <?php endif; ?>
                </td>
                <td><strong><?= htmlspecialchars($row['Title']) ?></strong></td>
                <td><?= substr(htmlspecialchars($row['Description']), 0, 100) ?>...</td>
                <td>
                  <div class="d-flex flex-wrap gap-1">
                    <a href="update.php?id=<?= $row['Id'] ?>" class="btn-gold-outline" style="font-size:0.65rem;padding:5px 12px;">
                      <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="delete.php?id=<?= $row['Id'] ?>" class="btn-gold-danger" style="font-size:0.65rem;padding:5px 12px;" onclick="return confirm('Are you sure you want to delete this service?');">
                      <i class="bi bi-trash"></i> Delete
                    </a>
                  </div>
                </td>
              </tr>
              <?php
            }
          } else {
            echo "<tr><td colspan='5' class='text-center text-muted py-4'><i class='bi bi-inbox me-2'></i>No services found.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php
include 'footer.php';
mysqli_close($con);
?>