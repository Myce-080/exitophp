<?php
    session_start();
    require_once("db.php");
    
    if(isset($_POST)){
        $email = mysqli_real_escape_string ($conn,$_POST ['email']);
        $password = md5(mysqli_real_escape_string ($conn,$_POST ['password']));

        $vemail = "SELECT email FROM admins WHERE email = '$email'";
        $result = $conn->query($vemail);
        if ($result->num_rows==0){
            $sql = "INSERT INTO admins(email, password)VALUES('$email', '$password')";
            if($conn->query($sql)===TRUE){
                $_SESSION['completed'] = true;
                echo header("location: login.php");
            }
            else {
                header("location: signup.php");
                $_SESSION['error']="error in executing request";
            }
         }
        else {
            header("location: signup.php");
            $_SESSION['error']= "error in executing request pls try again ";
        }
    }
    exit();

    