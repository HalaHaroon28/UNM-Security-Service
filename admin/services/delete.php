<?php
include '../connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM services WHERE Id = $id";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Service deleted successfully.'); window.location.href='fetch.php';</script>";
    } else {
        echo "Error deleting Service: " . mysqli_error($con);
    }
}
?>
