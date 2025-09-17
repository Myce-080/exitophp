<?php 
session_start();
require_once("../db.php");
$user_id = $_SESSION['id'];
if(isset($_POST)){
    $new_email = mysqli_real_escape_string ($conn,$_POST['email']);
    $new_company_name = mysqli_real_escape_string ($conn,$_POST['company_name']);
    $new_address = mysqli_real_escape_string ($conn,$_POST['address']);
    $new_company_description = mysqli_real_escape_string ($conn,$_POST['company_description']);
    $new_profile_pic = $_FILES['profile_pic']['name'];

    $target_path = "../pic_uploads/" . $new_profile_pic;
    $temp_name = $_FILES['profile_pic']['tmp_name'];
    
    $ext = pathinfo($new_profile_pic, PATHINFO_EXTENSION);
    $img_type = ['png', 'jpg', 'jpeg', 'gif'];

    $spl = "SELECT email FROM employer WHERE email=$new_email";
    $result = $conn->query($spl);
    if($result->num_rows<2){
        if(in_array($ext, $img_type)){
            if(move_uploaded_file($temp_name, $target_path)){
                    $prof_update = "UPDATE employer SET email = '$new_email', company_name = '$new_company_name', address = '$new_address', company_description = '$new_company_description', profile_pic = '$new_profile_pic' WHERE id = $user_id ";
                    if($conn->query($prof_update) === TRUE){
                        $_SESSION['success'] = "your profile  has been updated successfully"; 
                        header("location: profile.php");
                    }
                    else{
                        $_SESSION['error'] = "request failed"; 
                        header("location: profileupdate.php");
                    }
                }
                else{
                    $_SESSION['success'] = "file was not uploaded"; 
                    header("location: profileupdate.php");
                };
        }
        else {
            $_SESSION['success'] = "incorrect file type"; 
            header("location: profileupdate.php");
        };
    }
    else {
        $_SESSION['success'] = "email already exist";
        header("location: profileupdate.php");
    }
    


}

?>