<?php 
session_start();
require_once("db.php");

if(isset($_POST)){
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = md5(mysqli_real_escape_string($conn, $_POST['password']));
    
    $sql = "SELECT email, password FROM admins WHERE email = '$email' and password = '$password'";
    $result = $conn->query($sql);

    if($result->num_rows==1){
        $row = $result->fetch_assoc();
        $_SESSION['aid'] = $row['id'];
        header("location: admin.php");
    }
    else echo "get out";
}


?>