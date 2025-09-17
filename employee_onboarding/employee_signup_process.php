<?php
    session_start();
    require_once("../db.php");

    if (isset($_POST)) {
        $email = mysqli_real_escape_string ($conn,$_POST['email']);
        $password = $_POST['password'];
        $cpassword = $_POST['cpassword'];
        $first_name = mysqli_real_escape_string ($conn,$_POST['first_name']);
        $last_name = mysqli_real_escape_string ($conn,$_POST['last_name']);
        $address = mysqli_real_escape_string ($conn,$_POST['address']);
        $phone = mysqli_real_escape_string ($conn,$_POST['phone']);
        $cv = $_FILES['cv']['name'];
        $jobspecification = mysqli_real_escape_string ($conn,$_POST['jobspecification']);
        $dob = mysqli_real_escape_string ($conn,$_POST['dob']);
        $profile_pic = $_FILES['profile_pic']['name'];

        $target_path = "../pics_uploads/" . $profile_pic;
        $temp_name = $_FILES['profile_pic']['tmp_name'];
        
        $ext = pathinfo($profile_pic, PATHINFO_EXTENSION);
        $img_type = ['png', 'jpg', 'jpeg', 'gif'];

        $cv_target_path = "../cv_uploads/" . $cv;
        $cvTempName = $_FILES['cv']['tmp_name'];

        $pattern = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/";
        if (!preg_match($pattern, $password)) {
            $_SESSION['error'] = "Password must be at least 8 characters long, include an uppercase letter, a lowercase letter, a digit";
            header("location: signup.php");
            exit();
        }
        if ($password !== $cpassword){
            $_SESSION['error'] = "password and confirm password does not match pls retry";
            header("location: signup.php");
            exit();
        }
        $hashed_password = md5(mysqli_real_escape_string ($conn,$_POST['password']));
        $vemail = "SELECT email FROM employee WHERE email = '$email'";
        $result = $conn ->query($vemail);
        if($result->num_rows==0){
           if(in_array($ext, $img_type)){
                if(move_uploaded_file($temp_name, $target_path)){
                    if(move_uploaded_file($cvTempName, $cv_target_path)){
                        $sql = "INSERT INTO employee(email, password, first_name, last_name, address, phone, cv, jobspecification, dob, profile_pic) 
                        VALUES('$email', '$hashed_password', '$first_name', '$last_name','$address', $phone, '$cv', '$jobspecification', '$dob', '$profile_pic')";
                        if($conn->query($sql)===TRUE){
                            $_SESSION['completed'] = true;
                            echo header("location: login.php");
                        }
                        else {
                            header("loacation: signup.php");
                            $_SESSION['error']="error in execution pls retry";
                            
                        }
                    }
                    else  {
                        header("loacation: signup.php");
                        $_SESSION['error']="cv was not uploaded";}
                }
                else {
                    header("loacation: signup.php");
                    $_SESSION['error']="profile pic was not uploaded";}
           }
           else  {
                    header("loacation: signup.php");
                    $_SESSION['error']="incorrect file type";}
        }
        else {
                header("loacation: signup.php");
                $_SESSION['error']="email already exist";}
    }
    else {
            header("loacation: signup.php");
            $_SESSION['error']="error in execution pls retry";}
    exit()
?>
