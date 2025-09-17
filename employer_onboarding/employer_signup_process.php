<?php
    session_start();
    require_once("../db.php");
    
    if(isset($_POST)){
        $company_name = mysqli_real_escape_string ($conn,$_POST ['company_name']);
        $email = mysqli_real_escape_string ($conn,$_POST ['email']);
        $password = $_POST ['password'];
        $cpassword = $_POST ['cpassword'];
        $address = mysqli_real_escape_string ($conn,$_POST ['address']);
        $company_description = mysqli_real_escape_string ($conn,$_POST ['company_description']);
        $profile_pic = $_FILES ['profile_pic']['name'];
        $verification_code = bin2hex(random_bytes(16));

        $target_path = "../pic_uploads/" . $profile_pic;
        $temp_name = $_FILES ['profile_pic']['tmp_name'];

        $ext = pathinfo($profile_pic, PATHINFO_EXTENSION);
        $img_type = ['png', 'jpg', 'jpeg', 'gif'];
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

        $vemail = "SELECT email FROM employer WHERE email = '$email'";
        $result = $conn->query($vemail);
        if ($result->num_rows==0){
            if(in_array($ext, $img_type)){
                if(move_uploaded_file($temp_name, $target_path)){
                    $sql = "INSERT INTO employer(company_name, email, password, address, company_description, profile_pic, verification_code )
                    VALUES('$company_name', '$email', '$hashed_password', '$address', '$company_description', '$profile_pic', '$verification_code' ) ";
                    if($conn->query($sql)===TRUE){
                        $url = "http://localhost/exito_backend/employer_onboarding/login.php";
                        $parsedUrl = parse_url($url);
                        $host = $parsedUrl['host']; // Extract "localhost" or the domain name
                        
                        $fromEmail = "e"; // Example: no-reply@localhost
                        $headers = "From: $fromEmail\r\n";
                    
                        $subject = "Verify Your Email Address";
                        $message = "Please click the link below to verify your email address:";

                        // Send the email
                        if (mail($email, $subject, $message, $headers)) {
                            $_SESSION['completed'] = true;
                            header("location: login.php");
                            exit();
                        } else {
                            $_SESSION['error'] = "Couldn't send verification email.";
                            header("location: signup.php");
                            exit();
                        }}
                    else {header("loacation: signup.php");
                        $_SESSION['error']="error in executing request";}
                }
                else {
                    header("location: signup.php");
                    $_SESSION['error']= "file wasnt uploaded pls try again";
                };
            } 
            else {
                header("location: signup.php");
                $_SESSION['error']= "incorrect file type was submitted pls try again";
            };
        }
        else {
            header("location: signup.php");
            $_SESSION['error']= "email already exist";
        };
    }
    else {
        header("location: signup.php");
        $_SESSION['error']= "error in executing request pls try again ";
    };
    exit();

    