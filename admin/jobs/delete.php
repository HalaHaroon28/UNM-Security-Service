<?php
include '../connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM jobs WHERE Id = $id";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Job deleted successfully.'); window.location.href='viewjobs.php';</script>";
    } else {
        echo "Error deleting job: " . mysqli_error($con);
    }
}
?>
