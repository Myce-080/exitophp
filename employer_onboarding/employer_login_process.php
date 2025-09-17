<?php
session_start();
require_once("../db.php");


if (isset($_POST)) {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = md5(mysqli_real_escape_string($conn, $_POST["password"]));
    $sql = "SELECT id, email, password, company_name, approved FROM employer WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql); // query must follow inser
    if ($result->num_rows ==1){
        $row = $result->fetch_assoc();
        $approval = $row['approved'];
        if($approval == 1){
            $_SESSION['name'] = $row['company_name'];
            $_SESSION['id'] = $row['id'];
            
            $_SESSION['success']='You are now logged in';
            header("location: ../employer_dashboard/dashboard.php");
            exit(); 
        }
        else{
            $_SESSION['error']='pls kindly wait we are yet to approve you as an employer';
            header("location: login.php");
            exit();
        } 

    }
    else{
        $_SESSION['error']='username or password is incorrect';
        header("location: login.php");
        exit();
    }
    
}
else {
    $_SESSION['error']= "error in executing request pls tryagain";
    header("location: login.php");
    exit();
}
exit();
?>
