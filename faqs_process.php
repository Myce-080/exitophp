<?php
session_start();
require_once('db.php');

if(isset($_POST)){
    $question = mysqli_real_escape_string($conn,$_POST['question']);
    $answer = mysqli_real_escape_string($conn,$_POST['answer']);

    $sql = "INSERT INTO faqs(question, answer) VALUES('$question', '$answer')";
    if($conn->query($sql) === TRUE){
        header("location: admin.php");
        $_SESSION['success'] = "Your Complaint/Enquiry has been sent";
    }
    else{
        echo "get out";
    }
}

?>