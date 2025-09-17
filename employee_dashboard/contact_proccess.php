<?php
session_start();
require_once('../db.php');

if(isset($_POST)){
    $full_name = mysqli_real_escape_string($conn,$_POST['full_name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $enquiry = mysqli_real_escape_string($conn,$_POST['enquiry']);

    $sql = "INSERT INTO contact(full_name, email, enquiry) VALUES('$full_name', '$email', '$enquiry')";
    if($conn->query($sql) === TRUE){
        header("location: contact.php");
        $_SESSION['success'] = "Your Complaint/Enquiry has been sent";
    }
    else{
        $_SESSION['error'] = "Error in Processing request";
    }
}

?>