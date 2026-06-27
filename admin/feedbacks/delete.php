<?php
include '../connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM contact WHERE Id = $id";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Feedback deleted successfully.'); window.location.href='fetch.php';</script>";
    } else {
        echo "Error deleting Feedback: " . mysqli_error($con);
    }
}
?>
