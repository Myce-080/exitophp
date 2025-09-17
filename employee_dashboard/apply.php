<?php
session_start();
require_once("../db.php");

if(isset($_POST)){
    $first_name = mysqli_real_escape_string($conn,$_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn,$_POST['last_name']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $cv = mysqli_real_escape_string($conn,$_POST['cv']);
    $job_id = mysqli_real_escape_string($conn,$_POST['job_id']);
    $employee_id = mysqli_real_escape_string($conn,$_POST['employee_id']);
    $employer_id = mysqli_real_escape_string($conn,$_POST['employer_id']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    $vpost = "SELECT email FROM applications WHERE status = 1 AND job_id = '$job_id' AND employee_id = '$employee_id' ";
    $result = $conn ->query($vpost);
        if($result->num_rows==0){
            $sql = "INSERT INTO applications(first_name, last_name, phone, address, email, cv, job_id, employer_id, employee_id, status) VALUES('$first_name', '$last_name', '$phone', '$address', '$email', '$cv', '$job_id', '$employer_id', '$employee_id', '$status')";
            if($conn->query($sql)===TRUE){
                $_SESSION['completed'] = true;
                $_SESSION['success']="Your application has been sent check your dashboard to view job";
                header("location: dashboard.php");
            }
        }
        else {
            $_SESSION['error']="You have already applied for this job";
            header("location: jobs.php");
        };

    
}
?>