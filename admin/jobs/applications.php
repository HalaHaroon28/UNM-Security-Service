<?php
include 'navbar.php';
include '../connection.php';

$sql = "SELECT * FROM applications ORDER BY id DESC";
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

  .btn-gold-outline {
    background: transparent;
    color: var(--navy);
    font-weight: 600;
    font-size: 0.7rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: 1px solid var(--gold);
    padding: 5px 14px;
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
    padding: 5px 14px;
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

  .btn-gold-success {
    background: #28a745;
    color: #fff;
    font-weight: 600;
    font-size: 0.7rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    border: none;
    padding: 5px 14px;
    border-radius: 2px;
    transition: background 0.25s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .btn-gold-success:hover {
    background: #218838;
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

  .card-shadow {
    background: #fff;
    border-top: 3px solid var(--gold);
    border-radius: 2px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    padding: 20px;
  }

  .badge-gender {
    padding: 3px 12px;
    border-radius: 2px;
    font-size: 0.7rem;
    font-weight: 500;
  }

  .badge-gender.male { background: #d4edda; color: #155724; }
  .badge-gender.female { background: #f8d7da; color: #721c24; }
  .badge-gender.other { background: #fff3cd; color: #856404; }

  @media (max-width: 768px) {
    .dashboard-title { font-size: 1.5rem; }
    .table-admin { font-size: 0.75rem; }
    .table-admin thead th { font-size: 0.6rem; padding: 8px 10px; }
    .table-admin tbody td { padding: 8px 10px; }
  }
</style>

<div class="container-fluid px-0">

  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h2 class="dashboard-title mb-2 mb-md-0"><i class="bi bi-file-earmark-person me-2" style="color:var(--gold);"></i>Submitted Job Applications</h2>
    <a href="viewjobs.php" class="btn-gold-outline"><i class="bi bi-briefcase me-1"></i>View Jobs</a>
  </div>

  <div class="card-shadow">
    <div class="table-responsive">
      <table class="table table-hover table-admin">
        <thead>
          <tr>
            <th style="width:4%;">ID</th>
            <th style="width:12%;">Full Name</th>
            <th style="width:13%;">Email</th>
            <th style="width:10%;">Contact</th>
            <th style="width:6%;">Gender</th>
            <th style="width:10%;">CNIC</th>
            <th style="width:13%;">Position</th>
            <th style="width:8%;">Resume</th>
            <th style="width:10%;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $row['Id'] ?></td>
                <td><strong><?= htmlspecialchars($row['FullName']) ?></strong></td>
                <td><?= htmlspecialchars($row['Email']) ?></td>
                <td><?= htmlspecialchars($row['Contact']) ?></td>
                <td>
                  <span class="badge-gender <?= strtolower($row['Gender']) ?>">
                    <?= htmlspecialchars($row['Gender']) ?>
                  </span>
                </td>
                <td><?= htmlspecialchars($row['Cnic']) ?></td>
                <td><?= htmlspecialchars($row['PositionApplied']) ?></td>
                <td>
                  <a href="../uploads/<?= urlencode(trim($row['Resume'])) ?>" class="btn-gold-success" target="_blank" style="font-size:0.6rem;padding:4px 12px;">
                    <i class="bi bi-eye"></i> View
                  </a>
                </td>
                <td>
                  <a href="deleteapplication.php?id=<?= $row['Id'] ?>" class="btn-gold-danger" style="font-size:0.6rem;padding:4px 12px;" onclick="return confirm('Are you sure you want to delete this application?');">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" class="text-center text-muted py-4"><i class="bi bi-inbox me-2"></i>No applications found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php
include 'footer.php';
mysqli_close($con);
?>