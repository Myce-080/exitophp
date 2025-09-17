<?php
session_start();
require_once("../db.php");

if (isset($_POST)) {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = md5(mysqli_real_escape_string($conn, $_POST["password"]));
    $sql = "SELECT id, email, password, first_name FROM employee WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);
    if ($result->num_rows==1){
        $row = $result->fetch_assoc();
        $_SESSION['name'] = $row['first_name'];
        $_SESSION['eid'] = $row['id'];
        
        $_SESSION['success']='You are now logged in';
        header("location: ../employee_dashboard/dashboard.php");
        exit();

    }
    else{
        $_SESSION['error']='username or password is incorrect';
        header("location: login.php");
        exit();
    } 
    

}
else {
    $_SESSION['error']='error in executing request pls try again';
    header("location: login.php");
    exit();
} 
exit();


?>
