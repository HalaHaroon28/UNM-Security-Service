<?php
include 'connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $fname = mysqli_real_escape_string($con, $_POST['firstname']);
    $lname = mysqli_real_escape_string($con, $_POST['lastname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    // Insert into database
    $sql = "INSERT INTO contact (FirstName, LastName, Email, PhoneNo, Message) 
            VALUES ('$fname', '$lname', '$email', '$phone', '$message')";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Message sent successfully!'); window.location.href='contact.php';</script>";
    } else {
        echo "<script>alert('Error: Unable to send message.'); window.history.back();</script>";
    }
}
?>
