<?php
include '../connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM applications WHERE Id = $id";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Application deleted successfully.'); window.location.href='applications.php';</script>";
    } else {
        echo "Error deleting application: " . mysqli_error($con);
    }
}
?>
