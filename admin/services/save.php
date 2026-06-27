<?php
include '../connection.php'; // or your DB file

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $description = mysqli_real_escape_string($con, $_POST['description']);

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true); // Create folder if it doesn't exist
        }

        $imageName = basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Optional: Check if image type is allowed
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($imageFileType, $allowedTypes)) {
            die("Invalid file type. Only JPG, PNG, GIF, WEBP allowed.");
        }

        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    }

    $sql = "INSERT INTO services (Title, Description, Image) VALUES ('$title', '$description', '$imageName')";
    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Service added successfully'); window.location.href='insert.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
