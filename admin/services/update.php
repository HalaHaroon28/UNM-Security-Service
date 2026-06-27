<?php
include 'navbar.php';
include '../connection.php';

$success_message = "";
$error_message = "";

// Handle form submission for updating the service
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($con)) {
        $id = mysqli_real_escape_string($con, $_POST['id']);
        $title = mysqli_real_escape_string($con, $_POST['title']);
        $description = mysqli_real_escape_string($con, $_POST['description']);
        $current_image = mysqli_real_escape_string($con, $_POST['current_image']);

        $image_name = $current_image;

        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../uploads/";
            $image_name = basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $check = getimagesize($_FILES["image"]["tmp_name"]);
            if ($check !== false) {
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                    $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                } else {
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                        if (!empty($current_image) && file_exists($target_dir . $current_image)) {
                            unlink($target_dir . $current_image);
                        }
                    } else {
                        $error_message = "Sorry, there was an error uploading your file.";
                    }
                }
            } else {
                $error_message = "File is not an image.";
            }
        }

        if (empty($error_message)) {
            $update_sql = "UPDATE services SET Title = ?, Description = ?, Image = ? WHERE Id = ?";
            $stmt_update = $con->prepare($update_sql);
            $stmt_update->bind_param("sssi", $title, $description, $image_name, $id);

            if ($stmt_update->execute()) {
                header("Location: fetch.php?status=success&message=" . urlencode("Service updated successfully!"));
                exit();
            } else {
                $error_message = "Error updating service: " . $stmt_update->error;
            }
            $stmt_update->close();
        }
    } else {
        $error_message = "Database connection error.";
    }
}

// Fetch service data for display
if (!isset($_GET['id'])) {
    die("Service ID not specified.");
}

$id = $_GET['id'];
$sql_fetch = "SELECT * FROM services WHERE Id = ?";
$stmt_fetch = $con->prepare($sql_fetch);
$stmt_fetch->bind_param("i", $id);
$stmt_fetch->execute();
$result_fetch = $stmt_fetch->get_result();

if ($result_fetch->num_rows == 0) {
    die("Service not found.");
}

$service = $result_fetch->fetch_assoc();
$stmt_fetch->close();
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

  .current-image {
    max-width: 150px;
    max-height: 100px;
    object-fit: cover;
    border-radius: 2px;
    border: 2px solid var(--gold);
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
    <h2 class="dashboard-title mb-2 mb-md-0"><i class="bi bi-pencil-square me-2" style="color:var(--gold);"></i>Update Service</h2>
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
        <form method="POST" action="update.php?id=<?php echo htmlspecialchars($service['Id']); ?>" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo htmlspecialchars($service['Id']); ?>">
          <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($service['Image']); ?>">

          <div class="mb-3">
            <label for="title" class="form-label"><i class="bi bi-tag me-1" style="color:var(--gold);"></i>Service Title</label>
            <input type="text" class="form-control" name="title" id="title" value="<?php echo htmlspecialchars($service['Title']); ?>" required>
          </div>

          <div class="mb-3">
            <label for="description" class="form-label"><i class="bi bi-text-paragraph me-1" style="color:var(--gold);"></i>Service Description</label>
            <textarea class="form-control" name="description" id="description" rows="5" required><?php echo htmlspecialchars($service['Description']); ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label"><i class="bi bi-image me-1" style="color:var(--gold);"></i>Current Image</label>
            <div class="mt-2">
              <?php if (!empty($service['Image'])): ?>
                <img src="../uploads/<?php echo htmlspecialchars($service['Image']); ?>" alt="Current Service Image" class="current-image">
              <?php else: ?>
                <p class="text-muted">No current image.</p>
              <?php endif; ?>
            </div>
          </div>

          <div class="mb-4">
            <label for="image" class="form-label"><i class="bi bi-upload me-1" style="color:var(--gold);"></i>Upload New Image (optional)</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/*">
            <small class="text-muted">Leave empty to keep current image. Accepted: JPG, PNG, JPEG, GIF</small>
          </div>

          <button type="submit" class="btn-gold"><i class="bi bi-arrow-clockwise me-2"></i>Update Service</button>
        </form>
      </div>
    </div>
  </div>

</div>

<?php
include 'footer.php';
mysqli_close($con);
?>