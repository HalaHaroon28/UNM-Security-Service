<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = mysqli_real_escape_string($con, $_POST['fullname']);
    $email    = mysqli_real_escape_string($con, $_POST['email']);
    $contact  = mysqli_real_escape_string($con, $_POST['contact']);
    $gender   = mysqli_real_escape_string($con, $_POST['gender']);
    $cnic     = mysqli_real_escape_string($con, $_POST['cnic']);
    $position = mysqli_real_escape_string($con, $_POST['position_applied']);

    // Handle file upload
    $originalName = basename($_FILES['resume']['name']);
    $fileTmp      = $_FILES['resume']['tmp_name'];
    $fileExt      = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $safeName     = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);

    $targetDir  = "../admin/uploads/";
    $targetFile = $targetDir . $safeName;

    // Allowed file types
    $allowedTypes = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

    // Ensure upload folder exists
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Validate file type and move file
    if (in_array($fileExt, $allowedTypes)) {
        if (move_uploaded_file($fileTmp, $targetFile)) {
            $sql = "INSERT INTO applications (FullName, Email, Contact, Gender, Cnic, PositionApplied, Resume)
                    VALUES ('$name', '$email', '$contact', '$gender', '$cnic', '$position', '$safeName')";

            if (mysqli_query($con, $sql)) {
                echo "<script>alert('Application submitted successfully!'); window.location.href='careers.php';</script>";
            } else {
                echo "Database error: " . mysqli_error($con);
            }
        } else {
            echo "Failed to upload file. Please try again.";
        }
    } else {
        echo "Invalid file type. Only PDF, DOC, DOCX, JPG, and PNG files are allowed.";
    }
}
?>
